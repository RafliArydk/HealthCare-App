# Kebutuhan Produk — HealthCare

## Tujuan dan pengguna

HealthCare adalah prototipe edukasi lokal bagi pengguna yang ingin memperoleh informasi awal dari foto luka atau kemasan obat dan bertanya tentang topik kesehatan. Admin memiliki fasilitas monitoring dan pelaporan.

Produk **bukan alat diagnosis atau resep**, tidak menggantikan tenaga kesehatan, dan tidak menjamin kebenaran keluaran AI. Penggunaan pada kondisi berat/darurat harus diarahkan ke tenaga kesehatan.

## Ruang lingkup yang terpasang

- Registrasi/login, verifikasi email, profil, dashboard user, dan middleware admin.
- Unggah JPEG/PNG/WEBP maksimal 10 MB; klasifikasi CNN tiga kelas dan gate penolakan `tidak_relevan` atau confidence `<= 0,70`.
- Groq menjelaskan gambar yang lolos gate; CareBot mengklasifikasikan cakupan `HEALTH`/`OTHER`.
- Riwayat pribadi dengan pencarian/filter, CSV, penghapusan sesuai pemilik, serta unduhan PDF satuan untuk scan yang diterima dan transkrip CareBot.
- Dashboard admin, monitoring, daftar user, laporan, dan ekspor dataset dengan consent training.
- Gambar tersimpan pada disk privat dan rute data memeriksa autentikasi/otorisasi.

## Di luar ruang lingkup

Diagnosis klinis, resep, deployment publik, aplikasi mobile native, atau retraining otomatis saat setiap gambar diunggah bukan fungsi yang dijanjikan.

## Target dan status bukti

Confidence gate `0,70` adalah aturan implementasi, bukan target akurasi. Angka proposal seperti accuracy minimal 85%, latency P95 di bawah 5 detik, tingkat penolakan lebih dari 90%, dan klaim accuracy 99,56% tidak dibuktikan oleh output evaluasi model di repository; jangan menyajikannya sebagai hasil eksperimen.

Kriteria yang dapat diuji pada demo meliputi alur diterima/ditolak/gagal, respons CareBot, PDF/CSV, otorisasi antar-user, role admin, dan kondisi layanan AI. Daftar pengujian serta batas bukti ada di [Pengujian dan Checklist Demo](testing.md) dan [Snapshot Teknis](project-snapshot-laporan.md).
