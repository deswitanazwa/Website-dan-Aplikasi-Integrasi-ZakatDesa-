# Zakat Desa: Website dan Aplikasi Terintegrasi

Sistem pengelolaan zakat dan bantuan desa yang terdiri dari website untuk
operator desa dan aplikasi mobile untuk warga, dengan satu backend yang sama.

## Pengertian Singkat

- **Website (Laravel)**: dipakai operator desa untuk mengelola sumber bantuan,
  data warga, penerima bantuan, muzakki, penyaluran, riwayat, dan laporan.
- **REST API (Laravel + Sanctum)**: menghubungkan website dan aplikasi mobile,
  dengan pembagian peran operator dan warga.
- **Aplikasi Mobile (Flutter)**: dipakai warga untuk melihat info dan status
  bantuan, riwayat, mengisi data diri, dan bertanya ke Asisten AI.
- **Layanan OCR KTP (Flask)**: membaca foto KTP (EasyOCR + OpenCV) agar data
  diri warga terisi otomatis.

## Fitur Utama

- Login dan registrasi dengan peran Operator dan Warga
- Dashboard bantuan dan riwayat penyaluran
- Isi data diri otomatis dari foto KTP
- Chatbot Asisten AI (Gemini) untuk pertanyaan warga

## Struktur Folder

| Folder | Isi |
|---|---|
| `zakatdesa/` | Website dan REST API (Laravel) |
| `zakatdesa_mobile/` | Aplikasi mobile (Flutter) |
| `app.py` | Layanan OCR KTP (Flask) |

## Cara Menjalankan

1. **Laravel**: salin `.env.example` menjadi `.env`, isi pengaturan database
   dan `GEMINI_API_KEY`, lalu jalankan `composer install`,
   `php artisan migrate`, dan `php artisan serve`.
2. **Flask OCR**: `pip install flask flask-cors opencv-python easyocr pandas`,
   lalu `python app.py` (port 5000).
3. **Flutter**: atur alamat server di `lib/config/api_config.dart`, lalu
   `flutter run -d chrome`.

## Teknologi

Laravel, Flutter, Flask, EasyOCR, OpenCV, MySQL, Google Gemini API.
