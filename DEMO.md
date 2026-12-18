# Panduan Demo Lokal HealthCare

Dokumen ini berisi persiapan singkat, cara menyalakan layanan, dan urutan demo aplikasi di laptop ini. Ini bukan panduan instalasi atau deployment.

## Sebelum mulai

- Pastikan dependency proyek dan virtual environment `ai-service\.venv` yang sudah ada tetap tersedia.
- Buka Laragon dan nyalakan MySQL. Apache tidak diperlukan karena Laravel dijalankan dengan `artisan serve`.
- Pastikan `.env` di root proyek sudah berisi konfigurasi database, `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`, dan `GROQ_API_KEY`. Jangan tampilkan atau bagikan nilai secret saat presentasi.
- Akun demo user dan admin tersedia di [DEMO_ACCOUNTS.md](DEMO_ACCOUNTS.md). File itu hanya ada di laptop ini dan diabaikan Git; tidak perlu registrasi atau verifikasi email untuk akun demo tersebut.
- Untuk demo scan, siapkan gambar JPG, PNG, atau WEBP berukuran maksimal 10 MB. Gunakan gambar demo, bukan foto pasien atau data kesehatan pribadi.

## Menyalakan aplikasi

Jalankan setiap perintah layanan di terminal PowerShell tersendiri dan biarkan terminal tetap terbuka selama demo.

### Terminal 1 — FastAPI dan model CNN

```powershell
cd C:\laragon\www\HealthCare-App\ai-service
$env:AI_SERVICE_TOKEN = "<salin nilai AI_SERVICE_TOKEN dari .env di root proyek>"
.\.venv\Scripts\python.exe -m uvicorn app.main:app --host 127.0.0.1 --port 8001
```

Nilai token di terminal harus sama dengan `AI_SERVICE_TOKEN` pada `.env` Laravel. Setelah server menyala, periksa statusnya di terminal lain:

```powershell
Invoke-RestMethod http://127.0.0.1:8001/health | Format-List status,model_loaded,model_version
```

Pastikan `status` bernilai `ok` dan `model_loaded` bernilai `True` sebelum melanjutkan demo scan.

### Terminal 2 — Laravel

```powershell
cd C:\laragon\www\HealthCare-App
php artisan serve --host 127.0.0.1 --port 8000
```

### Terminal 3 — aset frontend

```powershell
cd C:\laragon\www\HealthCare-App
npm run dev
```

Buka **http://127.0.0.1:8000** di browser. Gunakan alamat lokal ini; server demo tidak perlu dibuka ke jaringan publik.

## Alur presentasi

1. Tampilkan halaman utama dan ringkas tujuan aplikasi: memberi informasi awal tentang gambar obat atau luka, bukan membuat diagnosis.
2. Masuk dengan akun **user** dari `DEMO_ACCOUNTS.md`, lalu tunjukkan dashboard dan ringkasan aktivitas. Akun **admin** dapat dipakai untuk langkah monitoring opsional.
3. Buka **AI Scan**, pilih gambar demo yang jelas, tambahkan catatan bila perlu, setujui checkbox yang diperlukan, lalu jalankan analisis.
4. Jelaskan alur hasil: CNN/FastAPI memprediksi label dan confidence terlebih dahulu. Label tidak relevan atau confidence `<= 0.70` ditolak; hanya hasil yang lolos gate diteruskan ke Groq.
5. Tunjukkan hasil analisis dan disclaimer. Bila hasil ditolak, tunjukkan pesan penolakan dan bahwa analisis lanjutan tidak dijalankan.
6. Lanjutkan dengan chat terkait scan, lalu tunjukkan riwayat pemeriksaan.
7. Jika tersedia akun admin, tunjukkan dashboard atau monitoring admin sebagai bagian opsional.

Prediksi bergantung pada gambar dan model; jangan menjanjikan bahwa gambar tertentu pasti diterima atau menghasilkan label tertentu. Hasil hanya untuk demonstrasi dan edukasi awal, bukan saran medis profesional.

## Jika demo bermasalah

- **Health check menunjukkan `model_loaded=False`:** pastikan file model tersedia di `ai-service\models\model_cnn.keras`, lalu mulai ulang FastAPI.
- **FastAPI membalas 401 atau 503:** samakan token pada terminal FastAPI dan `AI_SERVICE_TOKEN` di `.env`, lalu mulai ulang layanan.
- **Analisis scan gagal:** pastikan FastAPI tetap berjalan, konfigurasi Groq tersedia di `.env`, dan laptop memiliki koneksi internet.
- **Tampilan tanpa style atau aset tidak muncul:** pastikan terminal `npm run dev` masih berjalan.
- **Login ditolak:** gunakan akun yang sudah diverifikasi; untuk akun baru, cek tautan verifikasi lokal di `storage/logs/laravel.log`.

