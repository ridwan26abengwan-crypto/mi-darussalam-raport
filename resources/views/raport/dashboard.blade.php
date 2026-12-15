@extends('layouts.panel')

@section('title', 'Dashboard & Rekap — ' . $setting->nama_madrasah)

@section('panel-content')
    <!-- Kartu Statistik dengan Efek Hover Lift -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm card-hover relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Siswa</div>
                    <div class="text-2xl lg:text-2xl xl:text-3xl font-extrabold text-slate-900 whitespace-nowrap mt-1.5">{{ $totalSiswa }} <span class="text-sm font-semibold text-slate-400">Siswa</span></div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] text-slate-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 text-xs font-medium text-emerald-700">
                {{ $setting->kelas }} — TP {{ $setting->tahun_pelajaran }}
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm card-hover relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Raport Terkumpul</div>
                    <div class="text-2xl lg:text-3xl font-extrabold text-emerald-700 mt-1.5">{{ $sudahKumpul }} <span class="text-sm font-semibold text-slate-400">/ {{ $totalSiswa }}</span></div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            @php $pctKumpul = $totalSiswa > 0 ? round(($sudahKumpul / $totalSiswa) * 100, 1) : 0; @endphp
            <div class="mt-3 pt-3 border-t border-slate-100">
                <div class="flex justify-between text-xs font-semibold text-slate-500 mb-1">
                    <span>Progres Pengumpulan</span>
                    <span class="text-emerald-700">{{ $pctKumpul }}%</span>
                </div>
                <div class="w-full h-1.5 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-600 rounded-full transition-all duration-700" style="width: {{ $pctKumpul }}%"></div>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm card-hover relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Dana Masuk</div>
                    <div class="text-2xl lg:text-xl xl:text-2xl font-extrabold text-emerald-800 whitespace-nowrap mt-1.5">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 text-xs font-medium text-slate-500">
                Target Tagihan: <strong class="text-slate-700">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm card-hover relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Sisa Kekurangan</div>
                    <div class="text-2xl lg:text-xl xl:text-2xl font-extrabold text-rose-600 whitespace-nowrap mt-1.5">Rp {{ number_format($totalKurang, 0, ',', '.') }}</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 text-xs font-medium text-slate-500">
                Kelebihan Bayar: <strong class="text-blue-600">Rp {{ number_format($totalLebih, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    <!-- Grafik Analitik & Cetak Nota Cepat -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm card-hover">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-extrabold text-slate-800">Status Pembayaran Siswa</h2>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] text-slate-600">Real-time</span>
            </div>
            <div class="h-56 flex items-center justify-center">
                <canvas id="paymentChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-3 text-center text-xs border-t border-slate-100 pt-3.5">
                <div class="p-1.5 rounded-lg bg-emerald-50/70"><span class="block text-base font-extrabold text-emerald-700">{{ $countLunas }}</span>Lunas</div>
                <div class="p-1.5 rounded-lg bg-blue-50/70 mx-1"><span class="block text-base font-extrabold text-blue-700">{{ $countLebih }}</span>Lebih</div>
                <div class="p-1.5 rounded-lg bg-rose-50/70"><span class="block text-base font-extrabold text-rose-600">{{ $countKurang }}</span>Kurang</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm card-hover">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-extrabold text-slate-800">Status Pengumpulan Raport</h2>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">{{ $setting->kelas }}</span>
            </div>
            <div class="h-56 flex items-center justify-center">
                <canvas id="collectionChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-2 text-center text-xs border-t border-slate-100 pt-3.5 gap-2">
                <div class="p-1.5 rounded-lg bg-emerald-50/70"><span class="block text-base font-extrabold text-emerald-700">{{ $sudahKumpul }}</span>Sudah Dikumpulkan</div>
                <div class="p-1.5 rounded-lg bg-amber-50/70"><span class="block text-base font-extrabold text-amber-600">{{ $belumKumpul }}</span>Belum Dikumpulkan</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white p-6 rounded-2xl shadow-md flex flex-col justify-between relative overflow-hidden">
            <div class="relative z-10">
                <span class="inline-block px-2.5 py-1 rounded-full bg-white/10 text-emerald-200 text-[10px] font-bold uppercase tracking-wider">Cetak Kilat</span>
                <h2 class="text-lg font-extrabold mt-2">Cetak Nota Pembayaran A4</h2>
                <p class="text-xs text-emerald-200/80 mt-1 leading-relaxed">Pilih nama siswa untuk mencetak bukti pembayaran 2 rangkap (Lembar Orang Tua & Arsip Wali Kelas).</p>

                <form action="{{ route('raport.nota') }}" method="GET" target="_blank" class="mt-5 space-y-3.5">
                    <select name="siswa_id" class="w-full rounded-xl bg-white/95 text-slate-900 font-semibold px-3.5 py-3 text-xs sm:text-sm outline-none focus:ring-4 focus:ring-amber-400/40 transition">
                        @foreach($allSiswas as $item)
                            <option value="{{ $item->id }}">{{ $item->no_urut }}. {{ $item->nama_siswa }} — [{{ strtoupper($item->status_pembayaran) }}]</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full py-3 px-4 bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold text-xs sm:text-sm rounded-xl shadow-lg hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        🖨️ Tampilkan & Cetak Nota A4
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-4 border-t border-white/15 flex items-center justify-between text-xs relative z-10">
                <span class="text-emerald-200/80">Perlu input pembayaran?</span>
                <a href="{{ route('raport.siswa') }}" class="font-bold text-amber-300 hover:text-amber-200 transition">Kelola Data Siswa →</a>
            </div>
        </div>
    </section>

    <script>
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        new Chart(document.getElementById('paymentChart'), {
            type: 'doughnut',
            data: {
                labels: ['Lunas', 'Lebih', 'Kurang'],
                datasets: [{
                    data: [{{ $countLunas }}, {{ $countLebih }}, {{ $countKurang }}],
                    backgroundColor: ['#059669', '#2563eb', '#e11d48'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                animation: { animateScale: true, duration: 900 }
            }
        });

        new Chart(document.getElementById('collectionChart'), {
            type: 'doughnut',
            data: {
                labels: ['Sudah Dikumpulkan', 'Belum Dikumpulkan'],
                datasets: [{
                    data: [{{ $sudahKumpul }}, {{ $belumKumpul }}],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                animation: { animateScale: true, duration: 900 }
            }
        });
    </script>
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
@endsection