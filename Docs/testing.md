# Pengujian dan Checklist Demo

## Pemeriksaan otomatis

Jalankan dari root repository:

```powershell
php artisan route:list --except-vendor
php artisan test
npm run build
```

FastAPI tidak memiliki suite tes Python otomatis di repository. Untuk memeriksa model dan endpoint secara manual, jalankan server seperti pada [Panduan Demo Lokal](../DEMO.md), lalu:

```powershell
Invoke-RestMethod http://127.0.0.1:8001/health | Format-List status,model_loaded,model_version
```

Jangan lanjutkan demo scan jika `model_loaded` bernilai `False`. Periksa `AI_SERVICE_TOKEN` tanpa mencetak atau menaruh nilainya di laporan.

### Hasil yang diverifikasi saat audit dokumentasi

- `php artisan route:list --except-vendor`: berhasil, 43 rute tampil.
- `php artisan test`: berhasil, 55 tes lulus dan 213 assertion.
- `npm run build`: berhasil dengan Vite 8.3.5.
- FastAPI `/health`: `status=ok`, `model_loaded=True`, model `mobilenetv2-retrained-20261118113617`.

Ini adalah pemeriksaan pada lingkungan lokal saat audit, bukan hasil evaluasi akurasi, uji integrasi Groq end-to-end, atau benchmark performa. Ulangi perintah sebelum demo dan catat hasil baru bila diperlukan.

## Checklist sebelum demo

- [ ] MySQL lokal aktif dan konfigurasi `DB_*` sesuai database demo.
- [ ] FastAPI berjalan pada `127.0.0.1:8001`; health check menyatakan model termuat.
- [ ] Laravel berjalan pada `127.0.0.1:8000`.
- [ ] Vite aktif dan aset antarmuka tampil.
- [ ] Akun yang digunakan dapat login dan telah terverifikasi.
- [ ] Konfigurasi Groq tersedia; credential tidak terlihat pada terminal, screenshot, atau presentasi.
- [ ] Gambar demonstrasi JPG/PNG/WEBP maksimal 10 MB siap; tidak memakai data kesehatan pribadi.

## Checklist skenario

### User, scan, dan CareBot

- [ ] Login/registrasi dan alur verifikasi email berjalan.
- [ ] Scan menerima file valid; uji juga format tidak didukung dan file di atas 10 MB.
- [ ] Hasil yang lolos gate menampilkan analisis dan disclaimer.
- [ ] Gambar `tidak_relevan`, confidence di bawah ambang, dan confidence tepat `0,70` ditolak; tidak ada panggilan penjelasan Groq.
- [ ] Uji kegagalan FastAPI dan Groq; kegagalan tidak ditampilkan sebagai hasil sukses.
- [ ] CareBot menjawab pertanyaan `HEALTH`, menolak `OTHER`, dan gagal tertutup bila klasifikasi scope tidak valid.
- [ ] Gambar yang dikirim melalui chat melewati CNN/gate; persetujuan upload gambar ditangani.
- [ ] Riwayat/filter, ekspor CSV, PDF scan accepted, PDF CareBot mandiri, dan PDF chat terkait scan berfungsi.
- [ ] Penghapusan scan menghapus gambar/chat terkait; penghapusan chat tidak menghapus scan.

### Otorisasi dan admin

- [ ] Akun kedua tidak dapat membuka gambar, chat, scan, PDF, atau menghapus riwayat milik akun pertama.
- [ ] Pengguna biasa tidak dapat membuka route admin; akun admin dapat mengakses dashboard, monitoring, users, reports, dan ekspor dataset.
- [ ] Ekspor dataset hanya berisi data yang memenuhi syarat status, label, dan persetujuan training.
- [ ] Periksa pembatasan laju scan/chat tanpa melakukan pengujian beban agresif pada layanan eksternal.

Jangan menjalankan reset database atau seeder hanya untuk menyiapkan demo. Gunakan data lokal yang sudah ada dan hapus/bersihkan data hanya melalui alur aplikasi yang dimaksud.
