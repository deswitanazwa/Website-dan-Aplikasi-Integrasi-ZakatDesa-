import 'package:flutter/material.dart';

import '../services/auth_service.dart';
import '../services/user_portal_service.dart';
import 'login_screen.dart';
import 'user_chatbot_screen.dart';
import 'user_riwayat_screen.dart';
import 'user_warga_form_screen.dart';

class UserHomeScreen extends StatefulWidget {
  const UserHomeScreen({super.key});

  @override
  State<UserHomeScreen> createState() => _UserHomeScreenState();
}

class _UserHomeScreenState extends State<UserHomeScreen> {
  static const Color inkColor = Color(0xFF12352E);
  static const Color greenColor = Color(0xFF126B55);
  static const Color goldColor = Color(0xFFE4B95E);
  static const Color paperColor = Color(0xFFF7F4ED);
  static const Color lineColor = Color(0xFFD9E6DF);

  final UserPortalService _portalService = UserPortalService();
  final AuthService _authService = AuthService();

  int _currentIndex = 0;
  bool _isLoading = true;
  String? _errorMessage;

  String _userName = 'Warga';
  double _totalMasuk = 0;
  double _totalPenyaluran = 0;
  List<Map<String, dynamic>> _statusBantuanWarga = [];
  List<Map<String, dynamic>> _infoBantuan = [];
  List<Map<String, dynamic>> _riwayatTerbaru = [];

  @override
  void initState() {
    super.initState();
    _loadDashboard();
  }

  String _formatRupiah(double number) {
    final intVal = number.round();
    final str = intVal.abs().toString();
    final buffer = StringBuffer();
    for (int i = 0; i < str.length; i++) {
      if (i > 0 && (str.length - i) % 3 == 0) {
        buffer.write('.');
      }
      buffer.write(str[i]);
    }
    return '${intVal < 0 ? '-' : ''}Rp ${buffer.toString()}';
  }

