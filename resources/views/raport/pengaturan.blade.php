@extends('layouts.panel')

@section('title', 'Pengaturan Kop & Alamat — ' . $setting->nama_madrasah)

@section('panel-content')
    <section class="bg-white p-6 lg:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="border-b border-slate-100 pb-5 mb-6">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold uppercase tracking-wider">Sinkronisasi Otomatis</span>
            <h2 class="text-lg font-extrabold text-slate-900 mt-1.5">Pengaturan Identitas, Logo & Alamat Madrasah</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Setiap perubahan pada <strong>Alamat Madrasah</strong>, nama lembaga, wali kelas, tanggal tanda tangan, biaya raport, atau logo di bawah ini otomatis tersinkron ke seluruh tampilan aplikasi dan cetakan Nota Pembayaran.
            </p>
        </div>

        <form action="{{ route('raport.setting.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Instansi / Kementerian</label>
                <input type="text" name="kementerian" value="{{ $setting->kementerian }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Madrasah</label>
                <input type="text" name="nama_madrasah" value="{{ $setting->nama_madrasah }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-emerald-800 mb-1.5">Alamat Madrasah (Sinkron ke Kop Nota)</label>
                <input type="text" name="alamat" value="{{ $setting->alamat }}" required class="w-full border-2 border-emerald-400 bg-emerald-50/30 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Kelas / Rombel</label>
                <input type="text" name="kelas" value="{{ $setting->kelas }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Semester</label>
                <input type="text" name="semester" value="{{ $setting->semester }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Tahun Pelajaran</label>
                <input type="text" name="tahun_pelajaran" value="{{ $setting->tahun_pelajaran }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Wali Kelas</label>
                <input type="text" name="wali_kelas" value="{{ $setting->wali_kelas }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Tempat & Tanggal Tanda Tangan</label>
                <input type="text" name="kota_tanggal" value="{{ $setting->kota_tanggal }}" required class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Nominal Biaya Raport / Siswa (Rp)</label>
                <input type="number" name="nominal_tagihan" value="{{ $setting->nominal_tagihan }}" required min="0" class="w-full border border-slate-200 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec]/70 focus:bg-white rounded-xl px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition">
            </div>

            <div class="md:col-span-2 lg:col-span-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-5 border-t border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl border border-slate-200 p-1.5 bg-white shadow-sm shrink-0">
                        <img src="{{ asset($setting->logo_path) }}" alt="Logo Madrasah" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700">Ganti Logo Madrasah / Kemenag (PNG/JPG, Maks. 2MB)</label>
                        <input type="file" name="logo" accept="image/png,image/jpeg" class="text-xs text-slate-500 mt-1.5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition">
                    </div>
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                    💾 Simpan & Sinkronkan Pengaturan
                </button>
            </div>
        </form>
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