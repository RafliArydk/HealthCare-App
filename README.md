# HealthCare

HealthCare adalah prototipe web edukasi lokal untuk memberi informasi awal dari gambar luka atau kemasan obat dan menjawab pertanyaan kesehatan. Arsitekturnya menggabungkan Laravel, layanan klasifikasi CNN MobileNetV2 melalui FastAPI, dan Groq untuk analisis lanjutan setelah gambar lolos confidence gate.

HealthCare **bukan alat diagnosis atau resep**, tidak menggantikan tenaga kesehatan, dan tidak ditujukan untuk penggunaan klinis atau deployment publik. Hasil AI dapat keliru.

## Fitur terpasang

- Registrasi/login, verifikasi email, profil, dan dashboard pengguna.
- AI Scan dengan gate penolakan label `tidak_relevan` atau confidence `<= 0,70`.
- CareBot dengan klasifikasi cakupan kesehatan `HEALTH`/`OTHER`.
- Riwayat pribadi, filter, ekspor CSV, unduh PDF scan dan transkrip CareBot.
- Halaman admin, monitoring, laporan, dan ekspor dataset berizin.
- Penyimpanan gambar privat dan pemeriksaan kepemilikan pada rute terkait.

## Dokumentasi

- [Panduan Demo Lokal](DEMO.md) — menjalankan layanan dan skenario presentasi.
- [Snapshot Teknis untuk Laporan Akhir](Docs/project-snapshot-laporan.md) — fakta implementasi, skema, versi, hasil cek, dan kekurangan bukti.
- [Dokumentasi Proyek](Docs/PROJECT_OVERVIEW.md) — gambaran sistem dan batasan.
- [Kebutuhan Produk](Docs/PRD.md) — ruang lingkup dan status kebutuhan.
- [Rancangan Teknis](Docs/TRD.md) — arsitektur, route, database, dan keamanan.
- [Pengujian dan Checklist Demo](Docs/testing.md) — tes otomatis dan skenario manual.
- [README AI Service](ai-service/README.md) — API FastAPI dan model.

## Teknologi

PHP/Laravel, MySQL (atau database sesuai konfigurasi), Python/FastAPI/TensorFlow, MobileNetV2, Groq API, Blade, Tailwind CSS, Alpine.js, Turbo, dan Vite. Versi lockfile serta runtime lokal tercatat di [Snapshot Teknis](Docs/project-snapshot-laporan.md); tidak semua versi merupakan pin manifest.

## Menjalankan demo

Ikuti [Panduan Demo Lokal](DEMO.md). Demo menggunakan layanan pada loopback, MySQL lokal, FastAPI, Laravel, dan Vite; dependency dan konfigurasi lokal diasumsikan sudah tersedia.
