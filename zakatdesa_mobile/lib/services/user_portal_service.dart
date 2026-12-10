import 'dart:async';
import 'dart:convert';

import 'package:http/http.dart' as http;

import '../config/api_config.dart';
import '../models/warga_model.dart';
import 'auth_service.dart';

class UserPortalService {
  final AuthService _authService = AuthService();

  Future<Map<String, dynamic>> fetchDashboard() async {
    final response = await http.get(
      Uri.parse('${ApiConfig.baseUrl}/user/dashboard'),
      headers: await _authService.authHeaders(withAuth: true),
    );

    final body = jsonDecode(response.body) as Map<String, dynamic>;
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return (body['data'] as Map<String, dynamic>?) ?? {};
    }
    throw Exception(
      body['message']?.toString() ?? 'Gagal memuat data beranda.',
    );
  }

  Future<Map<String, dynamic>> fetchRiwayat({
    String query = '',
    int page = 1,
  }) async {
    final uri = Uri.parse('${ApiConfig.baseUrl}/user/riwayat').replace(
      queryParameters: {
        if (query.trim().isNotEmpty) 'q': query.trim(),
        'page': page.toString(),
      },
    );

    final response = await http.get(
      uri,
      headers: await _authService.authHeaders(withAuth: true),
    );

    final body = jsonDecode(response.body) as Map<String, dynamic>;
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return (body['data'] as Map<String, dynamic>?) ?? {};
    }
    throw Exception(
      body['message']?.toString() ?? 'Gagal memuat riwayat bantuan.',
    );
  }

  Future<WargaModel?> fetchWarga() async {
    final response = await http.get(
      Uri.parse('${ApiConfig.baseUrl}/user/warga'),
      headers: await _authService.authHeaders(withAuth: true),
    );

    final body = jsonDecode(response.body) as Map<String, dynamic>;
    if (response.statusCode >= 200 && response.statusCode < 300) {
      final data = body['data'];
      if (data is Map<String, dynamic>) {
        return WargaModel.fromJson(data);
      }
      return null;
    }
    throw Exception(body['message']?.toString() ?? 'Gagal memuat data warga.');
  }

  Future<WargaModel> updateWarga(WargaModel warga) async {
    final response = await http.put(
      Uri.parse('${ApiConfig.baseUrl}/user/warga'),
      headers: await _authService.authHeaders(withAuth: true),
      body: jsonEncode(warga.toJson()),
    );

    final body = jsonDecode(response.body) as Map<String, dynamic>;
    if (response.statusCode >= 200 && response.statusCode < 300) {
      final data = body['data'] as Map<String, dynamic>;
      return WargaModel.fromJson(data);
    }
    throw Exception(
      body['message']?.toString() ?? 'Gagal menyimpan data warga.',
    );
  }

  Future<Map<String, dynamic>> scanKtpImage({
    required List<int> bytes,
    required String filename,
  }) async {
    final request = http.MultipartRequest(
      'POST',
      Uri.parse('${ApiConfig.ocrBaseUrl}/scan-ktp'),
    );

    request.files.add(
      http.MultipartFile.fromBytes('image', bytes, filename: filename),
    );

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    final body = jsonDecode(response.body) as Map<String, dynamic>;

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return (body['data'] as Map<String, dynamic>?) ?? body;
    }

    throw Exception(
      body['message']?.toString() ?? 'Gagal mengekstrak data KTP.',
    );
  }

  Future<String> sendChatbotMessage(String message) async {
    final response = await http.post(
      Uri.parse('${ApiConfig.baseUrl}/user/chatbot'),
      headers: await _authService.authHeaders(withAuth: true),
      body: jsonEncode({'message': message}),
    );

    final body = jsonDecode(response.body) as Map<String, dynamic>;
    if (response.statusCode >= 200 && response.statusCode < 300) {
      final data = body['data'] as Map<String, dynamic>?;
      return data?['reply']?.toString() ?? '';
    }

    throw Exception(
      body['message']?.toString() ?? 'Gagal mengirim pesan ke Chatbot AI.',
    );
  }
}
