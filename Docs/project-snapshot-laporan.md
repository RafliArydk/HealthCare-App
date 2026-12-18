# Snapshot Teknis HealthCare untuk Laporan Akhir

Dokumen ini merangkum fakta yang diverifikasi langsung terhadap source code, migrasi, manifest dependency, dan pemeriksaan yang dijalankan saat audit dokumentasi. Angka hasil hanya dicantumkan bila ada keluaran pemeriksaan yang mendukungnya. Snapshot ini bukan bukti evaluasi klinis atau eksperimen model.

## Status informasi

- **Implementasi terverifikasi**: perilaku yang tampak pada source/config/migrasi.
- **Pemeriksaan terverifikasi**: hasil perintah atau endpoint yang dijalankan saat audit; bukan tolok ukur performa.
- **Target/klaim belum terverifikasi**: rencana atau angka tanpa artefak evaluasi yang dapat diperiksa.

## Ringkasan, tujuan, dan batasan

HealthCare adalah prototipe web edukasi lokal untuk memberi informasi awal dari gambar luka atau kemasan obat dan menjawab pertanyaan kesehatan melalui CareBot. Aplikasi menggunakan arsitektur Hybrid AI: Laravel mengorkestrasi alur, FastAPI menjalankan klasifikasi CNN MobileNetV2, dan Groq memberikan penjelasan multimodal setelah gambar lolos confidence gate serta melayani pemeriksaan cakupan dan percakapan CareBot.

Aplikasi **bukan alat diagnosis atau resep**, tidak menggantikan tenaga kesehatan, dan tidak ditujukan untuk penggunaan klinis atau deployment publik. Prediksi CNN dan respons LLM dapat keliru; skor confidence bukan ukuran kebenaran saran medis. Untuk kondisi serius atau darurat, pengguna harus menghubungi tenaga kesehatan.

## Stack dan versi yang diverifikasi

Versi berikut berasal dari lockfile atau runtime lokal yang diperiksa. Constraint pada manifest dan versi yang terpasang adalah informasi berbeda.

| Komponen | Versi / constraint terverifikasi | Sumber/status |
|---|---|---|
| PHP | `^8.3`; runtime audit `8.4.27` | `composer.json`, `php -v` |
| Laravel | `13.38.0` | `composer.lock`, `artisan --version` |
| DomPDF Laravel | `3.1.2` | `composer.lock` |
| PHPUnit | `12.5.40` | `composer.lock` |
| Database | Binary MySQL lokal melaporkan `8.4.3`; versi instance server yang aktif tidak diverifikasi. Suite tes menggunakan SQLite in-memory. | `mysql --version`, `phpunit.xml` |
| Python | runtime virtualenv audit `3.13.0` | `ai-service\.venv` lokal; bukan pin di manifest |
| FastAPI | terpasang `0.162.5`; constraint `>=0.115,<1.0` | runtime virtualenv dan `ai-service/requirements.txt` |
| TensorFlow / Keras | terpasang `2.21.0` / `3.15.1`; constraint TensorFlow `>=2.20,<3.0` | runtime virtualenv dan `ai-service/requirements.txt` |
| NumPy / Pillow | terpasang `2.5.4` / `12.3.0`; constraint masing-masing `>=2.1,<3.0` / `>=11.0,<13.0` | runtime virtualenv dan `ai-service/requirements.txt` |
| Uvicorn / Pydantic | terpasang `0.54.0` / `2.14.3`; constraint `>=0.34,<1.0` / `>=2.10,<3.0` | runtime virtualenv dan `ai-service/requirements.txt` |
| python-multipart | constraint `>=0.0.20,<1.0` | `ai-service/requirements.txt`; versi terpasang tidak dicantumkan |
| Tailwind CSS / Alpine.js / Vite | `4.3.3` / `3.17.5` / `8.3.5` | `package-lock.json` |
| Laravel Vite plugin / Turbo | `3.2.0` / `8.0.23` | `package-lock.json` |
| Node.js / npm | runtime audit `22.12.0` / `10.9.0` | runtime lokal |

`composer.json` mensyaratkan PHP `^8.3`, Laravel `^13.17`, dan `barryvdh/laravel-dompdf` `^3.1`. `package.json` menyatakan rentang dependency frontend; versi tabel yang pasti adalah hasil resolusi lockfile. Versi MySQL tidak disimpulkan dari konfigurasi.

## Arsitektur dan alur

