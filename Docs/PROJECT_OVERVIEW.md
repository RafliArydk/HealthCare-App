# Dokumentasi Proyek HealthCare

## Ringkasan

HealthCare adalah prototipe web edukasi lokal untuk informasi awal dari gambar luka atau kemasan obat dan percakapan kesehatan. Laravel mengatur autentikasi, validasi, penyimpanan privat, riwayat, dan orkestrasi dua layanan AI: FastAPI/MobileNetV2 untuk klasifikasi gambar serta Groq untuk analisis lanjutan dan CareBot.

Aplikasi bukan alat diagnosis atau resep dan tidak menggantikan tenaga kesehatan. Sistem tidak menjamin kebenaran prediksi atau jawaban, serta tidak ditujukan untuk penggunaan klinis/deployment publik.

## Tujuan dan ruang lingkup implementasi

- Mengklasifikasikan gambar ke kelas `luka`, `obat`, atau `tidak_relevan`.
- Menolak label `tidak_relevan` dan confidence `<= 0,70` sebelum analisis gambar Groq.
- Menyediakan informasi edukatif, CareBot dengan klasifikasi cakupan `HEALTH`/`OTHER`, dan disclaimer.
- Menyimpan riwayat scan/chat, menyediakan PDF/CSV untuk pengguna, dan halaman monitoring admin.
- Mengamankan data dengan autentikasi, verifikasi email, role admin, pemeriksaan kepemilikan, dan storage privat.

Fitur yang belum terpasang tidak dinyatakan sebagai implementasi. Target proposal dan kebutuhan bukti dibedakan dari hasil pengujian.

## Arsitektur dan alur

```text
Browser → Laravel → database
                  ├── FastAPI → MobileNetV2 → confidence gate
                  └── Groq API ← scan yang lolos / CareBot
```

Laravel memvalidasi lalu menyimpan gambar pada disk privat, FastAPI memproses gambar `224 × 224` RGB dengan normalisasi `/255`, dan mengembalikan label/confidence/versi model. Laravel menolak label `tidak_relevan` atau skor `<= 0,70`; hanya hasil lain yang diteruskan sebagai gambar ke Groq. CareBot memeriksa cakupan pesan teks sebagai `HEALTH`/`OTHER`; gambar yang dikirim di chat tetap harus lolos CNN/gate.

Status scan yang digunakan adalah `pending`, `accepted`, `rejected`, atau `failed`. Rute aplikasi user memerlukan login dan verifikasi email; rute admin memerlukan role `admin`.

## AI, data, dan keluaran

Inferensi menggunakan MobileNetV2 tiga kelas dalam urutan `luka`, `obat`, `tidak_relevan`. Skrip retraining, notebook training awal, preprocessing, nilai ambang, dan status evaluasi dijelaskan di snapshot teknis. Notebook tidak menyimpan output evaluasi, sehingga akurasi/precision/recall/F1/confusion matrix belum dapat dikutip sebagai hasil terverifikasi.

Database menyimpan akun, scan, chat, serta audit log. Chat dapat berhubungan dengan scan atau menjadi percakapan mandiri melalui ID percakapan. Gambar scan berada di storage privat. Pengguna dapat mengunduh PDF scan yang diterima dan PDF transkrip CareBot, serta mengekspor CSV riwayat. Admin memiliki dashboard/monitoring/laporan dan ekspor dataset CSV dengan syarat consent.

## Bukti dan rujukan

Versi dependency, detail route dan migrasi, indeks, kontrol keamanan, hasil pemeriksaan, serta daftar bukti yang masih harus dikumpulkan untuk Laporan Akhir dijabarkan pada [Snapshot Teknis untuk Laporan Akhir](project-snapshot-laporan.md).

Lihat [Panduan Demo Lokal](../DEMO.md), [Kebutuhan Produk](PRD.md), [Rancangan Teknis](TRD.md), dan [Pengujian dan Checklist Demo](testing.md).
