# Dokumentasi Proyek HealthCare

## 1. Ringkasan

HealthCare adalah prototipe aplikasi web untuk memberi informasi edukatif awal dari gambar luka dan kemasan obat, serta menjawab pertanyaan terkait kesehatan. Sistem menggabungkan klasifikasi gambar dengan CNN dan pemrosesan bahasa/gambar melalui Groq. Aplikasi dibuat untuk demonstrasi lokal dan bukan alat diagnosis, resep, atau pengganti tenaga kesehatan.

Dokumen ini menjelaskan implementasi yang tersedia di repository. Rancangan proposal dan hasil eksperimen yang belum diverifikasi dibedakan dari fakta implementasi agar dapat digunakan sebagai dasar laporan akhir tanpa menyajikan target sebagai hasil.

## 2. Tujuan dan ruang lingkup

Tujuan sistem adalah:

- mengklasifikasikan gambar ke kategori luka, obat, atau tidak relevan;
- menahan gambar yang tidak relevan atau prediksinya kurang yakin sebelum meminta analisis lanjutan;
- menyajikan informasi edukatif dengan bahasa alami;
- menyediakan riwayat pemeriksaan dan percakapan;
- menyediakan halaman admin untuk monitoring dan laporan.

Sistem tidak menentukan diagnosis klinis, tidak meresepkan obat, dan tidak menjamin kebenaran hasil AI. Pengguna harus menghubungi tenaga kesehatan untuk keputusan medis, terutama bila kondisi berat atau darurat.

## 3. Teknologi dan komponen

| Komponen | Teknologi | Tanggung jawab |
|---|---|---|
| Aplikasi web | PHP, Laravel 13, Blade | Autentikasi, validasi, halaman, otorisasi, penyimpanan dan orkestrasi proses AI |
| Database | MySQL (konfigurasi lokal) | Akun, scan, percakapan, dan log audit |
| Layanan klasifikasi | Python, FastAPI | Endpoint internal untuk health check dan prediksi gambar |
| Model visi | TensorFlow/Keras, MobileNetV2 | Prediksi tiga kelas gambar |
| Layanan bahasa dan visi | Groq API | Analisis multimodal gambar yang lolos gate dan percakapan CareBot |
| Antarmuka | Blade, Tailwind CSS, Alpine.js, Vite | Tampilan, styling, interaksi, dan kompilasi aset frontend |

### Diagram arsitektur

```text
Browser
  │
  ▼
Laravel ─────────────── MySQL
  ├── FastAPI ───────── CNN MobileNetV2
  └── Groq API ──────── analisis gambar / chat
```

Laravel menjadi pengatur alur utama. Browser tidak memanggil FastAPI secara langsung. Laravel mengirim gambar ke layanan internal untuk klasifikasi, memeriksa hasil klasifikasi, lalu hanya meneruskan gambar yang memenuhi aturan ke Groq.

## 4. Fitur aplikasi

### Pengguna

- Registrasi, login, verifikasi email, logout, dan pengelolaan profil.
- Dashboard berisi ringkasan aktivitas serta scan terbaru.
- Scan gambar luka atau kemasan obat, melihat label, skor confidence, dan penjelasan.
- Chat kesehatan yang dapat berdiri sendiri atau terkait dengan hasil scan.
- Riwayat scan dengan pencarian/filter, ekspor CSV massal, unduhan PDF per scan yang selesai, dan penghapusan data milik sendiri.
- Unduhan PDF hasil scan berisi metadata model, gambar dari storage privat, analisis, chat terkait, dan disclaimer medis.
- Unduhan PDF transkrip CareBot tersedia untuk percakapan mandiri maupun percakapan terkait scan.
- Halaman bantuan dan pengaturan.

### Admin