```mermaid
flowchart LR
    Browser --> Laravel
    Laravel --> DB[(MySQL / database Laravel)]
    Laravel -->|gambar + token internal| FastAPI
    FastAPI --> CNN[MobileNetV2]
    CNN -->|label + confidence + versi model| Laravel
    Laravel -->|label tidak_relevan atau confidence <= 0,70| Reject[Tolak, simpan status]
    Laravel -->|lolos gate| Groq[Groq API]
    Groq --> Laravel
    Laravel -->|hasil, riwayat, PDF| Browser
```

### AI Scan

1. Rute Laravel menerima gambar JPEG/PNG/WEBP maksimal 10 MB, catatan opsional, dan field persetujuan training yang diwajibkan form.
2. Laravel menyimpan gambar pada disk `local` privat (`storage/app/private`) dan mengirimnya ke `POST /api/v1/predict` di FastAPI dengan header `x-ai-service-token`.
3. FastAPI memeriksa token, MIME type dan ukuran; model dimuat saat startup. Prediksi mengubah gambar menjadi RGB, me-resize ke `224 × 224`, membagi nilai piksel dengan `255`, lalu memilih skor tertinggi.
4. Urutan indeks kelas inferensi adalah `luka`, `obat`, `tidak_relevan`. Respons berisi label, `confidence_score` dalam rentang 0–1, dan `model_version`.
5. Laravel menolak label `tidak_relevan` **atau** confidence `<= 0,70`; tidak ada panggilan analisis Groq pada hasil yang ditolak. Status scan disimpan sebagai `rejected`. Kegagalan layanan CNN/Groq dicatat sebagai `failed`, bukan hasil sukses.
6. Hasil yang lolos diteruskan ke Groq bersama gambar dan konteks, disimpan sebagai `accepted`, dan ditampilkan dengan disclaimer.

### CareBot

Untuk pesan teks, Laravel mengirim permintaan klasifikasi cakupan ke Groq yang harus mengembalikan token `HEALTH` atau `OTHER`. Jawaban di luar cakupan ditolak; pesan kesehatan diteruskan ke permintaan jawaban CareBot. Gambar yang dikirim di chat terlebih dahulu melewati CNN dan gate. Chat dapat ditautkan ke scan atau mandiri; percakapan mandiri memakai UUID di session browser. Pesan dan jawaban disimpan dengan disclaimer.

### PDF dan administrasi

- PDF hasil scan hanya tersedia untuk scan berstatus `accepted`; unduhan dibatasi pada pemiliknya.
- PDF transkrip CareBot tersedia untuk percakapan mandiri aktif pada session browser atau percakapan terkait scan milik pengguna. PDF memakai renderer DomPDF dengan remote asset dinonaktifkan.
- Admin yang lolos middleware role dapat melihat dashboard, monitoring, daftar pengguna, laporan, dan mengekspor CSV data scan dengan label serta persetujuan training yang berstatus `accepted` (juga status legacy `success`).

## Route aktual

Semua rute berikut berasal dari `routes/web.php` dan `routes/auth.php`. Rute aplikasi user memerlukan `auth` dan `verified`, kecuali profil yang hanya memerlukan `auth`; rute admin menambahkan middleware `admin`.

| Akses | Rute dan fungsi |
|---|---|
| Publik | `GET /` — halaman utama |
| Tamu | `GET/POST /register`, `GET/POST /login`, `GET/POST /forgot-password`, `GET/POST /forgot-password/verify`, `GET /forgot-password/reset`, `GET /reset-password/{token}`, `POST /reset-password` |
| Autentikasi | `GET /verify-email`, `GET /verify-email/{id}/{hash}`, `POST /email/verification-notification`, `GET/POST /confirm-password`, `PUT /password`, `POST /logout` |
| User terverifikasi | `GET /dashboard`, `GET/POST /scan`, `GET /scans/{scan}/image`, `GET /scans/{scan}/download`, `GET /chat/{scan?}`, `POST /chat/send`, `POST /chat/{scan}/send`, `DELETE /chat/{scan}/history`, `GET /chat/download`, `GET /chat/{scan}/download`, `GET /history`, `GET /history/export`, `DELETE /history/{scan}`, `GET /settings`, `GET /help` |
| User terautentikasi | `GET/PATCH/DELETE /profile` |
| Admin terverifikasi | `GET /admin/dashboard`, `/admin/monitoring`, `/admin/users`, `/admin/reports`, `/admin/export-csv` |

Rute scan dibatasi `10` permintaan per menit dan tiap rute pengiriman chat `30` per menit. Endpoint pemulihan/verifikasi email juga memiliki throttle; detailnya berada di `routes/auth.php`.