## Mengakhiri demo

Tekan `Ctrl+C` pada terminal FastAPI, Laravel, dan Vite. Setelah itu, hentikan MySQL dari Laragon bila tidak lagi diperlukan.

## Alur aplikasi dan teknologi

### Gambaran arsitektur

Browser mengakses aplikasi Laravel. Laravel menangani autentikasi, halaman, validasi input, penyimpanan riwayat, dan komunikasi dengan dua layanan AI:

```text
Browser
  └─ Laravel (PHP, Blade)
       ├─ MySQL: akun, scan, chat, dan log aktivitas
       ├─ FastAPI (Python): klasifikasi awal gambar dengan CNN
       └─ Groq API: penjelasan gambar dan jawaban CareBot
```

### Alur masuk dan peran

1. Pengguna masuk dengan akun user atau admin.
2. Laravel memeriksa autentikasi dan peran akun.
3. User diarahkan ke dashboard pribadi; admin ke dashboard admin yang menampilkan statistik global.
4. Halaman scan, chat, riwayat, dan pengaturan hanya tersedia setelah login. Jika pengunjung membuka scan dari landing page, ia diminta login lalu dikembalikan ke halaman scan.

### Alur AI Scan

1. User memilih gambar JPG, PNG, atau WEBP (maksimal 10 MB), memberi persetujuan yang diminta, lalu mengirimnya dari halaman scan.
2. Laravel memvalidasi file dan menyimpan gambar pada storage lokal aplikasi.
3. Laravel mengirim gambar ke layanan FastAPI internal. Endpoint prediksi dilindungi `AI_SERVICE_TOKEN`.
4. FastAPI membuka model CNN yang sudah dimuat saat server berjalan, mengubah gambar menjadi RGB berukuran 224 × 224, lalu mengembalikan label (`luka`, `obat`, atau `tidak_relevan`), skor confidence, dan versi model.
5. Laravel menerapkan guardrail: label `tidak_relevan` atau confidence **70% ke bawah** akan ditolak, dicatat ke riwayat, dan tidak diteruskan ke analisis Groq.
6. Jika lolos, Laravel mengirim gambar dan konteks singkat ke Groq menggunakan model yang ditentukan `GROQ_VISION_MODEL`. Hasil analisis disimpan bersama label, confidence, dan disclaimer.
7. User dapat melihat detail hasil, bertanya lanjutan lewat CareBot, atau membuka hasilnya lagi dari riwayat.

Confidence adalah skor keyakinan model terhadap kelas prediksi, bukan jaminan akurasi atau diagnosis medis.

### Alur CareBot

1. Untuk pesan teks, Laravel mengirim pertanyaan terbaru dan konteks percakapan terbatas ke Groq untuk memeriksa apakah topiknya berkaitan dengan kesehatan.
2. Jika di luar cakupan, CareBot mengirim penolakan yang mengarahkan pengguna kembali ke topik kesehatan. Jika terkait kesehatan, Laravel meminta jawaban CareBot pada panggilan berikutnya.
3. Saran aktivitas fisik dan gaya hidup sehat masih termasuk cakupan. Pertanyaan matematika, trivia, coding, dan navigasi tidak dijawab.
4. Jika user mengirim gambar di chat, gambar melewati klasifikasi CNN dan confidence gate terlebih dahulu. Gambar yang lolos dapat diteruskan ke Groq bersama pesan.
5. Pesan user dan balasan CareBot disimpan agar bisa ditampilkan kembali pada percakapan/riwayat yang sesuai.

### Halaman dashboard dan admin

- Dashboard user merangkum scan dan pesan chat milik user tersebut.
- Admin dapat memantau scan, akun, laporan, dan audit aktivitas lintas pengguna.
- Laporan admin dapat difilter berdasarkan 7 hari, 1 bulan, 1 tahun, semua waktu, atau rentang tanggal manual.
- Ekspor dataset hanya mencakup scan yang lolos, memiliki label CNN, dan memiliki persetujuan penggunaan untuk training.

### Komponen yang digunakan

- **Laravel 13, PHP, Blade** — halaman web, autentikasi, validasi, dan alur aplikasi.
- **MySQL** — data akun, riwayat scan/chat, dan log audit.
- **FastAPI, Python, TensorFlow/Keras, MobileNetV2** — layanan klasifikasi gambar internal.
- **Groq API** — analisis multimodal setelah scan lolos guardrail serta pemeriksaan cakupan dan jawaban CareBot.
- **Tailwind CSS, Alpine.js, Vite** — styling, interaksi antarmuka, dan aset frontend.
- **Laragon** — menjalankan MySQL secara lokal pada laptop demo.

Semua komponen ini digunakan untuk demonstrasi lokal. Hasil AI tetap bersifat informasi awal dan tidak menggantikan pemeriksaan tenaga kesehatan.
