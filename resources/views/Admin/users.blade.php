<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Pengguna</h2>
        <p class="text-gray-500 mt-1 text-sm">Kelola akun pengguna yang terdaftar.</p>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Total akun</p><h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalUsers) }}</h3></div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Aktif 30 hari</p><h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($activeUsers) }}</h3></div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100"><p class="text-sm text-gray-500">Pendaftaran 7 hari</p><h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($newUsers) }}</h3></div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <form method="GET" data-ajax-filter class="grid grid-cols-1 gap-3 border-b border-gray-100 p-4 sm:grid-cols-2 sm:p-6 lg:flex lg:flex-wrap">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau email..." class="col-span-full w-full min-w-0 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:border-[#0ea5e9] focus:ring-[#0ea5e9] lg:w-80">
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="min-h-11 w-full min-w-0 rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-500 lg:w-auto">
            <button type="submit" class="min-h-11 rounded-xl bg-[#0ea5e9] px-5 py-2.5 text-sm font-bold text-white">Terapkan</button>
            <a href="{{ route('admin.users') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700">Reset</a>
        </form>

        <div class="hidden overflow-x-auto xl:block">
            <table class="w-full min-w-[760px] text-left">
                <thead><tr class="bg-gray-50/50 border-b border-gray-100 text-xs text-gray-400 uppercase tracking-wider font-bold"><th class="p-5">Pengguna</th><th class="p-5">Email</th><th class="p-5">Bergabung</th><th class="p-5">Aktivitas terakhir</th></tr></thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-5 flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($user->name, 0, 2)) }}</div><div><p class="font-bold text-gray-800">{{ $user->name }}</p><p class="text-[11px] text-gray-500">Pengguna</p></div></td>
                            <td class="p-5 text-gray-600">{{ $user->email }}</td>
                            <td class="p-5 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="p-5 text-gray-500">{{ $user->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-10 text-center text-gray-500">Tidak ada pengguna yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="divide-y divide-gray-100 xl:hidden">
            @forelse($users as $user)
                <article class="p-4 sm:p-5">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-600">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                        <div class="min-w-0">
                            <p class="break-words font-bold text-gray-800">{{ $user->name }}</p>
                            <p class="break-all text-sm text-gray-600">{{ $user->email }}</p>
                        </div>
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-xs text-gray-400">Bergabung</dt><dd class="mt-1 text-gray-600">{{ $user->created_at->format('d M Y') }}</dd></div>
                        <div><dt class="text-xs text-gray-400">Aktivitas terakhir</dt><dd class="mt-1 text-gray-600">{{ $user->updated_at->diffForHumans() }}</dd></div>
                    </dl>
                </article>
            @empty
                <p class="p-8 text-center text-sm text-gray-500">Tidak ada pengguna yang cocok.</p>
            @endforelse
        </div>
        <div class="overflow-x-auto p-4 sm:p-5">{{ $users->links() }}</div>
    </div>
</x-app-layout>