- Dashboard dengan ringkasan akun, scan, penolakan, chat, dan aktivitas terbaru.
- Monitoring scan serta pencarian dan filter berdasarkan status/tanggal.
- Daftar pengguna dan laporan aktivitas dengan rentang 7 hari, 1 bulan, 1 tahun, semua waktu, atau tanggal pilihan.
- Ekspor metadata scan yang memiliki persetujuan penggunaan untuk training.

Rute pengguna memerlukan autentikasi dan verifikasi email. Rute admin menambahkan middleware role admin; setelah login admin diarahkan ke dashboard admin.

## 5. Alur AI Scan

1. Pengguna mengirim gambar JPG/JPEG, PNG, atau WEBP dengan ukuran maksimum 10 MB, beserta persetujuan yang diminta form. Catatan tambahan bersifat opsional.
2. Laravel memvalidasi data dan menyimpan gambar di storage lokal privat.
3. Laravel mengirim file ke FastAPI melalui endpoint `POST /api/v1/predict`. Permintaan internal memakai `AI_SERVICE_TOKEN`.
4. FastAPI memeriksa tipe dan ukuran file. Model yang tersedia dimuat ketika layanan dimulai.
5. Gambar dikonversi ke RGB, diubah ukurannya menjadi 224 × 224 piksel, lalu dinormalisasi dengan membagi nilai piksel dengan 255.
6. MobileNetV2 menghasilkan skor untuk tiga kelas: `luka`, `obat`, dan `tidak_relevan`. FastAPI mengembalikan label, `confidence_score`, dan versi model.
7. Laravel menerapkan confidence gate:
   - label `tidak_relevan` ditolak;
   - confidence **0,70 atau lebih rendah** ditolak;
   - Groq tidak dipanggil jika salah satu kondisi penolakan terpenuhi.
8. Jika lolos, Laravel mengirim gambar sebagai konten multimodal ke Groq beserta kategori, confidence, dan catatan pengguna. Prompt meminta informasi edukatif sesuai kategori serta melarang diagnosis pasti.
9. Laravel menyimpan hasil, label, confidence, versi model, status, dan disclaimer. Status scan mencakup `pending`, `accepted`, `rejected`, atau `failed`.

Penolakan menyimpan alasan dan confidence agar pengguna dapat memahami apakah gambar tidak relevan atau prediksinya belum melewati ambang. Confidence adalah skor model untuk kelas yang diprediksi, bukan probabilitas bahwa saran medis benar.

## 6. Model klasifikasi dan training

### Inferensi

Model disimpan sebagai `ai-service/models/model_cnn.keras`. Kode prediksi menggunakan urutan kelas `luka`, `obat`, `tidak_relevan`. Model membaca gambar yang sudah dipraproses dan memilih kelas dengan skor terbesar (`argmax`); skor kelas tersebut menjadi confidence.

### Arsitektur training yang tersedia

Notebook proof-of-concept dan skrip `train_retrain.py` menggunakan transfer learning MobileNetV2 dengan bobot ImageNet dan input 224 × 224 × 3. Backbone MobileNetV2 dibekukan pada training yang didefinisikan oleh skrip, lalu ditambahkan augmentation horizontal flip, rotasi, zoom, Global Average Pooling, dropout, dan layer Dense tiga kelas dengan softmax.

Skrip retraining mengompilasi model dengan Adam, categorical cross-entropy, dan metrik accuracy. Secara default skrip menggunakan 8 epoch, batch size 16, validation split 20%, dan seed 42. Dataset tambahan dari scan pengguna bersumber dari ekspor admin dan hanya boleh digunakan sesuai persetujuan yang dicatat. Dataset dasar lokal tidak disertakan pada retraining kecuali opsi `--include-base-dataset` digunakan.

Keberadaan notebook atau skrip training tidak membuktikan bahwa model yang sedang dipakai dibangun dari dataset tertentu, atau bahwa hasil training memenuhi metrik tertentu. Untuk laporan eksperimen, catat versi model, sumber dataset, pembagian train/validation/test, metrik, dan prosedur evaluasinya.

