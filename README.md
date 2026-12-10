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

Pada sistem ini, diagram use case digunakan untuk menggambarkan kebutuhan fungsional dari sudut pandang pengguna, yaitu operator desa dan warga, yang mengakses sistem melalui antarmuka berbeda. Operator desa menggunakan website yang dibangun dengan Laravel, sedangkan warga menggunakan aplikasi mobile yang dibangun dengan Flutter. Kedua antarmuka terhubung ke satu backend yang sama melalui REST API yang diamankan dengan Laravel Sanctum, dengan pembagian peran operator dan warga. Dengan demikian, aktor dan fungsi pada diagram use case dapat langsung dipetakan ke fitur yang tersedia pada masing-masing antarmuka.

Pemodelan sistem dilakukan berdasarkan arsitektur aplikasi yang terdiri atas empat komponen. Pertama, website Laravel yang digunakan operator desa untuk mengelola sumber bantuan, data warga, penerima bantuan, muzakki, penyaluran, riwayat, dan laporan. Kedua, REST API Laravel dengan Sanctum yang menghubungkan website dan aplikasi mobile. Ketiga, aplikasi mobile Flutter yang digunakan warga untuk melihat informasi dan status bantuan, melihat riwayat, mengisi data diri, serta bertanya kepada Asisten AI yang memanfaatkan Google Gemini. Keempat, layanan OCR KTP berbasis Flask yang menggunakan EasyOCR dan OpenCV untuk membaca foto KTP sehingga data diri warga terisi otomatis. Basis data yang digunakan adalah MySQL.
