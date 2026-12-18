# HealthCare AI Service

Layanan internal FastAPI untuk klasifikasi gambar pada alur demo HealthCare. Layanan memuat model CNN dari `models/model_cnn.keras` dan versi model dari `models/model_version.txt`.

## Endpoint

- `GET /health` — status layanan dan status pemuatan model.
- `POST /api/v1/predict` — prediksi gambar dengan multipart field `file`; memerlukan token internal.

Prediksi hanya menerima JPEG, PNG, atau WEBP hingga 10 MB. Laravel menggunakan label dan confidence dari layanan ini untuk menentukan apakah gambar ditolak atau diteruskan ke Groq.

## Menjalankan demo

Instruksi menjalankan FastAPI, pemeriksaan health, dan alur demo lengkap tersedia di [Panduan Demo Lokal](../DEMO.md). Tidak ada instruksi instalasi atau deployment di sini.
