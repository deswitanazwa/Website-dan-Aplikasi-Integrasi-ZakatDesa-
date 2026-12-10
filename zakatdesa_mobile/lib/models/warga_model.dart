class WargaModel {
  final int? id;
  final int? userId;
  final String nik;
  final String nama;
  final String? jenisKelamin;
  final String? tempatLahir;
  final String? tanggalLahir;
  final String? alamat;
  final String? noHp;
  final String? pekerjaan;
  final double? penghasilan;
  final int? jumlahTanggungan;
  final String? desil;
  final String? kondisiEkonomi;
  final String? kondisiRumah;

  WargaModel({
    this.id,
    this.userId,
    required this.nik,
    required this.nama,
    this.jenisKelamin,
    this.tempatLahir,
    this.tanggalLahir,
    this.alamat,
    this.noHp,
    this.pekerjaan,
    this.penghasilan,
    this.jumlahTanggungan,
    this.desil,
    this.kondisiEkonomi,
    this.kondisiRumah,
  });

  static double? _parseDouble(dynamic val) {
    if (val == null || val.toString().trim().isEmpty) return null;
    return double.tryParse(val.toString());
  }

  static int? _parseInt(dynamic val) {
    if (val == null || val.toString().trim().isEmpty) return null;
    if (val is num) return val.toInt();
    return int.tryParse(val.toString());
  }

  factory WargaModel.fromJson(Map<String, dynamic> json) {
    return WargaModel(
      id: _parseInt(json['id']),
      userId: _parseInt(json['user_id']),
      nik: json['nik']?.toString() ?? '',
      nama: json['nama']?.toString() ?? '',
      jenisKelamin: json['jenis_kelamin']?.toString(),
      tempatLahir: json['tempat_lahir']?.toString(),
      tanggalLahir: json['tanggal_lahir']?.toString(),
      alamat: json['alamat']?.toString(),
      noHp: json['no_hp']?.toString(),
      pekerjaan: json['pekerjaan']?.toString(),
      penghasilan: _parseDouble(json['penghasilan']),
      jumlahTanggungan: _parseInt(json['jumlah_tanggungan']),
      desil: json['desil']?.toString(),
      kondisiEkonomi: json['kondisi_ekonomi']?.toString(),
      kondisiRumah: json['kondisi_rumah']?.toString(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'nik': nik,
      'nama': nama,
      'jenis_kelamin': jenisKelamin,
      'tempat_lahir': tempatLahir,
      'tanggal_lahir': tanggalLahir,
      'alamat': alamat,
      'no_hp': noHp,
      'pekerjaan': pekerjaan,
      'penghasilan': penghasilan,
      'jumlah_tanggungan': jumlahTanggungan,
      'desil': desil,
      'kondisi_ekonomi': kondisiEkonomi,
      'kondisi_rumah': kondisiRumah,
    };
  }
}