## 7. Alur CareBot

1. Pengguna mengirim teks, atau teks bersama gambar.
2. Jika gambar disertakan, gambar lebih dahulu melalui FastAPI dan confidence gate. Gambar yang ditolak tidak diteruskan ke analisis Groq.
3. Untuk pesan teks, Laravel meminta Groq mengklasifikasikan cakupan pertanyaan sebagai `HEALTH` atau `OTHER`. Pemeriksaan menggunakan pesan terbaru dan konteks percakapan terbatas.
4. Pertanyaan di luar cakupan seperti matematika, trivia, coding, terjemahan, atau navigasi ditolak dengan arahan kembali ke topik kesehatan. Kesehatan, pertolongan pertama, obat, nutrisi, tidur, kesehatan mental, gaya hidup sehat, dan keselamatan aktivitas fisik termasuk cakupan.
5. Jika masih dalam cakupan (atau pengguna mengirim gambar tanpa pertanyaan teks), Laravel meminta jawaban CareBot menggunakan model Groq yang dikonfigurasi.
6. Pesan dan balasan disimpan sebagai chat dan, jika terkait scan, dihubungkan dengan scan tersebut. Jawaban menyertakan disclaimer bahwa informasi bukan diagnosis.

Pemeriksaan cakupan dan pembuatan jawaban merupakan dua permintaan terpisah ketika ada pertanyaan teks. Karena memakai model bahasa, keluaran dapat berubah dan guardrail tidak menjamin semua keluaran selalu tepat.

## 8. Data dan penyimpanan

Entitas utama aplikasi:

- **User**: akun, kredensial, role, dan status verifikasi email.
- **Scan**: pemilik, path gambar privat, catatan pengguna, kategori, label CNN, confidence, versi model, status, kode kesalahan, hasil analisis, dan persetujuan training.
- **Chat**: pemilik, ID percakapan mandiri opsional, pengirim (`user` atau `ai`), isi pesan, dan relasi scan opsional.
- **AuditLog**: jenis peristiwa dan metadata untuk jejak aktivitas.

Relasi utamanya adalah satu pengguna memiliki banyak scan dan chat, satu scan memiliki banyak pesan chat dan log audit, sedangkan chat mandiri memiliki `user_id` serta ID percakapan dan tidak memiliki `scan_id`. Transkrip mandiri mengunduh pesan pada percakapan browser yang sedang aktif. Chat historis tanpa pemilik yang jelas tidak ditautkan ke akun secara otomatis. Akses gambar dan PDF scan diperiksa berdasarkan pemilik; PDF hasil scan hanya tersedia untuk status `accepted`. Penghapusan scan milik pengguna menghapus gambar dan data terkait; penghapusan chat pada scan tidak menghapus hasil scan.

Data aplikasi dan gambar pada konfigurasi demo disimpan lokal. Ekspor dataset admin menyediakan metadata dan nama file untuk scan yang memenuhi syarat persetujuan; skrip retraining memerlukan file gambar lokal yang sesuai. Jangan menggunakan foto pasien atau informasi kesehatan pribadi tanpa dasar persetujuan dan tata kelola yang sesuai.

## 9. Validasi dan perlindungan

- Autentikasi serta verifikasi email melindungi halaman inti.
- Middleware role membatasi halaman admin.
- FastAPI memerlukan token internal untuk endpoint prediksi.
- Unduhan PDF memerlukan autentikasi dan verifikasi email, memeriksa pemilik data, menonaktifkan aset remote pada renderer, dan mencatat event tanpa menyimpan isi chat atau hasil analisis di log.
- Laravel memvalidasi tipe/ukuran file, dan FastAPI memeriksa tipe/ukuran serta bentuk respons model.
- Permintaan scan dan chat memiliki pembatasan laju pada rute terkait.
- File gambar disimpan pada disk privat dan route gambar memeriksa kepemilikan atau role admin.
- Prompt AI memberi batasan topik dan melarang diagnosis pasti; hasil scan dan jawaban chat dilengkapi disclaimer.
- Kegagalan layanan dicatat dan disajikan sebagai kegagalan, tidak dianggap sebagai hasil analisis berhasil.