## Skema database

Migrasi mendefinisikan tabel domain dan tabel infrastruktur berikut:

| Tabel | Kolom penting / fungsi |
|---|---|
| `users` | `name`, `email` (unik), `email_verified_at`, `password`, `role` (default `user`), `profile_photo_path`, timestamps |
| `scans` | `user_id`, `image_path`, `notes`, `type`, `cnn_label`, `confidence_score`, `model_version`, `status`, `consent_training`, `error_code`, `initial_analysis`, timestamps |
| `chats` | `user_id` nullable, `scan_id` nullable, `conversation_id` UUID nullable, `sender`, `message`, timestamps |
| `audit_logs` | `user_id` dan `scan_id` nullable, `event_type`, metadata JSON, timestamps |
| Infrastruktur Laravel | `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

Relasi domain: user memiliki scan, chat, dan audit log; scan memiliki banyak chat dan audit log. `scan_id` nullable memungkinkan chat mandiri. `conversation_id` memisahkan percakapan mandiri per session browser. `chats.user_id` juga nullable untuk kompatibilitas data lama.

Indeks eksplisit utama dari migrasi:

- `scans (user_id, status)`, `(user_id, created_at)`, `(user_id, type, created_at)`;
- `chats (user_id, scan_id, conversation_id, created_at)`;
- `audit_logs (event_type, created_at)`.

Migrasi/framework juga membuat indeks key/foreign key dan indeks tabel session/cache/job. Keberadaan indeks adalah fakta implementasi; peningkatan waktu query belum dibuktikan dengan benchmark before/after.

## Model, training, dan status evaluasi

Model aktif dilaporkan health endpoint sebagai `mobilenetv2-retrained-20261118113617`. Kode prediksi menggunakan MobileNetV2 dan preprocessing `224 × 224`, RGB, `/255`; urutan kelas tetap `luka`, `obat`, `tidak_relevan`.

`train_retrain.py` secara default membaca manifest `storage/app/dataset/dataset.csv`, gambar lokal dari `storage/app/private/scans`, menulis ke `ai-service/models/model_cnn.keras`, menjalankan 8 epoch, batch size 16, validation split 0,2, dan seed 42. Dataset dasar tidak disertakan kecuali `--include-base-dataset`. Skrip meminta sedikitnya dua gambar per kelas sebelum training. Model menggunakan backbone MobileNetV2 pretrained ImageNet yang dibekukan, augmentasi flip/rotasi/zoom, Global Average Pooling, dropout 0,25, Dense softmax tiga kelas, Adam, categorical cross-entropy, dan accuracy. Parameter dapat diubah lewat opsi CLI/variabel `RETRAIN_*`.

Notebook `ai-service/notebooks/HealthCare_cnn_poc.ipynb` menjelaskan training awal dan kode evaluasi test set (accuracy, confusion matrix, precision, recall, F1), tetapi tidak menyimpan output eksekusi. Karena itu tidak ada metrik evaluasi yang dapat diklaim dari notebook saat ini. Parameter training awal di notebook berbeda dari skrip retraining; jangan mencampur keduanya sebagai satu konfigurasi.

Target/klaim yang pernah dicatat sebagai proposal—akurasi minimal 85%, latency P95 di bawah 5 detik, penolakan di atas 90%, dan klaim akurasi 99,56%—**bukan hasil eksperimen terverifikasi**. Tidak ditemukan artefak hasil test set yang membuktikan angka tersebut.

## Fitur UI, performa, dan keamanan

Implementasi UI yang terverifikasi mencakup pratinjau riwayat yang merender Markdown dengan HTML mentah disaring sebelum diringkas, pemformatan label kategori, label akun berdasarkan role, filter pencarian/tanggal/kategori, rentang laporan admin, tampilan responsif, dan indikator/loading state pada form scan, chat, login, dan registrasi. Vite membangun CSS Tailwind dan JavaScript Alpine/Turbo.

Optimasi yang tampak pada kode adalah indeks database di atas, eager loading relasi pada monitoring admin dan PDF scan, pagination riwayat/admin, serta streaming ekspor CSV menggunakan cursor. Build Vite berhasil, tetapi hasil build tidak mengukur peningkatan performa aplikasi. Tidak ada angka benchmark before/after, latency P95, atau metrik UI yang terukur dalam bukti audit.

Kontrol yang terverifikasi:

- scan/chat/riwayat/PDF memerlukan autentikasi dan verifikasi email; pemilik diperiksa untuk chat, gambar, riwayat dan unduhan; akses gambar privat juga diberikan ke admin;
- area admin dibatasi middleware role `admin`; akses ID milik pengguna lain menghasilkan not-found pada jalur yang diuji;
- gambar berada di disk privat, bukan URL storage publik; AI internal memerlukan `AI_SERVICE_TOKEN`;
- ada throttle pada rute scan/chat/auth, validasi tipe/ukuran upload, header keamanan, serta audit event untuk aktivitas penting dan unduhan PDF;
- renderer PDF menonaktifkan resource remote. Pembatasan ini dan semua kontrol lain belum merupakan audit keamanan deployment.

Variabel konfigurasi yang diperlukan/digunakan meliputi `APP_KEY`, `DB_CONNECTION`/`DB_*`, `MAIL_*` sesuai mailer, `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`, `AI_SERVICE_TIMEOUT`, `GROQ_API_KEY`, `GROQ_VISION_MODEL`, `GROQ_TIMEOUT`, `GROQ_MAX_TOKENS`, dan `GROQ_TEMPERATURE`. Retraining opsional memakai `AI_RETRAIN_ENABLED`, `AI_RETRAIN_PYTHON`, dan `RETRAIN_*`. Dokumentasi hanya mencantumkan nama variabel, bukan nilai secret.

Nilai `GROQ_VISION_MODEL` yang diperiksa pada konfigurasi lokal audit ini adalah `qwen/qwen3.8-27b`; `config/services.php` memakai nilai tersebut sebagai default. Konfigurasi lokal dapat berubah dan harus diverifikasi kembali sebelum laporan diserahkan.

## Bukti pemeriksaan saat audit

| Pemeriksaan | Hasil yang benar-benar diperoleh |
|---|---|
| `php artisan route:list --except-vendor` | Berhasil; 43 rute tampil |
| `php artisan test` | Berhasil; 55 tes, 55 lulus, 213 assertion |
| `npm run build` | Berhasil; Vite 8.3.5 membangun aset |
| `GET http://127.0.0.1:8001/health` | `status=ok`, `model_loaded=True`, versi model `mobilenetv2-retrained-20261118113617` |

