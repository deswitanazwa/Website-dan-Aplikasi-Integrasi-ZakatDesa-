import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';

import '../models/warga_model.dart';
import '../services/user_portal_service.dart';

class UserWargaFormScreen extends StatefulWidget {
  const UserWargaFormScreen({super.key});

  @override
  State<UserWargaFormScreen> createState() => _UserWargaFormScreenState();
}

class _UserWargaFormScreenState extends State<UserWargaFormScreen> {
  static const Color inkColor = Color(0xFF12352E);
  static const Color greenColor = Color(0xFF126B55);
  static const Color goldColor = Color(0xFFE4B95E);
  static const Color paperColor = Color(0xFFF7F4ED);
  static const Color lineColor = Color(0xFFD9E6DF);

  final _formKey = GlobalKey<FormState>();
  final UserPortalService _portalService = UserPortalService();
  final ImagePicker _picker = ImagePicker();

  final _nikController = TextEditingController();
  final _namaController = TextEditingController();
  final _tempatLahirController = TextEditingController();
  final _tanggalLahirController = TextEditingController();
  final _alamatController = TextEditingController();
  final _noHpController = TextEditingController();
  final _pekerjaanController = TextEditingController();
  final _penghasilanController = TextEditingController();
  final _tanggunganController = TextEditingController();
  final _desilController = TextEditingController();
  final _kondisiEkonomiController = TextEditingController();
  final _kondisiRumahController = TextEditingController();

