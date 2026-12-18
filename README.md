# HealthCare

HealthCare adalah aplikasi web demonstrasi untuk informasi awal seputar gambar luka ringan dan kemasan obat. Aplikasi menggunakan Laravel sebagai web app, FastAPI dengan MobileNetV2 untuk klasifikasi gambar, dan Groq untuk penjelasan lanjutan setelah hasil klasifikasi lolos confidence gate.

HealthCare bukan alat diagnosis dan tidak menggantikan dokter atau tenaga kesehatan. Proyek ini dijalankan secara lokal untuk demo, bukan panduan deployment.

## Panduan demo

Ikuti [Panduan Demo Lokal](DEMO.md) untuk menyalakan MySQL, FastAPI, Laravel, dan Vite, memeriksa model, serta mengikuti alur presentasi. Panduan tersebut mengasumsikan dependency dan konfigurasi lokal sudah tersedia; tidak berisi langkah instalasi.

## Fitur

- Login dan registrasi dengan verifikasi email.
- Scan gambar luka atau obat dan penjelasan edukatif.
- Gate CNN untuk menolak gambar yang tidak relevan atau confidence rendah.
- Chat lanjutan dan riwayat pemeriksaan.
- Halaman monitoring untuk akun admin.

## Dokumentasi

- [Panduan Demo Lokal](DEMO.md) — cara menyalakan layanan dan alur presentasi.
- [Dokumentasi Proyek](Docs/PROJECT_OVERVIEW.md) — gambaran sistem, fitur, arsitektur, AI, alur data, dan batasan untuk bahan laporan akhir.
- [Product Requirements](Docs/PRD.md) — tujuan, ruang lingkup, dan batasan produk.
- [Technical Requirements](Docs/TRD.md) — arsitektur dan alur teknis yang diterapkan.
- [Testing](Docs/testing.md) — perintah pengujian dan checklist pemeriksaan demo.

## Teknologi

- PHP dan Laravel
- MySQL
- Python, FastAPI, TensorFlow/Keras, dan MobileNetV2
- Groq API
- Blade, Tailwind CSS, Alpine.js, dan Vite