Hasil ini membuktikan route/test/build/health check pada lingkungan lokal saat audit saja. Tidak ada tes otomatis Python yang ditemukan dan tidak ada benchmark, evaluasi test set model, atau bukti hasil Groq end-to-end yang dicatat di sini.

## Kekurangan bukti sebelum laporan akhir

- Jalankan evaluasi model pada test set terpisah yang terdokumentasi; simpan sumber dan jumlah data per kelas, prosedur split, versi model, serta confusion matrix, precision, recall, F1 per kelas, dan accuracy.
- Ukur waktu proses dengan jumlah sampel dan kondisi perangkat/layanan yang dicatat; hitung latency P95 sebelum menyimpulkan target performa.
- Verifikasi ulang `GROQ_VISION_MODEL` dan konfigurasi runtime pada mesin yang dipakai presentasi tanpa menyalin secret.
- Uji manual alur Groq/scan/chat dan kasus kegagalan API, batas confidence tepat `0,70`, penolakan `tidak_relevan`, upload invalid/terlalu besar, pembatasan laju, serta akses silang pengguna untuk gambar dan semua PDF.
- Ambil screenshot antarmuka terbaru untuk lampiran dan catat lingkungan/perangkat yang digunakan.
- Jika laporan menyebut optimasi performa, lakukan pengukuran before/after; indeks/eager loading/Vite yang ada saat ini hanya fakta implementasi, belum bukti percepatan.

## Materi ringkas untuk laporan

**Metodologi/implementasi:** aplikasi web Laravel memvalidasi dan menyimpan gambar secara privat, meminta FastAPI menjalankan klasifikasi MobileNetV2 dengan tiga kelas, kemudian menerapkan gate label dan confidence sebelum mengirim gambar yang lolos ke Groq. Data scan, percakapan dan audit disimpan dalam basis data; kontrol autentikasi, verifikasi email, role admin, kepemilikan data, throttle, dan disclaimer diterapkan pada jalur terkait.

**Pengujian:** pada pemeriksaan lokal saat audit, route terdaftar sebanyak 43, suite Laravel meluluskan 55 tes dengan 213 assertion, build Vite berhasil, dan health endpoint FastAPI melaporkan model termuat. Hasil tersebut bukan evaluasi akurasi model atau uji kinerja.
