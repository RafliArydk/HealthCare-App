<x-app-layout>
    <div class="mb-8 flex flex-col items-start justify-between gap-4 lg:flex-row lg:items-center">
        <div><h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Laporan & Analitik</h2><p class="text-gray-500 mt-1 text-sm">Ringkasan aktivitas berdasarkan data aktual.</p></div>
        <a href="{{ route('admin.export.csv', $exportFilters) }}" class="px-5 py-2.5 bg-[#0ea5e9] text-white text-sm font-bold rounded-xl shadow-md hover:bg-[#0284c7] transition">Ekspor Dataset</a>
    </div>

    <form method="GET" class="mb-8 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-end">
        <label class="flex flex-col gap-1 text-[11px] font-semibold text-gray-500">
            Dari tanggal
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="min-h-11 w-full min-w-0 rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm lg:w-auto">
        </label>
        <label class="flex flex-col gap-1 text-[11px] font-semibold text-gray-500">
            Sampai tanggal
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="min-h-11 w-full min-w-0 rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm lg:w-auto">
        </label>
        <button class="min-h-11 rounded-xl bg-[#0ea5e9] px-5 py-2.5 text-sm font-bold text-white">Terapkan</button>
        <a href="{{ route('admin.reports') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700">Reset</a>
    </form>

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Total aktivitas</p><h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalActivities) }}</h3></div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Scan berhasil</p><h3 class="text-3xl font-bold text-green-600 mt-2">{{ number_format($accepted) }}</h3></div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Scan ditolak</p><h3 class="text-3xl font-bold text-red-600 mt-2">{{ number_format($rejected) }}</h3></div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Rasio berhasil</p><h3 class="text-3xl font-bold text-gray-900 mt-2">{{ $accepted + $rejected ? round($accepted / ($accepted + $rejected) * 100, 1) : 0 }}%</h3></div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-3xl border border-gray-100 bg-white p-4 shadow-sm sm:p-6 xl:col-span-2">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="font-bold text-gray-900 text-lg">{{ $periodTitle }}</h3>
                <nav aria-label="Rentang aktivitas" class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                    @foreach(['7d' => '7 hari', '1m' => '1 bulan', '1y' => '1 tahun', 'all' => 'Semua'] as $periodKey => $periodLabel)
                        <a
                            href="{{ route('admin.reports', ['period' => $periodKey]) }}"
                            @if($period === $periodKey) aria-current="page" @endif
                            class="{{ $period === $periodKey ? 'bg-[#0ea5e9] text-white shadow-md shadow-blue-200 ring-2 ring-blue-100' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} inline-flex shrink-0 items-center justify-center rounded-xl px-3 py-2 text-xs font-bold transition-all duration-200 hover:-translate-y-0.5 active:scale-95 motion-safe:animate-[app-content-enter_320ms_ease-out_both]"
                        >{{ $periodLabel }}</a>
                    @endforeach
                </nav>
            </div>
            <div class="overflow-x-auto">
            <div class="grid h-56 items-end gap-2 sm:gap-3" style="grid-template-columns: repeat({{ count($dailyActivity) }}, minmax(36px, 1fr)); min-width: max(100%, {{ max(320, count($dailyActivity) * 52) }}px)">
                @php($maxActivity = max(1, collect($dailyActivity)->max(fn ($day) => $day['scans'] + $day['chats'])))
                @foreach($dailyActivity as $day)
                    @php($total = $day['scans'] + $day['chats'])
                    <div class="group relative flex flex-col items-center gap-2 h-full justify-end">
                        <div class="pointer-events-none absolute bottom-7 left-1/2 z-10 w-32 -translate-x-1/2 translate-y-2 rounded-lg bg-gray-900 px-3 py-2 text-center text-[11px] leading-5 text-white opacity-0 shadow-lg transition duration-150 group-hover:translate-y-0 group-hover:opacity-100">
                            <strong class="block">{{ $day['date'] }}</strong>
                            <span class="block">Scan: {{ number_format($day['scans']) }}</span>
                            <span class="block">Chat: {{ number_format($day['chats']) }}</span>
                            <span class="block border-t border-white/20 pt-1">Total: {{ number_format($total) }}</span>
                        </div>
                        <div class="w-full bg-blue-100 rounded-t-lg transition-opacity group-hover:opacity-80" style="height: {{ max(6, ($total / $maxActivity) * 100) }}%">
                            <div class="w-full bg-[#0ea5e9] rounded-t-lg" style="height: {{ $total ? ($day['scans'] / $total) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-[10px] text-gray-400">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
            </div>
        </div>
        <div class="rounded-3xl border border-gray-100 bg-white p-4 shadow-sm sm:p-6"><h3 class="font-bold text-gray-900 text-lg mb-6">Distribusi scan</h3><div class="space-y-5"><div><div class="flex justify-between text-sm mb-1"><span>Obat</span><strong>{{ number_format($distribution['obat']) }}</strong></div><div class="h-2 bg-blue-100 rounded-full"><div class="h-2 bg-[#0ea5e9] rounded-full" style="width: {{ ($distribution['obat'] + $distribution['luka']) ? $distribution['obat'] / ($distribution['obat'] + $distribution['luka']) * 100 : 0 }}%"></div></div></div><div><div class="flex justify-between text-sm mb-1"><span>Luka</span><strong>{{ number_format($distribution['luka']) }}</strong></div><div class="h-2 bg-green-100 rounded-full"><div class="h-2 bg-green-500 rounded-full" style="width: {{ ($distribution['obat'] + $distribution['luka']) ? $distribution['luka'] / ($distribution['obat'] + $distribution['luka']) * 100 : 0 }}%"></div></div></div></div></div>
    </div>
</x-app-layout>
