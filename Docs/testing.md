# Pengujian dan Checklist Demo

## Pengujian otomatis Laravel

Jalankan dari root proyek:

```powershell
php artisan test
```

Test PHP FastAPI otomatis belum tersedia dalam repository. Untuk memeriksa layanan AI secara manual, jalankan demo sesuai [Panduan Demo Lokal](../DEMO.md) dan periksa `GET /health`.

## Checklist sebelum demo

- [ ] MySQL lokal aktif dan konfigurasi database di `.env` dapat digunakan.
- [ ] FastAPI berjalan pada `127.0.0.1:8001`.
- [ ] Health check menunjukkan `status=ok` dan `model_loaded=True`.
- [ ] Laravel berjalan pada `127.0.0.1:8000`.
- [ ] Vite berjalan dan tampilan termuat dengan benar.
- [ ] Akun yang akan dipakai sudah dapat login dan terverifikasi.
- [ ] Konfigurasi Groq tersedia tanpa menampilkan API key.
- [ ] Gambar demo tersedia; tidak menggunakan data kesehatan pribadi.

## Checklist alur

- [ ] Pengguna dapat login dan membuka dashboard.
- [ ] Form scan menerima gambar dengan format dan ukuran yang didukung.
- [ ] Hasil yang lolos gate menampilkan analisis dan disclaimer.
- [ ] Hasil tidak relevan atau confidence `<= 0.70` ditolak tanpa analisis Groq.
- [ ] Chat lanjutan dan riwayat pemeriksaan dapat dibuka.
- [ ] Hapus scan menghapus gambar dan chat terkait; pengguna lain tidak dapat menghapus data tersebut.
- [ ] Hapus chat pada halaman scan membersihkan pesan tetapi mempertahankan hasil scan.
- [ ] Halaman admin ditunjukkan hanya jika akun admin tersedia.

Jangan menjalankan reset database atau seeder hanya untuk menyiapkan demo; gunakan data lokal yang sudah ada.
