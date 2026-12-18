<x-app-layout>
    <div class="mb-6 flex flex-col items-stretch justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Riwayat Pemeriksaan</h2>
            <p class="text-gray-500 mt-2 text-sm">Semua riwayat scan dan konsultasi kesehatanmu tersimpan di sini.</p>
        </div>
        <a href="{{ route('history.export', request()->query()) }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition hover:bg-gray-50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Ekspor CSV
        </a>
    </div>

    @if(session('status'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->has('scan'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first('scan') }}</div>
    @endif

    <form method="GET" action="{{ route('history.index') }}" data-ajax-filter class="mb-6 grid grid-cols-1 gap-3 min-[480px]:grid-cols-2 lg:flex lg:flex-wrap lg:items-end">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari aktivitas..." class="col-span-full w-full min-w-0 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:border-[#0ea5e9] focus:ring-[#0ea5e9] lg:w-64">
        <div class="flex flex-col gap-1">
            <label for="history-from" class="text-xs font-medium text-gray-500">Dari tanggal</label>
            <input id="history-from" type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="min-h-11 w-full min-w-0 rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-500 focus:border-[#0ea5e9] focus:ring-[#0ea5e9] lg:w-auto">
        </div>
        <div class="flex flex-col gap-1">
            <label for="history-to" class="text-xs font-medium text-gray-500">Sampai tanggal</label>
            <input id="history-to" type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="min-h-11 w-full min-w-0 rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-500 focus:border-[#0ea5e9] focus:ring-[#0ea5e9] lg:w-auto">
        </div>
        <select name="type" class="min-h-11 w-full min-w-0 rounded-xl border border-gray-200 bg-white py-2.5 pl-3 pr-10 text-sm text-gray-500 focus:border-[#0ea5e9] focus:ring-[#0ea5e9] lg:w-36">
            <option value="">Semua kategori</option>
            <option value="obat" @selected(($filters['type'] ?? '') === 'obat')>Obat</option>
            <option value="luka" @selected(($filters['type'] ?? '') === 'luka')>Luka</option>
        </select>
        <button type="submit" class="min-h-11 rounded-xl bg-[#0ea5e9] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0284c7]">Terapkan</button>
        <a href="{{ route('history.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition hover:bg-gray-50">Reset filter</a>
    </form>

    <!-- Table Card -->
    <div class="mb-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="hidden overflow-x-auto xl:block">
        <table class="w-full min-w-[820px] border-collapse text-left">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs text-gray-400 uppercase tracking-wider font-bold">
                    <th class="p-5 w-1/4">Aktivitas</th>
                    <th class="p-5 w-1/3">Detail Analisis</th>
                    <th class="p-5">Tanggal</th>
                    <th class="p-5">Status</th>
                    <th class="p-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($scans as $scan)
                    <tr class="hover:bg-gray-50 transition">
                        <!-- Aktivitas -->
                        <td class="p-5 flex items-center gap-3 font-bold text-gray-800">
                            @php($scanType = $scan->type ?? $scan->cnn_label)
                            <div class="w-8 h-8 rounded-lg {{ $scanType == 'luka' ? 'bg-red-50 text-red-500' : 'bg-blue-50 text-blue-500' }} flex items-center justify-center">
                                @if($scanType == 'luka')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                @endif
                            </div>
                            Scan {{ Str::headline($scanType ?? 'ditolak') }}
                        </td>

                        <!-- Detail -->
                        <td class="p-5 text-gray-600">
                            {{ Str::limit(strip_tags(Str::markdown($scan->initial_analysis ?? '', ['html_input' => 'strip'])), 50) }}
                        </td>

                        <!-- Tanggal -->
                        <td class="p-5 text-gray-500">
                            {{ $scan->created_at->format('d M Y, H:i') }}
                        </td>

                        <!-- Status -->
                        <td class="p-5">
                            <span class="{{ $scan->status === 'accepted' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} px-3 py-1 rounded-full text-xs font-bold">{{ match($scan->status) { 'accepted' => 'Selesai', 'rejected' => 'Ditolak', 'failed' => 'Gagal', default => 'Diproses' } }}</span>
                        </td>

                        <!-- Aksi -->
                        <td class="p-5">
                            <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('chat.index', $scan->id) }}" class="inline-block p-2 border border-gray-200 rounded-lg text-gray-400 hover:text-[#0ea5e9] hover:border-[#0ea5e9] transition" title="Lihat Detail & Chat">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            @if($scan->status === 'accepted')
                                <a href="{{ route('scans.download', $scan) }}" class="inline-flex p-2 border border-blue-100 rounded-lg text-blue-600 hover:bg-blue-50 hover:border-blue-300 transition" title="Unduh hasil PDF" aria-label="Unduh hasil scan PDF">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l-4-4m4 4l4-4M5 19h14"></path></svg>
                                </a>
                            @endif
                            <form method="POST" action="{{ route('history.destroy', $scan) }}" onsubmit="return confirm('Hapus riwayat scan ini beserta chat terkait secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex p-2 border border-red-100 rounded-lg text-red-500 hover:bg-red-50 hover:border-red-300 transition" title="Hapus riwayat scan dan chat terkait" aria-label="Hapus riwayat scan dan chat terkait">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0-.8 13H8.8L8 7m3 3v6m2-6v6"></path></svg>
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <!-- Tampilan jika belum ada data -->
                    <tr>
                        <td colspan="5" class="p-10 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <p class="text-sm font-medium">Belum ada riwayat pemeriksaan.</p>
                                <a href="{{ route('scan.index') }}" class="mt-4 px-6 py-2 bg-[#0ea5e9] text-white rounded-xl text-sm font-bold shadow-sm hover:bg-[#0284c7] transition">Mulai Scan Sekarang</a>
                            </div>

                            @if($scans->hasPages())
                                <div class="mb-6">{{ $scans->links() }}</div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="divide-y divide-gray-100 xl:hidden">
            @forelse($scans as $scan)
                @php($scanType = $scan->type ?? $scan->cnn_label)
                <article class="p-4 sm:p-5">
                    <div class="flex min-w-0 items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $scanType == 'luka' ? 'bg-red-50 text-red-500' : 'bg-blue-50 text-blue-500' }}">
                                @if($scanType == 'luka')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate font-bold text-gray-800">Scan {{ Str::headline($scanType ?? 'ditolak') }}</h3>
                                <p class="mt-1 text-xs text-gray-500">{{ $scan->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold {{ $scan->status === 'accepted' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">{{ match($scan->status) { 'accepted' => 'Selesai', 'rejected' => 'Ditolak', 'failed' => 'Gagal', default => 'Diproses' } }}</span>
                    </div>
                    <p class="mt-3 break-words text-sm leading-6 text-gray-600">{{ Str::limit(strip_tags(Str::markdown($scan->initial_analysis ?? '', ['html_input' => 'strip'])), 140) }}</p>
                    <div class="mt-4 grid grid-cols-[1fr_auto_auto] gap-2">
                        <a href="{{ route('chat.index', $scan->id) }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-gray-200 px-3 text-sm font-semibold text-[#0284c7] hover:bg-blue-50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Lihat detail
                        </a>
                        @if($scan->status === 'accepted')
                            <a href="{{ route('scans.download', $scan) }}" class="inline-flex min-h-11 w-11 items-center justify-center rounded-xl border border-blue-100 text-blue-600 hover:bg-blue-50" title="Unduh hasil PDF" aria-label="Unduh hasil scan PDF">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l-4-4m4 4l4-4M5 19h14"></path></svg>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('history.destroy', $scan) }}" onsubmit="return confirm('Hapus riwayat scan ini beserta chat terkait secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-11 w-11 items-center justify-center rounded-xl border border-red-100 text-red-500 hover:bg-red-50" title="Hapus riwayat scan dan chat terkait" aria-label="Hapus riwayat scan dan chat terkait">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0-.8 13H8.8L8 7m3 3v6m2-6v6"></path></svg>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center px-5 py-10 text-center">
                    <svg class="mb-3 h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <p class="text-sm font-medium text-gray-600">Belum ada riwayat pemeriksaan.</p>
                    <a href="{{ route('scan.index') }}" class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-[#0ea5e9] px-6 text-sm font-bold text-white shadow-sm hover:bg-[#0284c7]">Mulai Scan Sekarang</a>
                </div>
            @endforelse
        </div>
        @if($scans->hasPages())
            <div class="overflow-x-auto border-t border-gray-100 p-4 sm:p-5">{{ $scans->links() }}</div>
        @endif
    </div>

    <div class="flex items-start gap-3 rounded-2xl border border-blue-100 bg-[#f0f9ff] p-4 text-sm text-gray-600 sm:p-6">
        <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Data di atas adalah data asli dari hasil scan yang telah kamu lakukan. Klik ikon mata untuk melihat kembali hasil analisis lengkap dan melanjutkan obrolan dengan AI.
    </div>
</x-app-layout>