Langkah-langkah ini mengurangi risiko operasional, tetapi tidak menjadikan sistem layak untuk penggunaan klinis atau deployment publik.

## 10. Konfigurasi layanan yang relevan

Nama konfigurasi dibaca dari `.env` lokal dan tidak boleh menaruh nilai secret di repository atau laporan:

- `APP_KEY` dan `DB_*` untuk aplikasi dan database Laravel;
- `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`, dan timeout layanan untuk komunikasi FastAPI;
- `GROQ_API_KEY`, `GROQ_VISION_MODEL`, `GROQ_TIMEOUT`, `GROQ_MAX_TOKENS`, dan `GROQ_TEMPERATURE` untuk Groq.

Model Groq ditentukan lewat konfigurasi lokal. Nama model yang sedang dipakai harus diverifikasi dari nilai konfigurasi saat laporan disusun, bukan disimpulkan dari proposal atau riwayat percakapan.

## 11. Batasan dan evaluasi

- Klasifikasi tiga kelas hanya menilai kesesuaian gambar pada kategori yang dilatih; bukan identifikasi medis lengkap.
- Ambang confidence 0,70 adalah aturan gate aplikasi, bukan bukti bahwa model memiliki kalibrasi probabilitas yang baik.
- Groq memerlukan koneksi internet, kredensial yang valid, dan ketersediaan layanan pihak ketiga.
- Hasil model visi maupun LLM dapat salah, bias, atau tidak konsisten; input yang samar dapat menghasilkan penolakan atau informasi yang keliru.
- Aplikasi saat ini ditujukan untuk demo lokal. Pengamanan lokal tidak cukup untuk menyimpulkan kesiapan deployment atau kepatuhan terhadap regulasi kesehatan.

Proposal mengusulkan sistem Hybrid AI dengan CNN MobileNetV2 dan LLM Groq serta confidence gate 0,70. Proposal juga mencantumkan target akurasi minimal 85%, latency P95 di bawah 5 detik, dan penolakan lebih dari 90% untuk gambar blur/tidak relevan; angka akurasi 99,56% yang disebut sebagai hasil eksperimen belum diverifikasi terhadap model dan dataset yang sekarang tersedia. Karena itu:

- angka-angka proposal adalah target atau klaim proposal, bukan hasil yang sudah dibuktikan oleh dokumentasi kode ini;
- nama/model LLM yang ditulis dalam proposal tidak dijadikan asumsi implementasi; aplikasi membaca model dari `GROQ_VISION_MODEL`;
- untuk laporan akhir, uji ulang dengan test set terpisah dan catat jumlah serta sumber data, keseimbangan kelas, cara pemisahan data, confusion matrix, precision/recall/F1 per kelas, akurasi, kondisi perangkat, dan latency.

## 12. Alur ringkas untuk laporan

```text
Unggah gambar
  → validasi dan penyimpanan privat oleh Laravel
  → preprocessing dan prediksi tiga kelas di FastAPI/MobileNetV2
  → cek label dan confidence oleh Laravel
       ├─ tidak relevan / confidence ≤ 0,70 → tolak dan catat
       └─ lolos → kirim gambar/konteks ke Groq
                    → simpan penjelasan + disclaimer
                    → tampilkan hasil, chat, dan riwayat
```

Untuk pemeriksaan sebelum demo, pengoperasian layanan, dan alur presentasi, lihat [Panduan Demo Lokal](../DEMO.md). Perintah pengujian dan checklist tersedia di [Pengujian dan Checklist Demo](testing.md).
