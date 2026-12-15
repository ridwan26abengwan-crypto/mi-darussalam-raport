@extends('layouts.panel')

@section('title', 'Data Siswa & Pembayaran — ' . $setting->nama_madrasah)

@section('panel-content')
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <!-- Header Tabel & Filter -->
        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Data Pengumpulan & Pembayaran Raport ({{ $setting->kelas }})</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui status raport atau nominal pembayaran pada baris siswa lalu klik tombol <strong>Simpan</strong>.</p>
            </div>

            <form method="GET" action="{{ route('raport.siswa') }}" class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa..." class="rounded-xl border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] focus:bg-white pl-3.5 pr-3 py-2 text-xs sm:text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                </div>
                <select name="status" class="rounded-xl border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] focus:bg-white px-3 py-2 text-xs sm:text-sm outline-none focus:border-emerald-600 transition">
                    <option value="">Semua Status</option>
                    <option value="Lunas" {{ request('status') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="Kurang" {{ request('status') === 'Kurang' ? 'selected' : '' }}>Kurang</option>
                    <option value="Lebih" {{ request('status') === 'Lebih' ? 'selected' : '' }}>Lebih</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition cursor-pointer">Filter</button>
                @if(request('q') || request('status'))
                    <a href="{{ route('raport.siswa') }}" class="px-3.5 py-2 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl transition">Reset</a>
                @endif
            </form>
        </div>

        <!-- Tabel Data Siswa -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-emerald-950 text-emerald-50 text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-3.5 py-3.5 text-center">No</th>
                        <th class="px-3.5 py-3.5">Nama Siswa</th>
                        <th class="px-3.5 py-3.5">Status Raport</th>
                        <th class="px-3.5 py-3.5 text-right">Tagihan</th>
                        <th class="px-3.5 py-3.5 text-right">Dibayar (Rp)</th>
                        <th class="px-3.5 py-3.5 text-right">Kurang</th>
                        <th class="px-3.5 py-3.5 text-right">Lebih</th>
                        <th class="px-3.5 py-3.5 text-center">Status</th>
                        <th class="px-3.5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($siswas as $siswa)
                    <tr class="hover:bg-emerald-50/50 transition-colors duration-150">
                        <form action="{{ route('raport.siswa.update', $siswa) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <td class="px-3.5 py-3 text-center font-bold text-slate-500">{{ $siswa->no_urut }}</td>
                            <td class="px-3.5 py-3">
                                <input type="text" name="nama_siswa" value="{{ $siswa->nama_siswa }}" class="w-52 border border-slate-200 focus:border-emerald-600 focus:bg-white bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/50 rounded-lg px-2.5 py-1.5 text-xs font-bold uppercase text-slate-800 outline-none transition">
                            </td>
                            <td class="px-3.5 py-3">
                                <select name="status_pengumpulan" class="border border-slate-200 focus:border-emerald-600 rounded-lg px-2.5 py-1.5 text-xs font-medium bg-white outline-none transition">
                                    <option value="Sudah Dikumpulkan" {{ $siswa->status_pengumpulan === 'Sudah Dikumpulkan' ? 'selected' : '' }}>Sudah Dikumpulkan</option>
                                    <option value="Belum Dikumpulkan" {{ $siswa->status_pengumpulan === 'Belum Dikumpulkan' ? 'selected' : '' }}>Belum Dikumpulkan</option>
                                </select>
                            </td>
                            <td class="px-3.5 py-3 text-right text-slate-500 font-medium whitespace-nowrap text-xs">
                                Rp {{ number_format($siswa->tagihan, 0, ',', '.') }}
                            </td>
                            <td class="px-3.5 py-3 text-right">
                                <input type="number" name="jumlah_dibayar" value="{{ $siswa->jumlah_dibayar }}" min="0" step="1000" class="w-28 text-right border border-amber-300 bg-amber-50/60 focus:bg-white focus:border-emerald-600 rounded-lg px-2.5 py-1.5 text-xs font-bold text-slate-900 outline-none transition">
                            </td>
                            <td class="px-3.5 py-3 text-right text-rose-600 font-semibold whitespace-nowrap text-xs">
                                Rp {{ number_format($siswa->kurang, 0, ',', '.') }}
                            </td>
                            <td class="px-3.5 py-3 text-right text-blue-600 font-semibold whitespace-nowrap text-xs">
                                Rp {{ number_format($siswa->lebih, 0, ',', '.') }}
                            </td>
                            <td class="px-3.5 py-3 text-center">
                                @if($siswa->status_pembayaran === 'Lunas')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800">Lunas</span>
                                @elseif($siswa->status_pembayaran === 'Lebih')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-blue-100 text-blue-800">Lebih</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-100 text-rose-800">Kurang</span>
                                @endif
                            </td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg shadow-sm hover:-translate-y-0.5 transition-all cursor-pointer">
                                        Simpan
                                    </button>
                                    <a href="{{ route('raport.nota', $siswa) }}" target="_blank" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-lg shadow-sm hover:-translate-y-0.5 transition-all">
                                        🖨️ Nota
                                    </a>
                                </div>
                            </td>
                        </form>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-10 text-center text-slate-400 text-sm">Data siswa tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tambah Siswa Baru -->
        <div class="p-6 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/80 border-t border-slate-200/80">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-800 mb-3">+ Tambah Data Siswa Baru</h3>
            <form action="{{ route('raport.siswa.store') }}" method="POST" class="flex flex-wrap items-end gap-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" required placeholder="Contoh: MUHAMMAD RIZKI" class="border border-slate-300 bg-white rounded-xl px-3.5 py-2 text-xs sm:text-sm uppercase w-64 outline-none focus:border-emerald-600 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Raport</label>
                    <select name="status_pengumpulan" class="border border-slate-300 bg-white rounded-xl px-3.5 py-2 text-xs sm:text-sm outline-none focus:border-emerald-600 transition">
                        <option value="Sudah Dikumpulkan">Sudah Dikumpulkan</option>
                        <option value="Belum Dikumpulkan">Belum Dikumpulkan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal Dibayar (Rp)</label>
                    <input type="number" name="jumlah_dibayar" value="0" min="0" step="1000" class="border border-slate-300 bg-white rounded-xl px-3.5 py-2 text-xs sm:text-sm w-36 outline-none focus:border-emerald-600 transition">
                </div>
                <button type="submit" class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm hover:-translate-y-0.5 transition-all cursor-pointer">
                    + Tambah Siswa
                </button>
            </form>
        </div>
    </section>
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