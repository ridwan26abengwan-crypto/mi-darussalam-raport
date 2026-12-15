<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administrasi Raport - MIS Darussalam')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .page-enter {
            animation: pageFadeIn 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .card-hover {
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px -8px rgba(6, 78, 59, 0.12);
            border-color: rgba(16, 185, 129, 0.35);
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/80 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">
<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Sidebar Navigasi Modern -->
    <aside id="sidebar" class="w-full lg:w-72 bg-gradient-to-b from-emerald-950 via-emerald-950 to-slate-950 text-white flex flex-col justify-between shrink-0 shadow-xl z-30 transition-all duration-300">
        <div>
            <!-- Brand Header -->
            <div class="p-6 border-b border-emerald-800/50 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-white p-1.5 shadow-md ring-2 ring-emerald-400/20 shrink-0 transition-transform duration-300 hover:scale-105">
                        <img src="{{ asset($setting->logo_path) }}" alt="Logo Madrasah" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-emerald-400">E-Administrasi</span>
                        <div class="font-extrabold text-sm tracking-tight text-white leading-tight">MIS DARUSSALAM</div>
                        <div class="text-xs text-emerald-200/75 mt-0.5">{{ $setting->kelas }} • {{ $setting->semester }}</div>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('nav-menu').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg bg-emerald-900/70 text-emerald-200 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            <!-- Menu Links -->
            <nav id="nav-menu" class="hidden lg:block p-4 space-y-1.5 text-sm">
                <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-400/70">Menu Utama</div>

                <a href="{{ route('raport.index') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('raport.index') ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold shadow-lg shadow-emerald-950/50 translate-x-1' : 'text-emerald-100/80 hover:bg-emerald-900/60 hover:text-white hover:translate-x-1' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('raport.index') ? 'text-white' : 'text-emerald-400 group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-3a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"/></svg>
                    <span>Dashboard & Rekap</span>
                </a>

                <a href="{{ route('raport.siswa') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('raport.siswa') ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold shadow-lg shadow-emerald-950/50 translate-x-1' : 'text-emerald-100/80 hover:bg-emerald-900/60 hover:text-white hover:translate-x-1' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('raport.siswa') ? 'text-white' : 'text-emerald-400 group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Data Siswa & Pembayaran</span>
                </a>

                <a href="{{ route('raport.pengaturan') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('raport.pengaturan') ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold shadow-lg shadow-emerald-950/50 translate-x-1' : 'text-emerald-100/80 hover:bg-emerald-900/60 hover:text-white hover:translate-x-1' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('raport.pengaturan') ? 'text-white' : 'text-emerald-400 group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Pengaturan Kop & Alamat</span>
                </a>

                <div class="pt-3 mt-3 border-t border-emerald-800/50">
                    <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-emerald-400/70">Dokumen Cetak</div>
                    <a href="{{ route('raport.nota') }}" target="_blank"
                       class="group flex items-center justify-between px-3.5 py-3 rounded-xl bg-amber-400/10 border border-amber-400/20 text-amber-300 hover:bg-amber-400 hover:text-emerald-950 font-semibold transition-all duration-200">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Cetak Nota A4</span>
                        </span>
                        <svg class="w-4 h-4 opacity-75 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Profil Wali Kelas & Tombol Logout -->
        <div class="p-4 m-3 rounded-2xl bg-emerald-900/40 border border-emerald-800/50 space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-emerald-600 flex items-center justify-center font-bold text-sm text-white shrink-0">
                    {{ strtoupper(substr($setting->wali_kelas, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="font-bold text-xs text-white truncate">{{ $setting->wali_kelas }}</div>
                    <div class="text-[11px] text-emerald-300/80 truncate">Wali {{ $setting->kelas }} • {{ $setting->tahun_pelajaran }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-500/15 hover:bg-rose-600 border border-rose-500/30 hover:border-rose-600 text-rose-200 hover:text-white font-semibold text-xs transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-5 lg:p-8 space-y-6 overflow-x-hidden page-enter">
        <!-- Top Header Bar -->
        <header class="bg-white/90 backdrop-blur-md p-5 lg:px-7 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">{{ $setting->kementerian }}</p>
                </div>
                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">{{ $setting->nama_madrasah }}</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $setting->alamat }}
                    </span>
                    <span class="hidden sm:inline text-slate-300">•</span>
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full text-xs border border-emerald-200/60">
                        Biaya Raport: Rp {{ number_format($setting->nominal_tagihan, 0, ',', '.') }}
                    </span>
                </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('raport.nota') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-emerald-900/15 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Nota Pembayaran</span>
                </a>
            </div>
        </header>

        <!-- Toast Alert -->
        @if(session('success'))
            <div id="toast-alert" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold flex items-center justify-between shadow-sm transition-all duration-500">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="document.getElementById('toast-alert').remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold px-2">✕</button>
            </div>
            <script>
                setTimeout(() => {
                    const el = document.getElementById('toast-alert');
                    if (el) { el.style.opacity = '0'; el.style.transform = 'translateY(-8px)'; setTimeout(() => el.remove(), 500); }
                }, 4000);
            </script>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-sm shadow-sm">
                <ul class="list-disc list-inside space-y-1 font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('panel-content')
    </main>
</div>
<!-- Enhanced Smooth Motion & Micro-Interactions -->
<style id="ultra-smooth-ui">
    html {
        scroll-behavior: smooth;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Custom Scrollbar Halus & Elegan */
    ::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }
    ::-webkit-scrollbar-track {
        background: rgba(6, 78, 59, 0.04);
    }
    ::-webkit-scrollbar-thumb {
        background: rgba(6, 95, 70, 0.28);
        border-radius: 9999px;
        transition: background 0.3s ease;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: rgba(6, 95, 70, 0.5);
    }

    /* Transisi Global Halus untuk Tombol, Link, Input, Select, dan Kartu */
    a, button, input, select, textarea,
    .rounded-2xl, .rounded-xl, .shadow-sm, .shadow-md, .shadow-lg {
        transition-property: transform, opacity, background-color, border-color, box-shadow, color;
        transition-duration: 320ms;
        transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* Efek Hover Mengambang Halus pada Kartu Putih / Statistik */
    .bg-white.rounded-2xl:hover,
    .bg-white\/90.rounded-2xl:hover,
    .bg-white\/95.rounded-2xl:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px -12px rgba(6, 78, 59, 0.14), 0 4px 12px -4px rgba(15, 23, 42, 0.05);
    }

    /* Efek Tekan (Tactile Press) pada Tombol & Link Aksi */
    button:active:not(:disabled),
    a[class*="px-"]:active {
        transform: scale(0.975) translateY(0px) !important;
        transition-duration: 120ms;
    }

    /* Animasi Muncul Halus saat Halaman / Tab Dibuka */
    @keyframes smoothRevealUp {
        0% {
            opacity: 0;
            transform: translateY(14px) scale(0.99);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .smooth-enter {
        animation: smoothRevealUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Transisi Halus pada Baris Tabel */
    tbody tr {
        transition: background-color 220ms cubic-bezier(0.22, 1, 0.36, 1), transform 220ms ease;
    }
    tbody tr:hover {
        background-color: rgba(236, 253, 245, 0.65) !important;
    }
</style>

<script id="ultra-smooth-script">
    document.addEventListener('DOMContentLoaded', () => {
        // Berikan animasi masuk bertahap (stagger) pada kartu-kartu utama
        const cards = document.querySelectorAll('main .rounded-2xl, .max-w-7xl > div, .space-y-6 > div');
        cards.forEach((card, index) => {
            if (index < 12) {
                card.style.animationDelay = `${index * 55}ms`;
                card.classList.add('smooth-enter');
            }
        });

        // Haluskan perpindahan antar tab/section jika menggunakan navigasi tab JS
        document.querySelectorAll('aside a, aside button, [data-tab], [onclick*="tab"], [onclick*="section"]').forEach(nav => {
            nav.addEventListener('click', () => {
                setTimeout(() => {
                    document.querySelectorAll('main [id*="tab"], main [id*="section"], main section').forEach(sec => {
                        if (sec.offsetParent !== null && !sec.classList.contains('hidden')) {
                            sec.classList.remove('smooth-enter');
                            void sec.offsetWidth;
                            sec.classList.add('smooth-enter');
                        }
                    });
                }, 15);
            });
        });
    });
</script>
</body>
</html>