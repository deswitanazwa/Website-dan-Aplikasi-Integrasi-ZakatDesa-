import 'dart:async';

import 'package:flutter/material.dart';

import '../services/user_portal_service.dart';

class UserChatbotScreen extends StatefulWidget {
  const UserChatbotScreen({super.key});

  @override
  State<UserChatbotScreen> createState() => _UserChatbotScreenState();
}

class _UserChatbotScreenState extends State<UserChatbotScreen> {
  static const Color inkColor = Color(0xFF12352E);
  static const Color greenColor = Color(0xFF126B55);
  static const Color paperColor = Color(0xFFF7F4ED);
  static const Color lineColor = Color(0xFFD9E6DF);

  final UserPortalService _portalService = UserPortalService();
  final TextEditingController _messageController = TextEditingController();
  final ScrollController _scrollController = ScrollController();
  final List<Map<String, String>> _messages = [
    {
      'role': 'bot',
      'text': 'Halo! Ada yang bisa saya bantu terkait info bantuan zakat desa, riwayat, atau pengisian data diri warga?',
    },
  ];

  bool _isSending = false;

  @override
  void dispose() {
    _messageController.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  void _scrollToBottom() {
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (_scrollController.hasClients) {
        _scrollController.animateTo(
          _scrollController.position.maxScrollExtent,
          duration: const Duration(milliseconds: 250),
          curve: Curves.easeOut,
        );
      }
    });
  }

  Future<void> _sendMessage() async {
    final text = _messageController.text.trim();
    if (text.isEmpty || _isSending) return;

    setState(() {
      _messages.add({'role': 'user', 'text': text});
      _messageController.clear();
      _isSending = true;
    });
    _scrollToBottom();

    try {
      final reply = await _portalService
          .sendChatbotMessage(text)
          .timeout(const Duration(seconds: 40));
      if (!mounted) return;
      setState(() {
        _messages.add({'role': 'bot', 'text': reply});
      });
      _scrollToBottom();
    } on TimeoutException {
      if (!mounted) return;
      setState(() {
        _messages.add({
          'role': 'bot',
          'text': 'Asisten AI terlalu lama merespons. Silakan coba lagi.',
        });
      });
      _scrollToBottom();
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _messages.add({
          'role': 'bot',
          'text':
              'Terjadi kendala: ${e.toString().replaceFirst('Exception: ', '')}',
        });
      });
      _scrollToBottom();
    } finally {
      if (mounted) {
        setState(() {
          _isSending = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: paperColor,
      appBar: AppBar(
        backgroundColor: Colors.white,
        foregroundColor: inkColor,
        elevation: 0,
        title: const Text(
          'Asisten AI Warga',
          style: TextStyle(fontSize: 17, fontWeight: FontWeight.w700),
        ),
      ),
      body: Column(
        children: [
          Expanded(
            child: ListView.builder(
              controller: _scrollController,
              padding: const EdgeInsets.all(16),
              itemCount: _messages.length,
              itemBuilder: (context, index) {
                final msg = _messages[index];
                final isUser = msg['role'] == 'user';
                return Align(
                  alignment: isUser
                      ? Alignment.centerRight
                      : Alignment.centerLeft,
                  child: Container(
                    margin: const EdgeInsets.only(bottom: 10),
                    padding: const EdgeInsets.all(14),
                    constraints: const BoxConstraints(maxWidth: 320),
                    decoration: BoxDecoration(
                      color: isUser ? inkColor : Colors.white,
                      borderRadius: BorderRadius.circular(16),
                      border: isUser ? null : Border.all(color: lineColor),
                    ),
                    child: Text(
                      msg['text'] ?? '',
                      style: TextStyle(
                        fontSize: 13,
                        color: isUser ? Colors.white : inkColor,
                      ),
                    ),
                  ),
                );
              },
            ),
          ),
          if (_isSending)
            const Padding(
              padding: EdgeInsets.only(bottom: 6),
              child: Text(
                'Asisten sedang mengetik...',
                style: TextStyle(fontSize: 12, color: Color(0xFF5E776E)),
              ),
            ),
          Container(
            padding: const EdgeInsets.fromLTRB(12, 8, 12, 14),
            color: Colors.white,
            child: Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _messageController,
                    onSubmitted: (_) => _sendMessage(),
                    decoration: InputDecoration(
                      hintText: 'Tulis pertanyaan...',
                      filled: true,
                      fillColor: paperColor,
                      contentPadding: const EdgeInsets.symmetric(
                        horizontal: 14,
                        vertical: 11,
                      ),
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(14),
                        borderSide: const BorderSide(color: lineColor),
                      ),
                      enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(14),
                        borderSide: const BorderSide(color: lineColor),
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                IconButton(
                  onPressed: _isSending ? null : _sendMessage,
                  style: IconButton.styleFrom(
                    backgroundColor: greenColor,
                    foregroundColor: Colors.white,
                  ),
                  icon: const Icon(Icons.send, size: 19),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}