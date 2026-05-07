# ⚓ SeaGuard Batam

**SeaGuard Batam** adalah purwarupa sistem informasi katalog digital berbasis web yang dirancang sebagai solusi *Tech-Startup* untuk memantau keberangkatan dan keselamatan nelayan di perairan Kepulauan Riau (Batam). 

Proyek ini dikembangkan untuk memenuhi tugas Ujian Tengah Semester (UTS) mata kuliah pemrograman *framework*, dengan fokus pada implementasi logika dasar tanpa menggunakan database eksternal.

## 🚀 Fitur Utama & Spesifikasi Teknis
- **Data Statis (Array):** Menyajikan data kapal nelayan secara dinamis menggunakan *array multidimensi* di dalam Controller (mensimulasikan database yang sedang dalam pemeliharaan).
- **Routing & Parameter:** Menggunakan sistem rute Laravel dasar dan *Route Parameter* (`/{id}`) untuk menampilkan detail spesifik dari setiap armada kapal.
- **Blade Templating:** Mengimplementasikan *layouting* berorientasi objek (`@extends`, `@yield`, `@section`) dan direktif logika (`@foreach`, `@if`).
- **UI/UX Premium:** Antarmuka dirancang menggunakan Bootstrap 5 dengan gaya desain eksklusif, memadukan warna *Midnight Blue*, aksen *Metallic Gold*, dan efek *Glassmorphism*.

## 🛠️ Teknologi yang Digunakan
- Laravel Framework (Routing, Controller, Blade)
- PHP (Data Array Logic)
- HTML5 / CSS3 / Bootstrap 5

## 👨‍💻 Cara Menjalankan Secara Lokal
1. Kloning repositori ini.
2. Buka terminal dan arahkan ke direktori proyek.
3. Jalankan perintah `composer install` (jika vendor belum tersedia).
4. Jalankan perintah `php artisan serve`.
5. Akses `http://127.0.0.1:8000` di peramban Anda.

## 🎨 Desain UI/UX
Anda dapat melihat prototipe desain SeaGuard melalui tautan berikut:
[Lihat Desain SeaGuard di Figma](https://www.figma.com/design/x371SgcPRqugdxQj13WtHo/UI-UX?node-id=0-1&t=OSEc51hItWmq7m38-1)

Program ini dibuat oleh M. Abiel Adiguna Putra 2422011
Mahasiswa Institut Teknologi Batam
UTS Pemrograman Web
