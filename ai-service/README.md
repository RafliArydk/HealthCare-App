# HealthCare AI Service

Layanan FastAPI internal untuk klasifikasi gambar pada prototipe HealthCare. Layanan memuat `models/model_cnn.keras` saat startup dan membaca versi model dari `models/model_version.txt`.

## API

- `GET /health` — status layanan, apakah model termuat, dan versi model.
- `POST /api/v1/predict` — multipart field `file`; memerlukan header `x-ai-service-token`.
- Tipe yang diterima: JPEG, PNG, WEBP; maksimum 10 MB.
- Respons prediksi memuat `label`, `confidence_score` (0–1), dan `model_version`.

Urutan label yang dipakai inferensi adalah `luka`, `obat`, `tidak_relevan`. Gambar dikonversi ke RGB, diubah menjadi `224 × 224`, dan dinormalisasi dengan membagi piksel dengan `255`. Laravel menolak label `tidak_relevan` atau confidence `<= 0,70` sebelum analisis gambar Groq.

Rentang dependency Python ada di [requirements.txt](requirements.txt); versi runtime lokal yang diperiksa, konfigurasi model aktif, batas evaluasi, dan alur layanan tercatat di [Snapshot Teknis](../Docs/project-snapshot-laporan.md).

## Menjalankan demo lokal

Ikuti [Panduan Demo Lokal](../DEMO.md) untuk perintah menjalankan Uvicorn, menyetel token internal tanpa membagikannya, memeriksa health endpoint, dan menguji alur aplikasi. Layanan ini bukan API publik atau panduan deployment.
