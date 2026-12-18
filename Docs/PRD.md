# Kebutuhan Produk — HealthCare

## Tujuan

HealthCare adalah prototipe web untuk membantu pengguna memahami informasi awal dari foto luka ringan atau kemasan obat. Sistem memadukan klasifikasi gambar dengan penjelasan bahasa alami dan ditujukan untuk demonstrasi lokal.

## Pengguna dan batasan

Pengguna dapat masuk, mengunggah gambar, melihat hasil analisis, bertanya lanjutan, dan meninjau riwayat. Admin memiliki halaman monitoring dan pengelolaan data sesuai role.

HealthCare bukan alat diagnosis, tidak meresepkan obat, dan bukan pengganti konsultasi tenaga kesehatan. Informasi AI dapat keliru. Kondisi serius atau darurat harus ditangani tenaga medis.

## Ruang lingkup demo

- Registrasi/login dan area pengguna yang memerlukan autentikasi serta verifikasi email.
- Upload gambar JPG, JPEG, PNG, atau WEBP hingga 10 MB.
- Klasifikasi otomatis menjadi `luka`, `obat`, atau `tidak_relevan`; kategori tidak dipilih manual.
- Penolakan jika label tidak relevan atau confidence `<= 0.70`.
- Penjelasan Groq hanya untuk hasil yang lolos gate.
- Disclaimer, chat lanjutan, riwayat, dan halaman admin.

## Alur utama

1. Pengguna mengunggah gambar dan memberikan persetujuan yang diminta form.
2. Laravel memvalidasi gambar dan mengirimkannya ke FastAPI.
3. CNN mengembalikan label, confidence, dan versi model.
4. Laravel menolak label tidak relevan atau confidence `<= 0.70`; Groq tidak dipanggil pada kondisi ini.
5. Untuk hasil yang diterima, Laravel meminta penjelasan ke Groq, menambahkan disclaimer, lalu menyimpan hasilnya.

## Kriteria demo

- Layanan web, AI, database, dan model dapat dijalankan secara lokal.
- Pengguna dapat melihat hasil diterima atau penolakan yang sesuai hasil klasifikasi.
- Chat dan riwayat dapat ditunjukkan setelah scan.
- Secret tidak ditampilkan dalam dokumentasi atau saat presentasi.
- Gunakan gambar demonstrasi; hindari data kesehatan pribadi.

## Di luar ruang lingkup

Deployment publik, pelatihan model otomatis dari setiap unggahan, diagnosis klinis, resep, dan aplikasi mobile native tidak termasuk dalam demo ini.
