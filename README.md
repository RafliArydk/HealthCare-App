# HealthCare — Hybrid AI Medical Assistant

HealthCare adalah aplikasi web Laravel untuk edukasi awal tentang luka dan obat. Versi target menggabungkan CNN MobileNetV2 melalui FastAPI dengan Groq LLM. Aplikasi tidak menggantikan dokter dan tidak memberikan diagnosis pasti.

## Status proyek

Laravel menyediakan autentikasi, dashboard, upload scan, penyimpanan gambar, riwayat, chat lanjutan, confidence gate, audit log, dan integrasi FastAPI/Groq. Fase finalisasi menambahkan ownership check, rate limit, validasi respons AI, error handling aman, loading state UI, dan artefak Docker. Deployment publik masih menunggu pilihan provider, domain, dan secret produksi.

## Prasyarat

- PHP 8.3+, Composer, Node.js/npm
- MySQL melalui Laragon/XAMPP
- Python 3.10+ untuk fase FastAPI
- Git

## Menjalankan Laravel saat ini

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan storage:link
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`. Pastikan database `healthcare_db` dibuat dan `.env` benar. Untuk frontend live reload gunakan terminal kedua: `npm run dev`.

## Docker

Salin `.env.example` ke `.env`, isi secret wajib, lalu jalankan `docker compose up --build -d`. Setelah container hidup, jalankan `docker compose exec app php artisan migrate --force`. Compose menyediakan Laravel, FastAPI, dan MySQL pada jaringan internal yang sama.

## Konfigurasi `.env`

Isi secara lokal dan jangan commit:

```env
APP_NAME=HealthCare
DB_CONNECTION=mysql
DB_DATABASE=healthcare_db
DB_USERNAME=root
DB_PASSWORD=
GROQ_API_KEY=isi_api_key_lokal
GROQ_VISION_MODEL=qwen/qwen3.8-27b
GROQ_TIMEOUT=30
GROQ_MAX_TOKENS=800
GROQ_TEMPERATURE=0.4
AI_SERVICE_URL=http://127.0.0.1:8001
AI_SERVICE_TOKEN=token_lokal
```

## Menjalankan AI service pada fase integrasi

```powershell
cd ai-service
python -m venv .venv
.venv\Scripts\activate
pip install -r requirements.txt
uvicorn app.main:app --reload --port 8001
```

## Retraining dari data user

Scan dengan consent training disimpan sebagai metadata di database dan gambarnya di
`storage/app/private/scans`. Retraining tidak berjalan setiap upload karena proses
training berat dan model baru perlu divalidasi terlebih dahulu. Setelah mengatur
`AI_RETRAIN_ENABLED=true`, jalankan dari root proyek:

```powershell
php artisan ai:retrain --dry-run
php artisan ai:retrain --include-base-dataset
```

Command membuat manifest otomatis dari scan `accepted` dengan
`consent_training=true`, lalu menjalankan `train_retrain.py`. Setelah berhasil,
restart FastAPI agar model baru dimuat. Untuk otomatisasi terjadwal, gunakan
Windows Task Scheduler atau cron pada waktu maintenance, bukan setiap upload.

## Alur fitur target

```text
Upload → validasi → CNN/FastAPI → confidence gate → kategori otomatis (`luka`/`obat`)
       ├─ ditolak: simpan event dan minta foto ulang
       └─ diterima: Groq → disclaimer → simpan → tampilkan
```

## Dokumentasi

- [PRD](PRD.md) — kebutuhan produk dan aturan bisnis.
- [TRD](TRD.md) — arsitektur, API, schema, keamanan, dan NFR.
- [Implementation Plan](IMPLEMENTATION%20PLAN.md) — fase pengerjaan manual.
- [Testing Plan](testing.md) — test case dan gate rilis.
- [Deployment checklist](deployment.md) — verifikasi sebelum dan sesudah deployment publik.

## Pindah PC ke laptop

Clone/pull source dari Git, lalu pindahkan manual `.env` dan dump database MySQL bila data diperlukan. Gambar scan disimpan di `storage/app/private` dan tidak boleh dipindahkan ke `public/storage`; gunakan route aplikasi yang terproteksi untuk mengaksesnya. `vendor` dan `node_modules` dibuat ulang dengan `composer install` dan `npm install`.

Buat akun user dan admin melalui seeder atau proses administrasi lokal. Jangan menyimpan password demo di dokumentasi atau repository.