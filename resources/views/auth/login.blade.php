<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ $setting->nama_madrasah ?? 'MIS Darussalam' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(18px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-card { animation: cardAppear 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center lg:justify-end p-4 sm:p-6 lg:pr-16 xl:pr-24 relative overflow-x-hidden antialiased bg-emerald-950">
    <!-- Background Madrasah Ibtidaiyah -->
    <div class="fixed inset-0 z-0">
        <img src="{{ asset('images/bg_login_mi.jpeg') }}"
             alt="Madrasah Ibtidaiyah"
             class="w-full h-full object-cover object-left-bottom md:object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/15 via-emerald-950/20 to-emerald-950/55"></div>
    </div>

    <!-- Kartu Form Login -->
    <div class="w-full max-w-[380px] relative z-10 animate-card">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
            <!-- Header Kop Madrasah -->
            <div class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 px-5 py-5 text-center text-white">
                <div class="w-14 h-14 mx-auto bg-white rounded-xl p-1.5 shadow-md ring-2 ring-emerald-400/30 mb-2.5">
                    <img src="{{ asset($setting->logo_path ?? 'images/logo_kemenag.png') }}"
                         alt="Logo Madrasah"
                         class="w-full h-full object-contain">
                </div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-800/80 border border-emerald-400/25 text-[9px] font-bold uppercase tracking-widest text-emerald-200">
                    {{ $setting->kementerian ?? 'KEMENTERIAN AGAMA REPUBLIK INDONESIA' }}
                </span>
                <h1 class="text-sm sm:text-base font-extrabold tracking-tight mt-1.5 leading-snug">
                    {{ $setting->nama_madrasah ?? 'MIS DARUSSALAM' }}
                </h1>
                <p class="text-[11px] text-emerald-200/85 mt-0.5">
                    Administrasi & Pembayaran Raport {{ $setting->kelas ?? 'Kelas 3' }}
                </p>
            </div>

            <!-- Form Login -->
            <div class="p-6 bg-white">
                @if(session('success'))
                    <div class="mb-4 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Username Wali Kelas
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   value="{{ old('username') }}"
                                   required
                                   autofocus
                                   placeholder="Masukkan username"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   placeholder="Masukkan password"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 pl-10 pr-10 py-2.5 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                            <button type="button"
                                    onclick="const p=document.getElementById('password'); p.type = p.type==='password' ? 'text' : 'password';"
                                    title="Tampilkan / Sembunyikan Password"
                                    class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-emerald-700 transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition cursor-pointer flex items-center justify-center gap-2">
                        <span>Masuk ke Sistem</span>
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                </form>

                <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500 font-medium">
                    <span>TP {{ $setting->tahun_pelajaran ?? '2026 / 2027' }}</span>
                    <span>Wali Kelas: <strong class="text-emerald-800">{{ $setting->wali_kelas ?? 'Ridwan' }}</strong></span>
                </div>
            </div>
        </div>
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