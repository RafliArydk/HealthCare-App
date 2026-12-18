<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pusat Bantuan</h2>
        <p class="text-gray-500 mt-2 text-sm">Informasi singkat untuk menggunakan HealthCare AI dengan bijak.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-6 divide-y divide-gray-100">
        <!-- FAQ 1 -->
        <div class="flex items-start gap-3 p-4 transition hover:bg-gray-50 sm:gap-5 sm:p-6">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="font-bold text-gray-900 text-sm">Bagaimana cara memakai AI Scan?</h3>
                <p class="text-xs text-gray-500 mt-1">Pilih foto yang jelas, lalu tekan Analisis. <span class="text-blue-500">· Panduan</span></p>
            </div>
            <button type="button" data-help-topic="scan" aria-haspopup="dialog" aria-controls="help-dialog" class="inline-flex min-h-11 shrink-0 items-center rounded-lg bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-600 transition hover:bg-blue-100">Baca</button>
        </div>

        <!-- FAQ 2 -->
        <div class="flex items-start gap-3 p-4 transition hover:bg-gray-50 sm:gap-5 sm:p-6">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="font-bold text-gray-900 text-sm">Apakah hasil scan merupakan diagnosis?</h3>
                <p class="text-xs text-gray-500 mt-1">Tidak. Hasil hanya edukasi awal dan tidak menggantikan dokter. <span class="text-orange-500">· Penting</span></p>
            </div>
            <button type="button" data-help-topic="diagnosis" aria-haspopup="dialog" aria-controls="help-dialog" class="inline-flex min-h-11 shrink-0 items-center rounded-lg bg-orange-50 px-4 py-1.5 text-xs font-bold text-orange-600 transition hover:bg-orange-100">Baca</button>
        </div>

        <!-- FAQ 3 -->
        <div class="flex items-start gap-3 p-4 transition hover:bg-gray-50 sm:gap-5 sm:p-6">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="font-bold text-gray-900 text-sm">Apa yang bisa ditanyakan ke CareBot?</h3>
                <p class="text-xs text-gray-500 mt-1">Pertanyaan kesehatan umum, informasi obat, dan perawatan awal luka ringan. <span class="text-blue-500">· Panduan</span></p>
            </div>
            <button type="button" data-help-topic="carebot" aria-haspopup="dialog" aria-controls="help-dialog" class="inline-flex min-h-11 shrink-0 items-center rounded-lg bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-600 transition hover:bg-blue-100">Baca</button>
        </div>

        <!-- FAQ 4 -->
        <div class="flex items-start gap-3 p-4 transition hover:bg-gray-50 sm:gap-5 sm:p-6">
            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="font-bold text-gray-900 text-sm">Bagaimana data saya digunakan?</h3>
                <p class="text-xs text-gray-500 mt-1">Pelajari data yang disimpan, diproses, dan pilihan persetujuannya. <span class="text-green-500">· Privasi</span></p>
            </div>
            <button type="button" data-help-topic="privacy" aria-haspopup="dialog" aria-controls="help-dialog" class="inline-flex min-h-11 shrink-0 items-center rounded-lg bg-green-50 px-4 py-1.5 text-xs font-bold text-green-600 transition hover:bg-green-100">Baca</button>
        </div>
    </div>

    <style>
        .help-dialog {
            transition: display 480ms allow-discrete, overlay 480ms allow-discrete;
        }
        .help-dialog[open] { display: flex; flex-direction: column; }
        .help-dialog::backdrop {
            background-color: rgb(15 23 42 / 0%);
            backdrop-filter: blur(0);
            transition: background-color 420ms ease, backdrop-filter 420ms ease, display 420ms allow-discrete, overlay 420ms allow-discrete;
        }
        .help-dialog[open]::backdrop { background-color: rgb(15 23 42 / 48%); backdrop-filter: blur(8px); }
        .help-dialog-content {
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-color: #bfdbfe transparent;
            scrollbar-width: thin;
            animation: help-content-enter 520ms 50ms cubic-bezier(.16, 1, .3, 1) both;
        }
        .help-dialog-content::-webkit-scrollbar { width: 7px; }
        .help-dialog-content::-webkit-scrollbar-thumb { border-radius: 9999px; background: #bfdbfe; }
        .help-dialog-content::-webkit-scrollbar-track { background: transparent; }
        .help-scan-tab { position: relative; color: #64748b; transition: background-color 220ms ease, color 220ms ease, box-shadow 220ms ease, transform 220ms ease; }
        .help-scan-tab[aria-pressed="true"] {
            background: linear-gradient(180deg, #fff 0%, #f8fbff 100%);
            color: #087cf0;
            box-shadow: 0 5px 16px rgb(37 99 235 / 10%), inset 0 0 0 1px #dbeafe;
        }
        .help-scan-tab[aria-pressed="true"]::after {
            position: absolute;
            right: 12px;
            bottom: -1px;
            left: 12px;
            height: 3px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #38bdf8, #087cf0);
            content: "";
        }
        .help-scan-tab:not([aria-pressed="true"]):hover { background: rgb(255 255 255 / 70%); color: #334155; }
        .help-tips-summary { list-style: none; }
        .help-tips-summary::-webkit-details-marker { display: none; }
        .help-tips-chevron { transition: transform 220ms ease; }
        details[open] .help-tips-chevron { transform: rotate(180deg); }
        .help-primary-button {
            background: linear-gradient(110deg, #22b8f0 0%, #109be8 52%, #0789df 100%);
            box-shadow: 0 12px 24px rgb(14 165 233 / 25%);
            transition: transform 240ms cubic-bezier(.2, .8, .2, 1), box-shadow 240ms ease, filter 240ms ease;
        }
        .help-primary-button:hover { box-shadow: 0 16px 30px rgb(14 165 233 / 32%); filter: saturate(1.08); transform: translateY(-2px); }
        .help-primary-button:active { transform: translateY(0) scale(.98); }
        .help-primary-button svg { transition: transform 220ms ease; }
        .help-primary-button:hover svg { transform: translateX(4px); }
        @keyframes help-content-enter {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @starting-style {
            .help-dialog[open]::backdrop { background-color: rgb(15 23 42 / 0%); backdrop-filter: blur(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .help-dialog, .help-dialog::backdrop, .help-scan-tab, .help-primary-button, .help-primary-button svg, .help-tips-chevron { transition: none; }
            .help-dialog-content { animation: none; }
        }
    </style>

    <dialog id="help-dialog" class="help-dialog fixed inset-0 m-auto max-h-[calc(100dvh-4rem)] w-[calc(100vw-2rem)] max-w-6xl overflow-hidden rounded-[2.5rem] border-0 bg-white p-0 text-gray-900 shadow-2xl" aria-modal="true" aria-labelledby="help-scan-title">
        <div class="relative flex min-h-0 flex-1 flex-col overflow-hidden bg-gradient-to-br from-white via-white to-sky-50">
            <div class="pointer-events-none absolute -right-24 -top-32 h-72 w-72 rounded-full bg-sky-100/70"></div>
            <div class="pointer-events-none absolute -right-32 top-28 h-80 w-80 rounded-full border-[28px] border-sky-100/60"></div>
            <button type="button" data-dialog-close class="absolute right-4 top-4 z-20 inline-flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-700 shadow-[0_8px_24px_rgba(15,23,42,0.12)] ring-1 ring-sky-100 transition duration-300 hover:scale-105 hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#0ea5e9] sm:right-6 sm:top-6 sm:h-14 sm:w-14" aria-label="Tutup panduan">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"></path></svg>
            </button>
            <div class="help-dialog-content relative flex-1 p-4 sm:p-6 md:p-8">
                <section data-help-panel="scan" hidden>
                    <div class="mb-7 flex items-center gap-4 pr-12 sm:gap-6">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl bg-gradient-to-br from-sky-100 to-blue-100 text-[#0789df] shadow-inner sm:h-24 sm:w-24">
                            <svg class="h-9 w-9 sm:h-14 sm:w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m13-5v3a2 2 0 0 1-2 2h-3"></path><rect x="8" y="6" width="8" height="12" rx="4" transform="rotate(45 12 12)"></rect><path d="m10.5 9.5 3 3"></path></svg>
                        </div>
                        <div>
                            <h2 id="help-scan-title" data-help-title class="text-2xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl">Bagaimana cara memakai AI Scan?</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600 sm:text-lg sm:leading-7">Ikuti langkah-langkah berikut untuk menggunakan fitur AI Scan dengan mudah dan aman.</p>
                        </div>
                    </div>

                    <div class="mb-5 inline-flex max-w-full rounded-2xl border border-sky-100 bg-slate-100/80 p-1 shadow-sm" role="group" aria-label="Pilih jenis panduan scan">
                        <button type="button" data-scan-tab="obat" aria-pressed="true" class="help-scan-tab inline-flex min-h-12 min-w-[126px] items-center justify-center gap-2 rounded-xl px-4 text-sm font-bold sm:min-h-14 sm:min-w-[220px] sm:gap-3 sm:px-6 sm:text-lg">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.2c0-.8.9-1.3 1.6-.9l10.1 6.1a1.8 1.8 0 0 1 0 3.1L9.6 19.6c-.7.4-1.6-.1-1.6-.9V5.2Z"></path></svg>
                            Scan Obat
                        </button>
                        <button type="button" data-scan-tab="luka" aria-pressed="false" class="help-scan-tab inline-flex min-h-12 min-w-[126px] items-center justify-center gap-2 rounded-xl px-4 text-sm font-bold sm:min-h-14 sm:min-w-[220px] sm:gap-3 sm:px-6 sm:text-lg">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 7 9 9m-6-12 6 6m-9 3 6 6"></path><rect x="2.8" y="8.1" width="18.4" height="7.8" rx="3.9" transform="rotate(-45 12 12)"></rect><path d="m9.5 9.5 5 5"></path></svg>
                            Scan Luka
                        </button>
                    </div>

                    <div data-scan-panel="obat">
                        <div class="grid gap-4 rounded-[2rem] border border-sky-100 bg-gradient-to-br from-white to-sky-50/80 p-3 shadow-sm sm:p-4 md:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]">
                            <div class="flex min-h-48 items-center justify-center rounded-3xl bg-gradient-to-br from-sky-100 to-blue-50 p-3 sm:min-h-56">
                                <img src="{{ asset('images/help/02-photo-tips.svg') }}" alt="Ilustrasi mengambil foto obat dengan kamera" class="h-48 w-full object-contain sm:h-56">
                            </div>
                            <ol class="flex flex-col justify-center gap-4 p-1 sm:p-3">
                                <li class="flex gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 font-bold text-[#0284c7]">1</span>
                                    <div><h3 class="text-sm font-bold text-slate-900">Pilih sumber gambar</h3><p class="mt-1 text-sm leading-5 text-slate-600">Gunakan foto dari galeri atau ambil langsung dengan kamera.</p></div>
                                </li>
                                <li class="flex gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 font-bold text-[#0284c7]">2</span>
                                    <div><h3 class="text-sm font-bold text-slate-900">Foto kemasan dengan jelas</h3><p class="mt-1 text-sm leading-5 text-slate-600">Pastikan nama obat dan tulisan pada kemasan terbaca, fokus, dan cukup cahaya.</p></div>
                                </li>
                                <li class="flex gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 font-bold text-[#0284c7]">3</span>
                                    <div><h3 class="text-sm font-bold text-slate-900">Tekan Analisis dan tinjau hasil</h3><p class="mt-1 text-sm leading-5 text-slate-600">Hasil dapat memuat nama, kegunaan umum, aturan pakai, dan peringatan. Cocokkan selalu dengan label obat.</p></div>
                                </li>
                            </ol>
                        </div>
                        <details class="mt-4 overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
                            <summary class="help-tips-summary flex min-h-14 cursor-pointer items-center justify-between gap-3 px-4 py-3 transition hover:bg-sky-50/70 sm:px-5">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-[#0284c7]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2m-13-7 1.4 1.4m9.2 9.2L20 17m0-10-1.4 1.4m-9.2 9.2L8 19"></path><circle cx="12" cy="12" r="4"></circle></svg>
                                    </span>
                                    <span><strong class="block text-sm font-bold text-slate-900">Tips foto &amp; keamanan obat</strong><span class="mt-0.5 block text-xs text-slate-500">Format gambar, izin kamera, dan hal yang perlu diperhatikan</span></span>
                                </span>
                                <svg class="help-tips-chevron h-5 w-5 shrink-0 text-[#0284c7]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                            </summary>
                            <div class="grid gap-3 border-t border-sky-100 p-3 sm:grid-cols-2 sm:p-4">
                            <article class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-white p-3 sm:p-4">
                                <img src="{{ asset('images/help/01-format-file.svg') }}" alt="" class="h-14 w-16 shrink-0 object-contain">
                                <div><h3 class="text-sm font-bold text-slate-900">Format foto</h3><p class="mt-1 text-xs leading-5 text-slate-600">JPG, JPEG, PNG, atau WEBP, maksimal 10 MB. Foto yang terlalu buram atau gelap mungkin ditolak.</p></div>
                            </article>
                            <article class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-white p-3 sm:p-4">
                                <img src="{{ asset('images/help/03-camera-permission.svg') }}" alt="" class="h-14 w-16 shrink-0 object-contain">
                                <div><h3 class="text-sm font-bold text-slate-900">Izin kamera</h3><p class="mt-1 text-xs leading-5 text-slate-600">Pilih Izinkan saat browser meminta akses kamera. Jika tidak ingin memberi izin, gunakan foto dari galeri.</p></div>
                            </article>
                            <article class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-white p-3 sm:p-4">
                                <img src="{{ asset('images/help/04-no-packaging.svg') }}" alt="" class="h-14 w-16 shrink-0 object-contain">
                                <div><h3 class="text-sm font-bold text-slate-900">Hanya ada tablet lepas?</h3><p class="mt-1 text-xs leading-5 text-slate-600">Bentuk dan warna tablet bisa mirip. Jangan mengidentifikasi atau meminum obat hanya dari foto tablet; cek kemasan atau tanyakan apoteker.</p></div>
                            </article>
                            <article class="flex items-start gap-3 rounded-2xl border border-orange-100 bg-orange-50/70 p-3 sm:p-4">
                                <img src="{{ asset('images/help/05-dose-safety.svg') }}" alt="" class="h-14 w-16 shrink-0 object-contain">
                                <div><h3 class="text-sm font-bold text-slate-900">Jangan menebak dosis</h3><p class="mt-1 text-xs leading-5 text-slate-600">AI tidak mengetahui kondisi dan obat lain yang sedang digunakan. Ikuti etiket atau arahan dokter/apoteker, bukan perkiraan AI.</p></div>
                            </article>
                            </div>
                        </details>
                    </div>

                    <div data-scan-panel="luka" hidden>
                        <div class="grid gap-4 rounded-[2rem] border border-sky-100 bg-gradient-to-br from-white to-sky-50/80 p-3 shadow-sm sm:p-4 md:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]">
                            <div class="flex min-h-48 items-center justify-center rounded-3xl bg-gradient-to-br from-sky-100 to-blue-50 p-3 sm:min-h-56">
                                <img src="{{ asset('images/help/02-photo-tips.svg') }}" alt="Ilustrasi mengambil foto dengan fokus yang baik" class="h-48 w-full object-contain sm:h-56">
                            </div>
                            <ol class="flex flex-col justify-center gap-4 p-1 sm:p-3">
                                <li class="flex gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 font-bold text-[#0284c7]">1</span>
                                    <div><h3 class="text-sm font-bold text-slate-900">Pilih foto atau kamera</h3><p class="mt-1 text-sm leading-5 text-slate-600">Gunakan JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 10 MB.</p></div>
                                </li>
                                <li class="flex gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 font-bold text-[#0284c7]">2</span>
                                    <div><h3 class="text-sm font-bold text-slate-900">Ambil foto yang terang dan fokus</h3><p class="mt-1 text-sm leading-5 text-slate-600">Arahkan kamera ke area luka, hindari filter, dan jangan sertakan wajah atau identitas bila tidak diperlukan.</p></div>
                                </li>
                                <li class="flex gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 font-bold text-[#0284c7]">3</span>
                                    <div><h3 class="text-sm font-bold text-slate-900">Baca hasil sebagai informasi awal</h3><p class="mt-1 text-sm leading-5 text-slate-600">AI bisa keliru menilai foto. Hasil bukan diagnosis dan tidak menggantikan pemeriksaan tenaga kesehatan.</p></div>
                                </li>
                            </ol>
                        </div>
                        <details class="mt-4 overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
                            <summary class="help-tips-summary flex min-h-14 cursor-pointer items-center justify-between gap-3 px-4 py-3 transition hover:bg-sky-50/70 sm:px-5">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-[#0284c7]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2m-13-7 1.4 1.4m9.2 9.2L20 17m0-10-1.4 1.4m-9.2 9.2L8 19"></path><circle cx="12" cy="12" r="4"></circle></svg>
                                    </span>
                                    <span><strong class="block text-sm font-bold text-slate-900">Tips mengambil foto luka</strong><span class="mt-0.5 block text-xs text-slate-500">Format file dan bantuan akses kamera</span></span>
                                </span>
                                <svg class="help-tips-chevron h-5 w-5 shrink-0 text-[#0284c7]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                            </summary>
                            <div class="grid gap-3 border-t border-sky-100 p-3 sm:grid-cols-2 sm:p-4">
                            <article class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-white p-3 sm:p-4">
                                <img src="{{ asset('images/help/01-format-file.svg') }}" alt="" class="h-14 w-16 shrink-0 object-contain">
                                <div><h3 class="text-sm font-bold text-slate-900">Foto yang didukung</h3><p class="mt-1 text-xs leading-5 text-slate-600">Unggah file JPG, JPEG, PNG, atau WEBP, maksimal 10 MB. Pastikan ukuran foto cukup untuk melihat area luka.</p></div>
                            </article>
                            <article class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-white p-3 sm:p-4">
                                <img src="{{ asset('images/help/03-camera-permission.svg') }}" alt="" class="h-14 w-16 shrink-0 object-contain">
                                <div><h3 class="text-sm font-bold text-slate-900">Kamera tidak terbuka?</h3><p class="mt-1 text-xs leading-5 text-slate-600">Periksa izin kamera di browser atau pilih foto yang sudah tersimpan di perangkat.</p></div>
                            </article>
                            </div>
                        </details>
                    </div>

                    <div class="mt-5 flex items-start gap-4 rounded-3xl border border-orange-200 bg-gradient-to-r from-orange-50 to-[#fff8ef] p-4 text-orange-800 shadow-sm sm:gap-6 sm:p-6">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white text-orange-500 shadow-sm sm:h-16 sm:w-16">
                            <svg class="h-8 w-8 sm:h-10 sm:w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9 1.8 18.2A2 2 0 0 0 3.5 21h17a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"></path><path d="M12 9v4m0 4h.01"></path></svg>
                        </div>
                        <p class="pt-1 text-sm leading-6 sm:text-base"><strong class="mb-1 block text-base font-extrabold text-orange-600 sm:text-lg">Penting untuk diingat!</strong>Hasil analisis AI bersifat referensi awal. Selalu konsultasikan dengan tenaga medis profesional untuk saran lebih lanjut. Untuk keadaan darurat, jangan menunggu hasil scan.</p>
                    </div>
                </section>

                <section data-help-panel="diagnosis" hidden>
                    <header class="mb-6 pr-12">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-600">Informasi penting</p>
                        <h2 id="help-diagnosis-title" data-help-title class="mt-2 text-2xl font-extrabold leading-tight text-slate-900">Apakah hasil scan merupakan diagnosis?</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Bukan. Hasil scan hanya membantu memberi gambaran awal berdasarkan foto, dan bisa saja tidak tepat atau tidak lengkap.</p>
                    </header>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <article class="flex items-start gap-3 rounded-2xl border border-orange-100 bg-white p-4">
                            <img src="{{ asset('images/help/05-dose-safety.svg') }}" alt="" class="h-16 w-16 shrink-0 object-contain">
                            <div><h3 class="font-bold text-slate-900">Jangan ubah dosis sendiri</h3><p class="mt-1 text-sm leading-5 text-slate-600">Jangan memulai, menghentikan, atau mengubah obat dan perawatan hanya berdasarkan jawaban AI. Tanyakan kepada dokter atau apoteker.</p></div>
                        </article>
                        <article class="flex items-start gap-3 rounded-2xl border border-orange-100 bg-white p-4">
                            <img src="{{ asset('images/help/06-emergency-help.svg') }}" alt="" class="h-16 w-16 shrink-0 object-contain">
                            <div><h3 class="font-bold text-slate-900">Kenali kondisi darurat</h3><p class="mt-1 text-sm leading-5 text-slate-600">Jika gejala berat atau cepat memburuk, segera ke IGD atau hubungi layanan darurat setempat. Di Indonesia, kamu dapat mencoba 119.</p></div>
                        </article>
                    </div>
                    <p class="mt-4 rounded-2xl bg-orange-50 p-4 text-sm leading-6 text-orange-900">Gunakan hasil sebagai bahan untuk bertanya kepada tenaga kesehatan, bukan sebagai pengganti pemeriksaan langsung.</p>
                </section>

                <section data-help-panel="carebot" hidden>
                    <header class="mb-6 pr-12">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#0284c7]">Panduan CareBot</p>
                        <h2 id="help-carebot-title" data-help-title class="mt-2 text-2xl font-extrabold leading-tight text-slate-900">Apa yang bisa ditanyakan ke CareBot?</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">CareBot membantu menjelaskan informasi umum dan hasil scan dengan bahasa yang lebih mudah dipahami.</p>
                    </header>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <article class="rounded-2xl border border-sky-100 bg-white p-4"><h3 class="font-bold text-slate-900">Informasi umum</h3><p class="mt-1 text-sm leading-5 text-slate-600">Tanyakan arti istilah pada hasil, kegunaan umum obat yang terbaca, atau cara menggunakan fitur aplikasi.</p></article>
                        <article class="rounded-2xl border border-sky-100 bg-white p-4"><h3 class="font-bold text-slate-900">Perawatan awal luka ringan</h3><p class="mt-1 text-sm leading-5 text-slate-600">Minta penjelasan umum tentang langkah awal dan tanda yang perlu diperiksa oleh tenaga kesehatan.</p></article>
                        <article class="rounded-2xl border border-sky-100 bg-white p-4"><h3 class="font-bold text-slate-900">Tanyakan dengan jelas</h3><p class="mt-1 text-sm leading-5 text-slate-600">Sebutkan hal yang ingin dipahami. Jika mengirim gambar, pastikan tidak memuat identitas atau informasi pribadi.</p></article>
                        <article class="rounded-2xl border border-orange-100 bg-orange-50/70 p-4"><h3 class="font-bold text-slate-900">Batasan CareBot</h3><p class="mt-1 text-sm leading-5 text-slate-600">CareBot bukan dokter, tidak memastikan diagnosis, dan tidak dapat meresepkan atau menentukan dosis pribadi. Verifikasi informasi penting ke tenaga kesehatan.</p></article>
                    </div>
                </section>

                <section data-help-panel="privacy" hidden>
                    <header class="mb-6 pr-12">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-700">Privasi dan data</p>
                        <h2 id="help-privacy-title" data-help-title class="mt-2 text-2xl font-extrabold leading-tight text-slate-900">Bagaimana data saya digunakan?</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">HealthCare menyimpan data yang diperlukan untuk menampilkan riwayat dan menjalankan fitur. Ini bukan aplikasi tanpa backend.</p>
                    </header>
                    <div class="space-y-3">
                        <article class="rounded-2xl border border-green-100 bg-white p-4"><h3 class="font-bold text-slate-900">Data yang tersimpan</h3><p class="mt-1 text-sm leading-6 text-slate-600">Profil akun, foto dan hasil scan, serta pesan chat disimpan pada penyimpanan dan database aplikasi agar riwayat dapat dibuka kembali.</p></article>
                        <article class="rounded-2xl border border-green-100 bg-white p-4"><h3 class="font-bold text-slate-900">Pemrosesan AI</h3><p class="mt-1 text-sm leading-6 text-slate-600">Foto diproses oleh layanan klasifikasi. Jika lolos pemeriksaan awal, foto dan catatan yang kamu isi dapat dikirim ke layanan AI yang terhubung untuk membuat penjelasan lanjutan.</p></article>
                        <article class="rounded-2xl border border-green-100 bg-white p-4"><h3 class="font-bold text-slate-900">Persetujuan penggunaan untuk dataset</h3><p class="mt-1 text-sm leading-6 text-slate-600">Pilihan persetujuan dicatat bersama scan. Scan berhasil yang disetujui dapat dimasukkan ke ekspor dataset admin. Jangan setujui jika tidak nyaman; persetujuan ini bukan jaminan bahwa isi gambar anonim.</p></article>
                        <article class="rounded-2xl border border-orange-100 bg-orange-50/70 p-4"><h3 class="font-bold text-slate-900">Lindungi informasi pribadi</h3><p class="mt-1 text-sm leading-6 text-slate-600">Hindari mengunggah KTP, alamat, wajah, rekam medis, atau data sensitif yang tidak diperlukan. Hapus scan dan chat terkait melalui menu Riwayat bila sudah tidak dibutuhkan.</p></article>
                    </div>
                </section>
            </div>
            <div class="relative z-10 flex shrink-0 justify-end border-t border-sky-100/70 bg-white/80 px-4 py-3 backdrop-blur-md sm:px-6 sm:py-4 md:px-8 md:py-5">
                <button type="button" data-dialog-close class="help-primary-button inline-flex min-h-14 min-w-[180px] items-center justify-center gap-3 rounded-full px-8 text-base font-bold text-white sm:min-h-[72px] sm:min-w-[230px] sm:text-lg">
                    Mengerti
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"></path></svg>
                </button>
            </div>
        </div>
    </dialog>

    <!-- Emergency Warning -->
    <div class="bg-orange-50 border border-orange-200 rounded-2xl p-6 flex items-start gap-4">
        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm text-orange-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <p class="text-sm text-orange-800 font-medium leading-relaxed pt-2">
            Untuk keadaan darurat, segera hubungi layanan darurat setempat atau pergi ke IGD — jangan mengandalkan chatbot.
        </p>
    </div>

    <script>
        (() => {
            const dialog = document.getElementById('help-dialog');

            if (!(dialog instanceof HTMLDialogElement)) {
                throw new Error('Elemen dialog Pusat Bantuan tidak ditemukan.');
            }

            const panels = Array.from(dialog.querySelectorAll('[data-help-panel]'));
            const scanTabs = Array.from(dialog.querySelectorAll('[data-scan-tab]'));
            const scanPanels = Array.from(dialog.querySelectorAll('[data-scan-panel]'));
            const content = dialog.querySelector('.help-dialog-content');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let lastTrigger = null;
            let closing = false;

            if (!(content instanceof HTMLElement)) {
                throw new Error('Konten dialog Pusat Bantuan tidak ditemukan.');
            }

            function closeDialog() {
                if (!dialog.open || closing) {
                    return;
                }

                closing = true;
                const animation = dialog.animate([
                    { opacity: 1, transform: 'translateY(0) scale(1)' },
                    { opacity: 0, transform: 'translateY(12px) scale(.985)' },
                ], {
                    duration: reduceMotion ? 1 : 240,
                    easing: 'cubic-bezier(.4, 0, .2, 1)',
                    fill: 'forwards',
                });

                animation.onfinish = () => {
                    closing = false;
                    dialog.close();
                };
            }

            function selectScanTab(tabName) {
                scanTabs.forEach((tab) => {
                    const isSelected = tab.dataset.scanTab === tabName;
                    tab.setAttribute('aria-pressed', String(isSelected));
                });

                scanPanels.forEach((panel) => {
                    panel.hidden = panel.dataset.scanPanel !== tabName;
                });

                content.scrollTop = 0;
            }

            document.querySelectorAll('[data-help-topic]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    const topic = trigger.dataset.helpTopic;
                    const activePanel = panels.find((panel) => panel.dataset.helpPanel === topic);

                    if (!activePanel) {
                        throw new Error(`Panduan "${topic}" tidak ditemukan.`);
                    }

                    panels.forEach((panel) => {
                        panel.hidden = panel !== activePanel;
                    });

                    const title = activePanel.querySelector('[data-help-title]');
                    if (!(title instanceof HTMLElement) || !title.id) {
                        throw new Error(`Judul panduan "${topic}" tidak valid.`);
                    }

                    dialog.setAttribute('aria-labelledby', title.id);
                    content.scrollTop = 0;
                    if (topic === 'scan') {
                        selectScanTab('obat');
                    }

                    dialog.getAnimations().forEach((animation) => animation.cancel());
                    lastTrigger = trigger;
                    dialog.showModal();
                    dialog.animate([
                        { opacity: 0, transform: 'translateY(18px) scale(.97)' },
                        { opacity: 1, transform: 'translateY(0) scale(1)' },
                    ], {
                        duration: reduceMotion ? 1 : 480,
                        easing: 'cubic-bezier(.16, 1, .3, 1)',
                        fill: 'both',
                    });
                    dialog.querySelector('[data-dialog-close]').focus({ preventScroll: true });
                });
            });

            scanTabs.forEach((tab) => {
                tab.addEventListener('click', () => selectScanTab(tab.dataset.scanTab));
            });

            dialog.querySelectorAll('[data-dialog-close]').forEach((button) => {
                button.addEventListener('click', closeDialog);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && dialog.open) {
                    event.preventDefault();
                    closeDialog();
                }
            }, true);

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog && !closing) {
                    closeDialog();
                }
            });

            dialog.addEventListener('close', () => {
                lastTrigger?.focus();
            });
        })();
    </script>
</x-app-layout>