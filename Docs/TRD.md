# Rancangan Teknis — HealthCare

## Komponen

```text
Browser → Laravel 13 → MySQL/database terkonfigurasi
                    ├── FastAPI → TensorFlow/Keras MobileNetV2
                    └── Groq API → analisis gambar / CareBot
```

Laravel mengelola autentikasi, validasi, route, otorisasi, PDF/CSV, dan penyimpanan. Browser tidak memanggil FastAPI secara langsung. Versi dependency/runtime, termasuk rentang yang ditentukan manifest dan versi yang benar-benar terpasang saat audit, dicantumkan di [Snapshot Teknis](project-snapshot-laporan.md).

## Layanan klasifikasi

- `GET /health`
- `POST /api/v1/predict`, multipart `file`, header `x-ai-service-token`
- Gambar JPEG/PNG/WEBP hingga 10 MB
- Respons: `label`, `confidence_score` (0–1), `model_version`
- Kelas inferensi berurutan: `luka`, `obat`, `tidak_relevan`
- Preprocessing: RGB, `224 × 224`, nilai piksel dibagi `255`

Model dimuat saat startup. Token internal harus tersedia pada FastAPI dan Laravel; jangan dokumentasikan nilainya.

## Alur status

1. Laravel memvalidasi form dan menyimpan gambar pada disk lokal privat.
2. Kegagalan layanan CNN dicatat sebagai `failed`.
3. Label `tidak_relevan` atau confidence `<= 0,70` menjadi `rejected`; Groq tidak dipanggil untuk penjelasan gambar.
4. Jika lolos, Laravel memanggil Groq. Kegagalan Groq menjadi `failed`.
5. Analisis yang berhasil menjadi `accepted`, disimpan dengan label, confidence, versi model, dan disclaimer.

CareBot memeriksa cakupan pesan teks melalui klasifikasi `HEALTH`/`OTHER`; pesan `OTHER` ditolak, sedangkan jawaban terkait kesehatan diminta pada panggilan lanjutan. Gambar chat juga melewati layanan klasifikasi dan gate. Percakapan mandiri memakai UUID session; chat terkait scan disimpan dengan `scan_id`.

## Rute aplikasi dan perlindungan

Daftar metode/path lengkap serta kelompok middleware ada di [Snapshot Teknis](project-snapshot-laporan.md). Secara ringkas, scan/chat/riwayat/PDF memerlukan autentikasi dan verifikasi email; profil memerlukan autentikasi; rute admin menambah middleware role. Route scan dibatasi 10 permintaan/menit dan route pengiriman chat 30 permintaan/menit.

Storage `local` diarahkan ke `storage/app/private`. Route gambar membatasi akses ke pemilik atau admin; PDF scan dan transkrip terkait scan dibatasi ke pemilik. PDF scan hanya tersedia bila statusnya `accepted`. CSV riwayat hanya berisi data user yang login; ekspor dataset admin memerlukan consent, label, dan status diterima.

## Data dan optimasi

Migrasi mendefinisikan tabel domain `users`, `scans`, `chats`, `audit_logs` beserta tabel infrastruktur Laravel. Chat mendukung `scan_id` nullable dan `conversation_id` nullable. Indeks eksplisit, kolom penting, relasi, pagination, eager loading, streaming CSV, serta batas pengukuran performa tercatat pada [Snapshot Teknis](project-snapshot-laporan.md).

## Konfigurasi dan batas operasional

Nama variabel yang digunakan: `APP_KEY`, `DB_*`, `MAIL_*`, `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`, `AI_SERVICE_TIMEOUT`, `GROQ_API_KEY`, `GROQ_VISION_MODEL`, `GROQ_TIMEOUT`, `GROQ_MAX_TOKENS`, dan `GROQ_TEMPERATURE`. Retraining opsional memakai `AI_RETRAIN_*`/`RETRAIN_*`. Jangan menaruh nilai secret di repo, screenshot, atau laporan.

Gunakan layanan hanya pada loopback lokal untuk demo. Gambar/database lokal, middleware, dan guardrail saat ini bukan jaminan keamanan atau kesiapan deployment production.