  String? _jenisKelamin;
  bool _isLoading = true;
  bool _isSaving = false;
  bool _isScanningKtp = false;
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _loadWarga();
  }

  @override
  void dispose() {
    _nikController.dispose();
    _namaController.dispose();
    _tempatLahirController.dispose();
    _tanggalLahirController.dispose();
    _alamatController.dispose();
    _noHpController.dispose();
    _pekerjaanController.dispose();
    _penghasilanController.dispose();
    _tanggunganController.dispose();
    _desilController.dispose();
    _kondisiEkonomiController.dispose();
    _kondisiRumahController.dispose();
    super.dispose();
  }

  Future<void> _loadWarga() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final warga = await _portalService.fetchWarga();
      if (!mounted) return;

      if (warga != null) {
        _nikController.text = warga.nik;
        _namaController.text = warga.nama;
        _jenisKelamin = (warga.jenisKelamin?.isNotEmpty == true)
            ? warga.jenisKelamin
            : null;
        _tempatLahirController.text = warga.tempatLahir ?? '';
        _tanggalLahirController.text = warga.tanggalLahir ?? '';
        _alamatController.text = warga.alamat ?? '';
        _noHpController.text = warga.noHp ?? '';
        _pekerjaanController.text = warga.pekerjaan ?? '';
        _penghasilanController.text = warga.penghasilan != null
            ? warga.penghasilan!.toStringAsFixed(0)
            : '';
        _tanggunganController.text = warga.jumlahTanggungan?.toString() ?? '';
        _desilController.text = warga.desil ?? '';
        _kondisiEkonomiController.text = warga.kondisiEkonomi ?? '';
        _kondisiRumahController.text = warga.kondisiRumah ?? '';
      }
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

  Future<void> _pickAndScanKtp() async {
    setState(() {
      _errorMessage = null;
    });

    try {
      final XFile? picked = await _picker.pickImage(
        source: ImageSource.gallery,
        imageQuality: 85,
      );
      if (picked == null) return;

      setState(() {
        _isScanningKtp = true;
      });

      final bytes = await picked.readAsBytes();
      final result = await _portalService.scanKtpImage(
        bytes: bytes,
        filename: picked.name.isNotEmpty ? picked.name : 'ktp.jpg',
      );

      if (!mounted) return;

      final nikTerbaca = (result['nik'] ?? '').toString().trim();
      final namaTerbaca = (result['nama'] ?? '').toString().trim();
      if (nikTerbaca.isEmpty && namaTerbaca.isEmpty) {
        setState(() {
          _errorMessage =
              'KTP tidak terbaca. Pastikan foto KTP jelas, tidak buram, dan tidak silau, lalu coba lagi atau isi data secara manual.';
        });
        return;
      }

      setState(() {
        _errorMessage = null;
        if (result['nik'] != null && result['nik'].toString().isNotEmpty) {
          _nikController.text = result['nik'].toString();
        }
        if (result['nama'] != null && result['nama'].toString().isNotEmpty) {
          _namaController.text = result['nama'].toString();
        }
        if (result['tempat_lahir'] != null &&
            result['tempat_lahir'].toString().isNotEmpty) {
          _tempatLahirController.text = result['tempat_lahir'].toString();
        }
        if (result['tanggal_lahir'] != null &&
            result['tanggal_lahir'].toString().isNotEmpty) {
          _tanggalLahirController.text = result['tanggal_lahir'].toString();
        }
        if (result['jenis_kelamin'] != null &&
            result['jenis_kelamin'].toString().isNotEmpty) {
          final jk = result['jenis_kelamin'].toString();
          if (jk == 'Laki-laki' || jk == 'Perempuan') {
            _jenisKelamin = jk;
          }
        }
        if (result['alamat'] != null &&
            result['alamat'].toString().isNotEmpty) {
          _alamatController.text = result['alamat'].toString();
        }
        if (result['pekerjaan'] != null &&
            result['pekerjaan'].toString().isNotEmpty) {
          _pekerjaanController.text = result['pekerjaan'].toString();
        }
      });

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Data KTP berhasil diekstrak. Silakan periksa sebelum menyimpan.',
          ),
          backgroundColor: greenColor,
        ),
      );
    } catch (e) {
      if (!mounted) return;
      final raw = e.toString();
      final unreachable = raw.contains('Failed to fetch') ||
          raw.contains('SocketException') ||
          raw.contains('Connection refused') ||
          raw.contains('TimeoutException');
      setState(() {
        _errorMessage = unreachable
            ? 'Layanan OCR KTP tidak dapat dihubungi. Pastikan server Flask aktif, atau isi data secara manual.'
            : 'Ekstraksi KTP gagal: ${raw.replaceFirst('Exception: ', '')}';
      });
    } finally {
      if (mounted) {
        setState(() {
          _isScanningKtp = false;
        });
      }
    }
  }

  String? _emptyToNull(String text) {
    final trimmed = text.trim();
    return trimmed.isEmpty ? null : trimmed;
  }

  Future<void> _saveWarga() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() {
      _isSaving = true;
      _errorMessage = null;
    });

    final payload = WargaModel(
      nik: _nikController.text.trim(),
      nama: _namaController.text.trim(),
      jenisKelamin: _jenisKelamin,
      tempatLahir: _emptyToNull(_tempatLahirController.text),
      tanggalLahir: _emptyToNull(_tanggalLahirController.text),
      alamat: _emptyToNull(_alamatController.text),
      noHp: _emptyToNull(_noHpController.text),
      pekerjaan: _emptyToNull(_pekerjaanController.text),
      penghasilan: _penghasilanController.text.trim().isEmpty
          ? null
          : double.tryParse(_penghasilanController.text.trim()),
      jumlahTanggungan: _tanggunganController.text.trim().isEmpty
          ? null
          : int.tryParse(_tanggunganController.text.trim()),
      desil: _emptyToNull(_desilController.text),
      kondisiEkonomi: _emptyToNull(_kondisiEkonomiController.text),
      kondisiRumah: _emptyToNull(_kondisiRumahController.text),
    );

    try {
      await _portalService.updateWarga(payload);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Data diri warga berhasil disimpan.'),
          backgroundColor: greenColor,
        ),
      );
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
      });
    } finally {
      if (mounted) {
        setState(() {
          _isSaving = false;
        });
      }
    }
  }

  Widget _buildField({
    required TextEditingController controller,
    required String label,
    String? hint,
    bool required = false,
    TextInputType keyboardType = TextInputType.text,
    int maxLines = 1,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            required ? '$label *' : label,
            style: const TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w600,
              color: inkColor,
            ),
          ),
          const SizedBox(height: 6),
          TextFormField(
            controller: controller,
            keyboardType: keyboardType,
            maxLines: maxLines,
            decoration: InputDecoration(
              hintText: hint,
              filled: true,
              fillColor: paperColor,
              contentPadding: const EdgeInsets.symmetric(
                horizontal: 14,
                vertical: 12,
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
            validator: required
                ? (val) {
                    if (val == null || val.trim().isEmpty) {
                      return '$label wajib diisi.';
                    }
                    return null;
                  }
                : null,
          ),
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
        title: const Text(
          'Edit Data Diri Warga',
          style: TextStyle(fontSize: 17, fontWeight: FontWeight.w700),
        ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator(color: greenColor))
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Container(
                padding: const EdgeInsets.all(18),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(22),
                  border: Border.all(color: lineColor),
                ),
                child: Form(
                  key: _formKey,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Container(
                        padding: const EdgeInsets.all(14),
                        margin: const EdgeInsets.only(bottom: 16),
                        decoration: BoxDecoration(
                          color: const Color(0xFFEDF7F2),
                          borderRadius: BorderRadius.circular(16),
                          border: Border.all(color: lineColor),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Isi Otomatis dari Foto KTP (OCR)',
                              style: TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.w700,
                                color: inkColor,
                              ),
                            ),
                            const SizedBox(height: 4),
                            const Text(
                              'Pilih gambar KTP untuk mengisi field NIK, nama, alamat, dan data lainnya secara otomatis.',
                              style: TextStyle(
                                fontSize: 12,
                                color: Color(0xFF5E776E),
                              ),
                            ),
                            const SizedBox(height: 10),
                            SizedBox(
                              height: 42,
                              child: OutlinedButton.icon(
                                onPressed: _isScanningKtp
                                    ? null
                                    : _pickAndScanKtp,
                                icon: _isScanningKtp
                                    ? const SizedBox(
                                        width: 16,
                                        height: 16,
                                        child: CircularProgressIndicator(
                                          strokeWidth: 2,
                                          color: greenColor,
                                        ),
                                      )
                                    : const Icon(
                                        Icons.upload_file_outlined,
                                        size: 18,
                                      ),
                                label: Text(
                                  _isScanningKtp
                                      ? 'Mengekstrak KTP...'
                                      : 'Upload & Ekstrak KTP',
                                  style: const TextStyle(
                                    fontWeight: FontWeight.w700,
                                    fontSize: 12,
                                  ),
                                ),
                                style: OutlinedButton.styleFrom(
                                  foregroundColor: greenColor,
                                  side: const BorderSide(color: greenColor),
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),

                      if (_errorMessage != null) ...[
                        Container(
                          padding: const EdgeInsets.all(12),
                          margin: const EdgeInsets.only(bottom: 14),
                          decoration: BoxDecoration(
                            color: const Color(0xFFFEF2F2),
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(color: const Color(0xFFFECACA)),
                          ),
                          child: Text(
                            _errorMessage!,
                            style: const TextStyle(
                              color: Color(0xFFB91C1C),
                              fontSize: 12,
                            ),
                          ),
                        ),
                      ],
                      _buildField(
                        controller: _nikController,
                        label: 'NIK',
                        hint: 'Masukkan NIK',
                        required: true,
                        keyboardType: TextInputType.number,
                      ),
                      _buildField(
                        controller: _namaController,
                        label: 'Nama Lengkap',
                        hint: 'Masukkan nama lengkap',
                        required: true,
                      ),
                      const Text(
                        'Jenis Kelamin',
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w600,
                          color: inkColor,
                        ),
                      ),
                      const SizedBox(height: 6),
                      Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: DropdownButtonFormField<String>(
                          initialValue: _jenisKelamin,
                          decoration: InputDecoration(
                            filled: true,
                            fillColor: paperColor,
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 12,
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
                          items: const [
                            DropdownMenuItem(
                              value: 'Laki-laki',
                              child: Text('Laki-laki'),
                            ),
                            DropdownMenuItem(
                              value: 'Perempuan',
                              child: Text('Perempuan'),
                            ),
                          ],
                          onChanged: (val) =>
                              setState(() => _jenisKelamin = val),
                        ),
                      ),
                      _buildField(
                        controller: _tempatLahirController,
                        label: 'Tempat Lahir',
                      ),
                      _buildField(
                        controller: _tanggalLahirController,
                        label: 'Tanggal Lahir (YYYY-MM-DD)',
                        hint: 'Contoh: 1998-05-17',
                      ),
                      _buildField(
                        controller: _noHpController,
                        label: 'No. HP',
                        keyboardType: TextInputType.phone,
                      ),
                      _buildField(
                        controller: _alamatController,
                        label: 'Alamat',
                        maxLines: 3,
                      ),
                      _buildField(
                        controller: _pekerjaanController,
                        label: 'Pekerjaan',
                      ),
                      _buildField(
                        controller: _penghasilanController,
                        label: 'Penghasilan',
                        keyboardType: TextInputType.number,
                      ),
                      _buildField(
                        controller: _tanggunganController,
                        label: 'Jumlah Tanggungan',
                        keyboardType: TextInputType.number,
                      ),
                      _buildField(controller: _desilController, label: 'Desil'),
                      _buildField(
                        controller: _kondisiEkonomiController,
                        label: 'Kondisi Ekonomi',
                      ),
                      _buildField(
                        controller: _kondisiRumahController,
                        label: 'Kondisi Rumah',
                      ),
                      const SizedBox(height: 8),
                      SizedBox(
                        height: 48,
                        child: ElevatedButton(
                          onPressed: _isSaving ? null : _saveWarga,
                          style: ElevatedButton.styleFrom(
                            backgroundColor: inkColor,
                            foregroundColor: Colors.white,
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(14),
                            ),
                          ),
                          child: _isSaving
                              ? const SizedBox(
                                  width: 20,
                                  height: 20,
                                  child: CircularProgressIndicator(
                                    strokeWidth: 2,
                                    color: goldColor,
                                  ),
                                )
                              : const Text(
                                  'Simpan Data Warga',
                                  style: TextStyle(fontWeight: FontWeight.w700),
                                ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
    );
  }
}