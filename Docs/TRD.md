# Rancangan Teknis — HealthCare

## Arsitektur

```text
Browser → Laravel → MySQL
              ├── FastAPI → MobileNetV2
              └── Groq API (hanya setelah confidence gate lolos)
```

Laravel menangani autentikasi, validasi input, penyimpanan scan, alur chat, dan orkestrasi AI. Gambar scan tersimpan pada disk lokal privat; akses gambar melalui route aplikasi yang memeriksa pemilik scan atau role admin.

## Teknologi

- PHP 8.3+ dan Laravel 13
- MySQL untuk penyimpanan lokal
- Python, FastAPI, TensorFlow/Keras, Pillow, dan NumPy
- MobileNetV2 dalam format `.keras`
- Groq API untuk penjelasan lanjutan
- Blade dan Vite untuk antarmuka

## Layanan AI internal

- Health check: `GET /health`
- Prediksi: `POST /api/v1/predict`, multipart field `file`
- Tipe gambar yang diterima: JPEG, PNG, dan WEBP; maksimum 10 MB
- Prediksi dilindungi token internal yang sama pada konfigurasi FastAPI dan Laravel.

Respons prediksi berisi `label`, `confidence_score`, dan `model_version`. Label yang dikenal adalah `luka`, `obat`, dan `tidak_relevan`.

## Alur scan dan status

1. Laravel memvalidasi file dan catatan pengguna, lalu mengirim gambar ke FastAPI.
2. Bila layanan AI gagal, scan dicatat sebagai `failed` dan respons yang aman ditampilkan.
3. Hasil dengan label `tidak_relevan` atau confidence `<= 0.70` dicatat sebagai `rejected`; Groq tidak dipanggil.
4. Hasil lain diteruskan ke Groq. Jika Groq gagal, scan dicatat sebagai `failed`.
5. Hasil yang berhasil disimpan sebagai `accepted` bersama label CNN, confidence, versi model, dan disclaimer.

Nilai `status` yang digunakan: `pending`, `accepted`, `rejected`, atau `failed`.

## Penghapusan riwayat

Pengguna dapat menghapus scan miliknya beserta gambar dan chat terkait, atau menghapus pesan chat pada satu scan tanpa menghapus hasil scan. Kedua aksi memverifikasi kepemilikan scan; audit log tetap dipertahankan.

## Konfigurasi lokal

Konfigurasi disimpan di `.env` root dan tidak boleh dimasukkan ke Git:

- Laravel/MySQL: `APP_KEY`, `DB_*`
- FastAPI: `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`
- Groq: `GROQ_API_KEY`, `GROQ_VISION_MODEL`, `GROQ_TIMEOUT`, `GROQ_MAX_TOKENS`, `GROQ_TEMPERATURE`

Gunakan `config/services.php` sebagai sumber konfigurasi service Laravel. Detail menjalankan layanan ada di [Panduan Demo Lokal](../DEMO.md).

## Batasan operasional

- Demo hanya untuk loopback lokal; jangan membuka server debug atau secret ke jaringan publik.
- Gambar scan dan database berada di lingkungan lokal dan tidak dimaksudkan sebagai penyimpanan production.
- Confidence gate membatasi kapan Groq dipanggil, tetapi tidak menjamin hasil medis benar.
- Jangan menggunakan gambar pasien atau data pribadi untuk demo.
