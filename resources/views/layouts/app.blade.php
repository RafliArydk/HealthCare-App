<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>HealthCare AI</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f8fafc]">
        <div class="app-shell flex h-dvh min-w-0 overflow-hidden">

            <!-- ===== SIDEBAR KIRI ===== -->
            <aside class="app-sidebar hidden w-72 shrink-0 flex-col border-r border-gray-100 bg-white md:flex md:z-20">

                <!-- Logo Area (Bisa Diklik ke Landing Page) -->
                <a href="{{ url('/') }}" class="h-20 flex items-center px-8 border-b border-gray-50 hover:bg-gray-50 transition cursor-pointer">
                    <div class="bg-[#0ea5e9] text-white p-1.5 rounded-xl mr-3 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900 tracking-tight">HealthCareAI</span>
                </a>

                @if(Auth::user()->role === 'admin')
                    <!-- ================= SIDEBAR ADMIN ================= -->
                    <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
                        <div>
                            <p class="px-4 text-[10px] font-bold text-gray-400 mb-3 uppercase tracking-widest">Menu Utama</p>
                            <div class="space-y-1">
                                <!-- Dashboard Admin -->
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                    Dashboard
                                </a>

                                <!-- Monitoring Scan -->
                                <a href="{{ route('admin.monitoring') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.monitoring') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    Monitoring Scan
                                </a>

                                <!-- Data Pengguna -->
                                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.users') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    Data Pengguna
                                </a>

                                <!-- Laporan & Analitik -->
                                <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.reports') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Laporan & Analitik
                                </a>
                            </div>
                        </div>

                        <div>
                            <p class="px-4 text-[10px] font-bold text-gray-400 mb-3 uppercase tracking-widest">Preferensi</p>
                            <div class="space-y-1">
                                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('settings.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Pengaturan
                                </a>
                                <a href="{{ route('help.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('help.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Pusat Bantuan
                                </a>
                            </div>
                        </div>
                    </nav>

                    <!-- Footer Admin -->
                    <div class="p-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-50 text-[#0ea5e9] flex items-center justify-center font-bold text-sm">
                                    AH
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Admin HealthCare</p>
                                    <p class="text-[11px] text-gray-500">Administrator</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-gray-400 hover:text-red-500 transition p-1.5 rounded-lg hover:bg-red-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    <!-- ================= SIDEBAR USER ================= -->
                    <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
                        <div>
                            <p class="px-4 text-[10px] font-bold text-gray-400 mb-3 uppercase tracking-widest">Menu Utama</p>
                            <div class="space-y-1">
                                <!-- Dashboard User -->
                                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                        Ringkasan
                                    </div>
                                </a>

                                <!-- AI Scan -->
                                <a href="{{ route('scan.index') }}" class="flex items-center justify-between px-4 py-3 {{ request()->routeIs('scan.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                        AI Scan
                                    </div>
                                </a>

                                <!-- CareBot Chat -->
                                <a href="{{ route('chat.index') }}" class="flex items-center justify-between px-4 py-3 {{ request()->routeIs('chat.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        CareBot Chat
                                    </div>
                                </a>

                                <!-- Riwayat -->
                                <a href="{{ route('history.index') }}" class="flex items-center justify-between px-4 py-3 {{ request()->routeIs('history.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Riwayat Pemeriksaan
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div>
                            <p class="px-4 text-[10px] font-bold text-gray-400 mb-3 uppercase tracking-widest">Preferensi</p>
                            <div class="space-y-1">
                                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('settings.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Pengaturan
                                </a>
                                <a href="{{ route('help.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('help.index') ? 'bg-[#e0f2fe] text-[#0284c7] font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }} rounded-xl transition group">
                                    <svg class="w-5 h-5 group-hover:text-[#0ea5e9] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Pusat Bantuan
                                </a>
                            </div>
                        </div>
                    </nav>

                    <!-- Promo Card -->
                    <div class="px-4 pb-4">
                        <div class="bg-[#e0f2fe] rounded-2xl p-5 relative overflow-hidden">
                            <div class="absolute -top-4 -right-4 text-[#bae6fd] opacity-50">
                                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                            </div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Butuh jawaban?</h4>
                                <p class="text-[11px] text-gray-600 mb-4 leading-relaxed">Mulai percakapan untuk pertanyaan kesehatan umum.</p>
                                <a href="{{ route('chat.index') }}" class="inline-flex items-center justify-center w-full bg-white text-[#0ea5e9] text-xs font-bold py-2 rounded-lg shadow-sm hover:bg-gray-50 transition">
                                    Mulai chat
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Footer User -->
                    <div class="p-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                @if(Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/'.Auth::user()->profile_photo_path) }}" alt="Foto profil {{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover border border-white shadow-sm">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-[#e0f2fe] text-[#0284c7] flex items-center justify-center font-bold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-gray-500">{{ Auth::user()->role === 'admin' ? 'Akun admin' : 'Akun pengguna' }}</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-gray-400 hover:text-red-500 transition p-1.5 rounded-lg hover:bg-red-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </aside>

            <!-- ===== KONTEN KANAN ===== -->
            <main class="relative flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden bg-[#f0f9ff]">

                <!-- Header (Topbar) -->
                <header class="app-header z-10 flex h-20 shrink-0 items-center justify-between border-b border-gray-100 bg-white px-3 sm:px-6 lg:px-8">

                    <!-- Breadcrumb Dinamis -->
                    <a href="{{ url('/') }}" aria-label="HealthCare AI - ke halaman utama" class="inline-flex min-w-0 items-center gap-2 md:hidden">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#0ea5e9] text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                        </span>
                        <span class="truncate text-sm font-bold tracking-tight text-gray-900">HealthCareAI</span>
                    </a>
                    <div class="hidden min-w-0 items-center gap-2 text-sm md:flex">
                        <span class="font-medium text-gray-400">HealthCare AI</span>
                        <span class="text-gray-300">/</span>
                        <span class="max-w-[45vw] truncate font-bold text-gray-800 sm:max-w-none">
                            @if(request()->routeIs('admin.dashboard'))
                                Dashboard Admin
                            @elseif(request()->routeIs('admin.monitoring'))
                                Monitoring Scan
                            @elseif(request()->routeIs('admin.users'))
                                Data Pengguna
                            @elseif(request()->routeIs('admin.reports'))
                                Laporan & Analitik
                            @elseif(request()->routeIs('scan.index'))
                                AI Scan
                            @elseif(request()->routeIs('chat.index'))
                                CareBot Chat
                            @elseif(request()->routeIs('history.index'))
                                Riwayat
                            @elseif(request()->routeIs('settings.index'))
                                Pengaturan
                            @elseif(request()->routeIs('help.index'))
                                Pusat Bantuan
                            @else
                                Dashboard
                            @endif
                        </span>
                    </div>

                    <!-- Profil User (Dropdown saat Avatar di Klik) -->
                    <div class="relative ml-auto shrink-0" x-data="{ open: false }">

                        <!-- Tombol Avatar -->
                        <button @click="open = !open" :aria-expanded="open" aria-haspopup="true" aria-label="Buka menu akun dan navigasi" class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-gray-50 focus:outline-none">
                            <span class="hidden sm:block text-right">
                                <span class="block text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                                <span class="block text-[10px] {{ Auth::user()->role === 'admin' ? 'text-violet-600' : 'text-gray-500' }}">
                                    {{ Auth::user()->role === 'admin' ? 'Admin' : 'Akun pengguna' }}
                                </span>
                            </span>
                            @if(Auth::user()->profile_photo_path)
                                <img src="{{ asset('storage/'.Auth::user()->profile_photo_path) }}" alt="Foto profil {{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover border border-white shadow-sm">
                            @else
                                <div class="w-10 h-10 rounded-full {{ Auth::user()->role === 'admin' ? 'bg-violet-100 text-violet-700 border-violet-200' : 'bg-blue-100 text-blue-700 border-blue-200' }} flex items-center justify-center font-bold text-sm border shadow-sm">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                            @endif
                            <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"></path></svg>
                        </button>

                        <!-- Menu Dropdown -->
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 top-full z-50 mt-3 max-h-[calc(100dvh-6rem)] w-64 max-w-[calc(100vw-2rem)] overflow-y-auto rounded-2xl border border-gray-100 bg-white py-2 shadow-xl"
                             style="display: none;">

                            <div class="px-5 py-3 border-b border-gray-50 bg-gray-50/50 mb-1">
                                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            @if(Auth::user()->role === 'user')
                                <a href="{{ route('dashboard') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Dashboard</a>
                                <a href="{{ route('scan.index') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">AI Scan</a>
                                <a href="{{ route('chat.index') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">CareBot Chat</a>
                                <a href="{{ route('history.index') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Riwayat</a>
                            @else
                                <a href="{{ route('admin.dashboard') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Dashboard Admin</a>
                                <a href="{{ route('admin.monitoring') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Monitoring Scan</a>
                                <a href="{{ route('admin.users') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Data Pengguna</a>
                                <a href="{{ route('admin.reports') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Laporan</a>
                            @endif

                            <a href="{{ route('settings.index') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Pengaturan Akun</a>
                            <a href="{{ route('help.index') }}" class="block px-5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#0ea5e9] transition">Pusat Bantuan</a>

                            <div class="border-t border-gray-100 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-5 py-2.5 text-sm text-red-600 font-semibold hover:bg-red-50 transition flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Konten Dinamis -->
                <div class="app-content min-h-0 min-w-0 flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-6 md:p-10">
                    {{ $slot }}
                </div>
            </main>
        </div>
        <script>
            document.addEventListener('submit', async (event) => {
                const form = event.target.closest('[data-ajax-filter]');
                if (!form) return;
                event.preventDefault();
                const content = document.querySelector('.app-content');
                const submit = form.querySelector('button[type="submit"]');
                submit?.setAttribute('disabled', 'disabled');
                content?.classList.add('opacity-60', 'pointer-events-none');
                try {
                    const response = await fetch(`${form.action}?${new URLSearchParams(new FormData(form))}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                    });
                    if (!response.ok) throw new Error('Filter request failed');
                    const html = await response.text();
                    const documentFragment = new DOMParser().parseFromString(html, 'text/html');
                    const nextContent = documentFragment.querySelector('.app-content');
                    if (!nextContent || !content) throw new Error('Invalid response');
                    content.replaceWith(nextContent);
                    window.history.pushState({}, '', `${form.action}?${new URLSearchParams(new FormData(form))}`);
                } catch (error) {
                    window.location.href = form.action;
                }
            });
        </script>
    </body>
</html>