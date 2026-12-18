# Panduan Demo Lokal HealthCare

Panduan ini untuk menjalankan dan mempresentasikan prototipe pada laptop lokal. Bukan panduan instalasi production atau deployment publik.

## Persiapan

- Dependency PHP/Node dan virtual environment `ai-service\.venv` sudah tersedia.
- Nyalakan MySQL dari Laragon. Laravel dijalankan melalui `artisan serve`; Apache tidak diperlukan.
- Siapkan `.env` root tanpa menampilkan nilai credential. Variabel yang dipakai mencakup `APP_KEY`, `DB_*`, `MAIL_*` sesuai mailer, `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`, `AI_SERVICE_TIMEOUT`, `GROQ_API_KEY`, `GROQ_VISION_MODEL`, `GROQ_TIMEOUT`, `GROQ_MAX_TOKENS`, dan `GROQ_TEMPERATURE`.
- File akun demo lokal, jika tersedia, ada di [DEMO_ACCOUNTS.md](DEMO_ACCOUNTS.md). File itu tidak dilacak Git; jangan commit atau membagikan kredensialnya. Akun baru perlu melewati verifikasi email.
- Gunakan gambar demonstrasi JPG/PNG/WEBP maksimal 10 MB, bukan foto pasien atau data kesehatan pribadi.

## Menjalankan layanan

Buka terminal PowerShell terpisah untuk setiap proses dan biarkan tetap berjalan.

### Terminal 1 — FastAPI dan model CNN

```powershell
cd C:\laragon\www\HealthCare-App\ai-service
$env:AI_SERVICE_TOKEN = "<nilai AI_SERVICE_TOKEN dari .env root>"
.\.venv\Scripts\python.exe -m uvicorn app.main:app --host 127.0.0.1 --port 8001
```

Periksa status melalui terminal lain:

```powershell
Invoke-RestMethod http://127.0.0.1:8001/health | Format-List status,model_loaded,model_version
```

Lanjutkan hanya bila `status` adalah `ok` dan `model_loaded` adalah `True`. Nilai token terminal harus sama dengan konfigurasi Laravel; jangan menaruh token ke file dokumentasi.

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

Buka http://127.0.0.1:8000. Gunakan loopback lokal saja. Untuk memeriksa build produksi aset, jalankan `npm run build`; itu bukan pengganti server Vite saat demo interaktif.

## Alur presentasi

1. Tampilkan halaman utama dan jelaskan tujuan edukatif serta batasan medis.
2. Login sebagai user; tunjukkan dashboard, AI Scan, riwayat, dan CareBot. Admin dapat dipakai untuk bagian monitoring.
3. Kirim gambar demo dan jelaskan bahwa Laravel menyimpan gambar pada storage privat, lalu meminta prediksi FastAPI/MobileNetV2.
4. Terangkan confidence gate: label `tidak_relevan` atau confidence `<= 0,70` ditolak dan tidak diteruskan untuk analisis gambar Groq.
5. Untuk hasil yang lolos, tunjukkan penjelasan dan disclaimer. Bila hasil ditolak atau layanan gagal, jelaskan status/pesan gagal yang tampil.
6. Tunjukkan CareBot: pertanyaan teks diklasifikasikan sebagai `HEALTH` atau `OTHER`; gambar chat juga melewati CNN dan gate.
7. Dari Detail Scan atau Riwayat Pemeriksaan, tunjukkan unduhan PDF scan yang diterima; pada CareBot tunjukkan unduhan PDF transkrip mandiri atau chat terkait scan. Tunjukkan ekspor CSV riwayat pengguna bila diperlukan.
8. Pada sesi admin, tunjukkan dashboard/monitoring/laporan dan ekspor dataset CSV yang hanya memuat scan berlabel, diterima, dan memiliki consent training.

Prediksi bergantung pada gambar dan model; jangan menjanjikan penerimaan atau label tertentu. Hasil AI bukan saran medis profesional.

## Pemeriksaan dan skenario demo

- Coba gambar tidak relevan, confidence di bawah atau tepat `0,70`, serta gambar yang lolos gate. Prediksi konkret bergantung pada model; jangan mengarang hasil.
- Coba file tidak didukung atau lebih dari 10 MB, layanan FastAPI mati, dan layanan Groq gagal. Pastikan UI tidak menyajikan kegagalan sebagai analisis sukses.
- Uji percakapan CareBot di luar topik dan dalam topik kesehatan.
- Dengan dua akun berbeda, uji akses silang terhadap detail scan, gambar privat, chat, penghapusan, dan seluruh jenis PDF; akun user tidak boleh mengakses data user lain.
- Pastikan user biasa ditolak pada halaman admin; akun admin dapat membuka laporan serta ekspor yang sesuai.
- Panduan tes lengkap ada di [Pengujian dan Checklist Demo](Docs/testing.md).

## Jika demo bermasalah

- **`model_loaded=False`:** pastikan `ai-service\models\model_cnn.keras` tersedia, lalu mulai ulang FastAPI.
- **FastAPI membalas 401/503:** periksa konfigurasi token internal pada dua layanan tanpa mencetak nilainya.
- **Scan gagal:** pastikan FastAPI sehat, konfigurasi Groq valid, dan koneksi internet tersedia.
- **Aset tidak tampil:** pastikan proses `npm run dev` masih berjalan.
- **Login/verifikasi gagal:** gunakan akun yang terverifikasi atau periksa email lokal pada log Laravel tanpa membagikan isi yang sensitif.

Hentikan FastAPI, Laravel, dan Vite dengan `Ctrl+C`; matikan MySQL bila sudah tidak digunakan.

## Arsitektur ringkas

```text
Browser → Laravel ──→ database
                  ├─→ FastAPI → MobileNetV2 → label/confidence
                  └─→ Groq (hanya setelah gate; CareBot punya scope check)
```

Detail route, tabel, versi teknologi, dan status hasil pengujian ada di [Snapshot Teknis untuk Laporan Akhir](Docs/project-snapshot-laporan.md).