  Color _statusBgColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('disalur')) return const Color(0xFFDCFCE7);
    if (s.contains('verif')) return const Color(0xFFDBEAFE);
    if (s.contains('tetap')) return const Color(0xFFFEF3C7);
    return const Color(0xFFE5E7EB);
  }

  Color _statusTextColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('disalur')) return const Color(0xFF166534);
    if (s.contains('verif')) return const Color(0xFF1E40AF);
    if (s.contains('tetap')) return const Color(0xFF92400E);
    return const Color(0xFF374151);
  }

  Future<void> _loadDashboard() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final data = await _portalService.fetchDashboard();
      if (!mounted) return;

      final userMap = data['user'] as Map<String, dynamic>?;
      final statusList = (data['status_bantuan_warga'] as List<dynamic>? ?? [])
          .whereType<Map<String, dynamic>>()
          .toList();
      final infoList = (data['info_bantuan'] as List<dynamic>? ?? [])
          .whereType<Map<String, dynamic>>()
          .toList();
      final riwayatList = (data['riwayat_terbaru'] as List<dynamic>? ?? [])
          .whereType<Map<String, dynamic>>()
          .toList();

      setState(() {
        _userName = userMap?['name']?.toString() ?? 'Warga';
        _totalMasuk = (data['total_bantuan_masuk'] as num?)?.toDouble() ?? 0;
        _totalPenyaluran = (data['total_penyaluran'] as num?)?.toDouble() ?? 0;
        _statusBantuanWarga = statusList;
        _infoBantuan = infoList;
        _riwayatTerbaru = riwayatList;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
      });
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  Future<void> _handleLogout() async {
    await _authService.logout();
    if (!mounted) return;
    Navigator.of(context).pushAndRemoveUntil(
      MaterialPageRoute(builder: (_) => const LoginScreen()),
      (route) => false,
    );
  }

  void _onNavTap(int index) {
    if (index == 0) {
      setState(() => _currentIndex = 0);
      _loadDashboard();
    } else if (index == 1) {
      Navigator.of(context)
          .push(MaterialPageRoute(builder: (_) => const UserRiwayatScreen()));
    } else if (index == 2) {
      Navigator.of(context)
          .push(MaterialPageRoute(builder: (_) => const UserWargaFormScreen()));
    }
  }

  Widget _buildBerandaBody() {
    if (_isLoading) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(40),
          child: CircularProgressIndicator(color: greenColor),
        ),
      );
    }

    if (_errorMessage != null) {
      return Container(
        padding: const EdgeInsets.all(18),
        decoration: BoxDecoration(
          color: const Color(0xFFFEF2F2),
          borderRadius: BorderRadius.circular(18),
          border: Border.all(color: const Color(0xFFFECACA)),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              _errorMessage!,
              style: const TextStyle(color: Color(0xFFB91C1C), fontSize: 13),
            ),
            const SizedBox(height: 10),
            ElevatedButton(
              onPressed: _loadDashboard,
              style: ElevatedButton.styleFrom(
                backgroundColor: inkColor,
                foregroundColor: Colors.white,
              ),
              child: const Text('Coba Lagi'),
            ),
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _loadDashboard,
      color: greenColor,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: inkColor,
              borderRadius: BorderRadius.circular(24),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 10,
                    vertical: 4,
                  ),
                  decoration: BoxDecoration(
                    color: Colors.white.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Text(
                    'PORTAL WARGA',
                    style: TextStyle(
                      color: goldColor,
                      fontSize: 11,
                      fontWeight: FontWeight.w700,
                      letterSpacing: 1.1,
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  'Halo, $_userName',
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 22,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 6),
                const Text(
                  'Pantau informasi bantuan, riwayat penyaluran, dan perbarui data diri warga kamu.',
                  style: TextStyle(color: Color(0xFFDFF3EA), fontSize: 13),
                ),
                const SizedBox(height: 16),
                Wrap(
                  spacing: 10,
                  runSpacing: 8,
                  children: [
                    ElevatedButton.icon(
                      onPressed: () {
                        Navigator.of(context).push(
                          MaterialPageRoute(
                            builder: (_) => const UserWargaFormScreen(),
                          ),
                        );
                      },
                      icon: const Icon(Icons.badge_outlined, size: 17),
                      label: const Text('Edit Data Diri'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: goldColor,
                        foregroundColor: inkColor,
                        textStyle: const TextStyle(
                          fontWeight: FontWeight.w700,
                          fontSize: 12,
                        ),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                    ),
                    OutlinedButton.icon(
                      onPressed: () {
                        Navigator.of(context).push(
                          MaterialPageRoute(
                            builder: (_) => const UserRiwayatScreen(),
                          ),
                        );
                      },
                      icon: const Icon(Icons.history, size: 17),
                      label: const Text('Riwayat Bantuan'),
                      style: OutlinedButton.styleFrom(
                        foregroundColor: Colors.white,
                        side: BorderSide(
                          color: Colors.white.withValues(alpha: 0.3),
                        ),
                        textStyle: const TextStyle(
                          fontWeight: FontWeight.w600,
                          fontSize: 12,
                        ),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),
          Row(
            children: [
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(18),
                    border: Border.all(color: lineColor),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Penerimaan Bantuan',
                        style: TextStyle(
                          fontSize: 12,
                          color: Color(0xFF5E776E),
                        ),
                      ),
                      const SizedBox(height: 6),
                      Text(
                        _formatRupiah(_totalMasuk),
                        style: const TextStyle(
                          fontSize: 15,
                          fontWeight: FontWeight.w700,
                          color: inkColor,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(18),
                    border: Border.all(color: lineColor),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Dana Tersalurkan',
                        style: TextStyle(
                          fontSize: 12,
                          color: Color(0xFF5E776E),
                        ),
                      ),
                      const SizedBox(height: 6),
                      Text(
                        _formatRupiah(_totalPenyaluran),
                        style: const TextStyle(
                          fontSize: 15,
                          fontWeight: FontWeight.w700,
                          color: inkColor,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 20),
          const Text(
            'Status Bantuan Kamu',
            style: TextStyle(
              fontSize: 17,
              fontWeight: FontWeight.w700,
              color: inkColor,
            ),
          ),
          const SizedBox(height: 8),
          if (_statusBantuanWarga.isEmpty)
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(18),
                border: Border.all(color: lineColor),
              ),
              child: const Text(
                'Belum ada status bantuan yang tercatat untuk akun warga ini. Pastikan NIK & data diri sudah tersimpan.',
                style: TextStyle(fontSize: 12, color: Color(0xFF5E776E)),
              ),
            )
          else
            ..._statusBantuanWarga.map((st) {
              final namaBantuan =
                  st['nama_bantuan']?.toString() ?? 'Bantuan Desa';
              final statusText = st['status']?.toString() ?? 'Terdaftar';
              final tgl = st['tanggal_ditetapkan']?.toString();
              return Container(
                margin: const EdgeInsets.only(bottom: 10),
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(18),
                  border: Border.all(color: lineColor),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            namaBantuan,
                            style: const TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w700,
                              color: inkColor,
                            ),
                          ),
                          if (tgl != null && tgl.isNotEmpty) ...[
                            const SizedBox(height: 2),
                            Text(
                              'Tanggal: $tgl',
                              style: const TextStyle(
                                fontSize: 11,
                                color: Color(0xFF5E776E),
                              ),
                            ),
                          ],
                        ],
                      ),
                    ),
                    const SizedBox(width: 8),
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 10,
                        vertical: 5,
                      ),
                      decoration: BoxDecoration(
                        color: _statusBgColor(statusText),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Text(
                        statusText,
                        style: TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w700,
                          color: _statusTextColor(statusText),
                        ),
                      ),
                    ),
                  ],
                ),
              );
            }),
          const SizedBox(height: 16),
          const Text(
            'Info & Highlight Bantuan',
            style: TextStyle(
              fontSize: 17,
              fontWeight: FontWeight.w700,
              color: inkColor,
            ),
          ),
          const SizedBox(height: 8),
          if (_infoBantuan.isEmpty)
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(18),
                border: Border.all(color: lineColor),
              ),
              child: const Text(
                'Informasi program bantuan terbaru akan tampil di sini setelah ditambahkan oleh petugas.',
                style: TextStyle(fontSize: 13, color: Color(0xFF5E776E)),
              ),
            )
          else
            ..._infoBantuan.map((item) {
              final judul =
                  item['nama_bantuan']?.toString() ?? 'Program Bantuan';
              final ket =
                  item['keterangan']?.toString() ??
                  'Informasi bantuan yang dikelola sistem zakat desa.';
              final statusItem = item['status_bantuan']?.toString();
              return Container(
                margin: const EdgeInsets.only(bottom: 10),
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(18),
                  border: Border.all(color: lineColor),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Wrap(
                          spacing: 6,
                          children: [
                            Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 10,
                                vertical: 4,
                              ),
                              decoration: BoxDecoration(
                                color: const Color(0xFFDEF3E9),
                                borderRadius: BorderRadius.circular(20),
                              ),
                              child: const Text(
                                'Info Bantuan',
                                style: TextStyle(
                                  fontSize: 11,
                                  fontWeight: FontWeight.w700,
                                  color: greenColor,
                                ),
                              ),
                            ),
                            if (statusItem != null && statusItem.isNotEmpty)
                              Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 10,
                                  vertical: 4,
                                ),
                                decoration: BoxDecoration(
                                  color: _statusBgColor(statusItem),
                                  borderRadius: BorderRadius.circular(20),
                                ),
                                child: Text(
                                  statusItem,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w700,
                                    color: _statusTextColor(statusItem),
                                  ),
                                ),
                              ),
                          ],
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      judul,
                      style: const TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.w700,
                        color: inkColor,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      ket,
                      style: const TextStyle(
                        fontSize: 12,
                        color: Color(0xFF5E776E),
                      ),
                    ),
                  ],
                ),
              );
            }),
          const SizedBox(height: 14),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Riwayat Terbaru',
                style: TextStyle(
                  fontSize: 17,
                  fontWeight: FontWeight.w700,
                  color: inkColor,
                ),
              ),
              TextButton(
                onPressed: () {
                  Navigator.of(context).push(
                    MaterialPageRoute(
                      builder: (_) => const UserRiwayatScreen(),
                    ),
                  );
                },
                child: const Text(
                  'Lihat Semua',
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w700,
                    color: greenColor,
                  ),
                ),
              ),
            ],
          ),
          if (_riwayatTerbaru.isEmpty)
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(18),
                border: Border.all(color: lineColor),
              ),
              child: const Center(
                child: Text(
                  'Belum ada riwayat aktivitas.',
                  style: TextStyle(fontSize: 12, color: Color(0xFF5E776E)),
                ),
              ),
            )
          else
            ..._riwayatTerbaru.map((r) {
              return Container(
                margin: const EdgeInsets.only(bottom: 8),
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: lineColor),
                ),
                child: Text(
                  '#${r['id'] ?? '-'} — ${r['keterangan'] ?? '-'}',
                  style: const TextStyle(fontSize: 13, color: inkColor),
                ),
              );
            }),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: paperColor,
      appBar: AppBar(
        backgroundColor: Colors.white,
        foregroundColor: inkColor,
        elevation: 0,
        title: const Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Zakat Desa',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700),
            ),
            Text(
              'Beranda Warga',
              style: TextStyle(fontSize: 11, color: Color(0xFF5E776E)),
            ),
          ],
        ),
        actions: [
          IconButton(
            onPressed: _handleLogout,
            tooltip: 'Keluar',
            icon: const Icon(Icons.logout, size: 20),
          ),
        ],
      ),
      body: _buildBerandaBody(),
      // Fitur Asisten AI disembunyikan sementara
      floatingActionButton: FloatingActionButton.extended(
      onPressed: () {
           Navigator.of(
             context,
           ).push(MaterialPageRoute(builder: (_) => const UserChatbotScreen()));
         },
         backgroundColor: inkColor,
         foregroundColor: goldColor,
         icon: const Icon(Icons.smart_toy_outlined),
         label: const Text(
         'Asisten AI',
         style: TextStyle(fontWeight: FontWeight.w700),
        ),
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        onTap: _onNavTap,
        selectedItemColor: greenColor,
        unselectedItemColor: const Color(0xFF5E776E),
        backgroundColor: Colors.white,
        items: const [
          BottomNavigationBarItem(
            icon: Icon(Icons.home_outlined),
            activeIcon: Icon(Icons.home),
            label: 'Beranda',
          ),
          BottomNavigationBarItem(icon: Icon(Icons.history), label: 'Riwayat'),
          BottomNavigationBarItem(
            icon: Icon(Icons.badge_outlined),
            label: 'Data Diri',
          ),
        ],
      ),
    );
  }
}
