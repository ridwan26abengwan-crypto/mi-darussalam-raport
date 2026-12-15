@extends('layouts.app')

@section('title', ' ')

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js">    async function downloadNota(format) {
        const target = document.getElementById('nota-capture-area');
        const btn = document.getElementById(format === 'pdf' ? 'btn-download-pdf' : 'btn-download-png');
        const originalHtml = btn.innerHTML;
        const namaSiswa = @json(preg_replace('/[^A-Za-z0-9\-]/', '_', $siswa->nama_siswa));
        const fileName = `Nota_Pembayaran_${namaSiswa}`;

        try {
            btn.disabled = true;
            btn.innerHTML = `<span class="animate-pulse">Memproses...</span>`;

            const canvas = await html2canvas(target, {
                scale: 3,
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false
            });

            if (format === 'png') {
                const link = document.createElement('a');
                link.download = `${fileName}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            } else {
                const { jsPDF } = window.jspdf;
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });

                const pageWidth = pdf.internal.pageSize.getWidth();
                const imgWidth = 175;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                const marginX = (pageWidth - imgWidth) / 2;

                pdf.addImage(imgData, 'PNG', marginX, 12, imgWidth, imgHeight, undefined, 'FAST');
                pdf.save(`${fileName}.pdf`);
            }
        } catch (err) {
            alert('Gagal mengunduh nota: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js">    async function downloadNota(format) {
        const target = document.getElementById('nota-capture-area');
        const btn = document.getElementById(format === 'pdf' ? 'btn-download-pdf' : 'btn-download-png');
        const originalHtml = btn.innerHTML;
        const namaSiswa = @json(preg_replace('/[^A-Za-z0-9\-]/', '_', $siswa->nama_siswa));
        const fileName = `Nota_Pembayaran_${namaSiswa}`;

        try {
            btn.disabled = true;
            btn.innerHTML = `<span class="animate-pulse">Memproses...</span>`;

            const canvas = await html2canvas(target, {
                scale: 3,
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false
            });

            if (format === 'png') {
                const link = document.createElement('a');
                link.download = `${fileName}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            } else {
                const { jsPDF } = window.jspdf;
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });

                const pageWidth = pdf.internal.pageSize.getWidth();
                const imgWidth = 175;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                const marginX = (pageWidth - imgWidth) / 2;

                pdf.addImage(imgData, 'PNG', marginX, 12, imgWidth, imgHeight, undefined, 'FAST');
                pdf.save(`${fileName}.pdf`);
            }
        } catch (err) {
            alert('Gagal mengunduh nota: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    /* Ukuran standar buku nota / kuitansi Indonesia (175mm lebar) */
    .nota-wrapper {
        width: 175mm;
        max-width: 100%;
        margin: 0 auto;
    }

    .nota-card {
        width: 100%;
        background: #ffffff;
        border: 2px solid #064e3b;
        border-radius: 6px;
        position: relative;
        overflow: hidden;
    }

    .nota-inner-border {
        border: 1px solid #d1fae5;
        margin: 2px;
        border-radius: 4px;
        position: relative;
    }

    .nota-watermark {
        position: absolute;
        top: 54%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 135px;
        height: 135px;
        opacity: 0.055;
        pointer-events: none;
        z-index: 0;
        filter: grayscale(20%);
    }

    .stamp-badge {
        display: inline-block;
        padding: 3px 14px;
        border-width: 2px;
        border-style: double;
        border-radius: 4px;
        font-weight: 800;
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        transform: rotate(-1.5deg);
    }

    @keyframes dropFade {
        from { opacity: 0; transform: translateY(-6px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .dropdown-open {
        animation: dropFade 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @page {
        size: A4 portrait;
        margin: 0;
    }

    @media print {
        html, body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 10mm 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .no-print {
            display: none !important;
        }
        .preview-stage {
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
        }
        .nota-wrapper {
            width: 175mm !important;
            margin: 0 auto !important;
        }
        .nota-card {
            box-shadow: none !important;
        }
        .single-mode .nota-rangkap-2,
        .single-mode .cut-line {
            display: none !important;
        }
    }
</style>

@php
    $currentIndex = $allSiswas->search(fn($item) => $item->id === $siswa->id);
    $prevSiswa = $currentIndex > 0 ? $allSiswas[$currentIndex - 1] : null;
    $nextSiswa = $currentIndex !== false && $currentIndex < ($allSiswas->count() - 1) ? $allSiswas[$currentIndex + 1] : null;
@endphp

<!-- Toolbar Navigasi Atas Modern & Elegan (Tidak Ikut Tercetak) -->
<div class="no-print sticky top-0 z-50 bg-slate-950/95 backdrop-blur-xl border-b border-white/10 shadow-[0_10px_30px_-10px_rgba(0,0,0,0.5)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
        <!-- Kiri: Tombol Kembali -->
        <div class="flex items-center gap-2.5">
            <a href="{{ route('raport.index') }}"
               class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/12 text-slate-200 hover:text-white border border-white/10 text-xs font-semibold transition-all duration-200">
                <svg class="w-4 h-4 text-emerald-400 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Tengah: Custom Student Selector + Navigasi Prev/Next -->
        <div class="flex items-center gap-1.5 flex-1 max-w-md justify-center">
            <!-- Tombol Siswa Sebelumnya -->
            <a href="{{ $prevSiswa ? route('raport.nota', ['siswa_id' => $prevSiswa->id]) : '#' }}"
               title="{{ $prevSiswa ? 'Sebelumnya: ' . $prevSiswa->nama_siswa : 'Siswa pertama' }}"
               class="p-2 rounded-xl border border-white/10 transition-all {{ $prevSiswa ? 'bg-white/5 hover:bg-emerald-600/30 text-slate-200 hover:text-white hover:border-emerald-500/40' : 'bg-white/[0.02] text-slate-600 pointer-events-none' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>

            <!-- Custom Dropdown Siswa -->
            <div class="relative flex-1 min-w-[230px]" id="student-dropdown-wrapper">
                <button type="button"
                        id="student-dropdown-btn"
                        onclick="toggleStudentDropdown()"
                        class="w-full flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-white/12 border border-white/15 focus:border-emerald-400/60 text-left transition-all duration-200 cursor-pointer">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-emerald-500/20 text-emerald-300 font-mono-code text-[11px] font-bold shrink-0">
                            {{ str_pad($siswa->no_urut, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="text-xs font-bold text-white truncate">{{ $siswa->nama_siswa }}</span>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($siswa->status_pembayaran === 'Lunas')
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">LUNAS</span>
                        @elseif($siswa->status_pembayaran === 'Lebih')
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-sky-500/20 text-sky-300 border border-sky-500/30">LEBIH</span>
                        @else
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-rose-500/20 text-rose-300 border border-rose-500/30">KURANG</span>
                        @endif
                        <svg id="dropdown-chevron" class="w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <!-- Menu Panel Dropdown -->
                <div id="student-dropdown-menu"
                     class="hidden absolute left-0 right-0 mt-2 bg-slate-900 border border-white/15 rounded-2xl shadow-2xl overflow-hidden z-50 dropdown-open">
                    <!-- Kotak Pencarian Cepat -->
                    <div class="p-2.5 border-b border-white/10 bg-slate-950">
                        <div class="relative">
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                            </svg>
                            <input type="text"
                                   id="student-search-input"
                                   oninput="filterStudentList(this.value)"
                                   placeholder="Ketik nama siswa..."
                                   class="w-full bg-slate-800 border border-white/10 focus:border-emerald-400/60 rounded-lg pl-8 pr-3 py-1.5 text-xs text-white placeholder-slate-400 outline-none">
                        </div>
                    </div>

                    <!-- Daftar Siswa -->
                    <div id="student-list-container" class="max-h-72 overflow-y-auto divide-y divide-white/5 py-1">
                        @foreach($allSiswas as $item)
                            <a href="{{ route('raport.nota', ['siswa_id' => $item->id]) }}"
                               data-name="{{ strtolower($item->nama_siswa) }}"
                               class="student-option flex items-center justify-between gap-2 px-3.5 py-2.5 text-xs transition-colors {{ $item->id === $siswa->id ? 'bg-emerald-600/30 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="font-mono-code text-[11px] {{ $item->id === $siswa->id ? 'text-emerald-300 font-bold' : 'text-slate-500' }}">
                                        {{ str_pad($item->no_urut, 2, '0', STR_PAD_LEFT) }}.
                                    </span>
                                    <span class="font-semibold truncate">{{ $item->nama_siswa }}</span>
                                </div>
                                @if($item->status_pembayaran === 'Lunas')
                                    <span class="px-2 py-0.5 rounded text-[9.5px] font-extrabold bg-emerald-500/20 text-emerald-300 shrink-0">LUNAS</span>
                                @elseif($item->status_pembayaran === 'Lebih')
                                    <span class="px-2 py-0.5 rounded text-[9.5px] font-extrabold bg-sky-500/20 text-sky-300 shrink-0">LEBIH</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[9.5px] font-extrabold bg-rose-500/20 text-rose-300 shrink-0">KURANG</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Tombol Siswa Berikutnya -->
            <a href="{{ $nextSiswa ? route('raport.nota', ['siswa_id' => $nextSiswa->id]) : '#' }}"
               title="{{ $nextSiswa ? 'Berikutnya: ' . $nextSiswa->nama_siswa : 'Siswa terakhir' }}"
               class="p-2 rounded-xl border border-white/10 transition-all {{ $nextSiswa ? 'bg-white/5 hover:bg-emerald-600/30 text-slate-200 hover:text-white hover:border-emerald-500/40' : 'bg-white/[0.02] text-slate-600 pointer-events-none' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <!-- Kanan: Mode Kertas & Tombol Cetak Utama -->
        <div class="flex items-center gap-2.5">
            <div class="inline-flex items-center rounded-xl bg-white/5 p-1 border border-white/10 text-[11px] font-semibold">
                <button type="button" id="btn-2rangkap" onclick="setMode('double')"
                        class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white shadow-sm transition-all duration-200 cursor-pointer">
                    2 Rangkap (A4)
                </button>
                <button type="button" id="btn-1rangkap" onclick="setMode('single')"
                        class="px-3 py-1.5 rounded-lg text-slate-400 hover:text-white transition-all duration-200 cursor-pointer">
                    1 Lembar (A5)
                </button>
            </div>

            <!-- Tombol Unduh PDF -->
            <button type="button" id="btn-download-pdf" onclick="downloadNota('pdf')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-950/30 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Unduh PDF</span>
            </button>

            <!-- Tombol Unduh Gambar (PNG) -->
            <button type="button" id="btn-download-png" onclick="downloadNota('png')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 font-bold text-xs hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Unduh Gambar</span>
            </button>

            <!-- Tombol Cetak -->
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-amber-400 via-amber-400 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 text-slate-950 font-extrabold text-xs shadow-lg shadow-amber-500/20 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak</span>
            </button>
        </div>
    </div>
</div>

<!-- Area Pratinjau Nota -->
<div id="stage" class="preview-stage py-8 px-4 min-h-screen bg-slate-200/85">
    <div id="nota-capture-area" class="nota-wrapper space-y-4">
        @for($idx = 0; $idx < 2; $idx++)
            <div class="nota-card shadow-xl {{ $idx === 1 ? 'nota-rangkap-2' : '' }}">
                <div class="nota-inner-border">
                    <!-- Watermark Logo Madrasah -->
                    <img src="{{ asset($setting->logo_path) }}" alt="" class="nota-watermark object-contain">

                    <!-- 1. KOP RESMI MADRASAH -->
                    <div class="relative z-10 bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900 text-white px-4 py-2.5 flex items-center gap-3.5 border-b-4 border-amber-400">
                        <div class="w-12 h-12 rounded-lg bg-white p-1 shadow shrink-0 flex items-center justify-center">
                            <img src="{{ asset($setting->logo_path) }}" alt="Logo Madrasah" class="w-full h-full object-contain">
                        </div>
                        <div class="flex-1 text-center leading-tight">
                            <div class="text-[9px] font-bold uppercase tracking-[0.14em] text-amber-300">
                                {{ $setting->kementerian }}
                            </div>
                            <div class="text-sm sm:text-[15px] font-extrabold tracking-wide text-white mt-0.5">
                                {{ $setting->nama_madrasah }}
                            </div>
                            <div class="text-[10px] text-emerald-100/90 mt-0.5">
                                {{ $setting->alamat }}
                            </div>
                        </div>
                        <div class="shrink-0 hidden sm:flex flex-col items-center justify-center px-2.5 py-1.5 rounded-lg bg-emerald-950/60 border border-amber-400/35 text-center">
                            <span class="text-[7.5px] uppercase tracking-[0.16em] text-emerald-200 font-bold whitespace-nowrap">Tahun Pelajaran</span>
                            <span class="text-[10.5px] font-extrabold text-amber-300 tracking-wide whitespace-nowrap mt-0.5">{{ $setting->tahun_pelajaran }}</span>
                        </div>
                    </div>

                    <!-- 2. BARIS JUDUL DOKUMEN & NOMOR NOTA -->
                    <div class="relative z-10 px-4 py-1.5 bg-emerald-50/90 border-b border-emerald-900/20 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-700"></span>
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-950">
                                Nota Pembayaran Administrasi Raport
                            </span>
                        </div>
                        <div class="px-2.5 py-0.5 rounded bg-white border border-emerald-800/30 text-[10.5px] font-semibold text-slate-600">
                            No: <span class="font-mono-code font-bold text-emerald-950">{{ $siswa->nomor_nota }}</span>
                        </div>
                    </div>

                    <!-- 3. BLOK IDENTITAS SISWA -->
                    <div class="relative z-10 px-4 py-2 grid grid-cols-2 gap-x-6 gap-y-1 text-[11px] border-b border-slate-200 bg-slate-8005">
                        <div class="flex items-baseline">
                            <span class="w-24 text-slate-500 font-medium shrink-0">Nama Siswa</span>
                            <span class="font-extrabold text-slate-900 truncate">: {{ $siswa->nama_siswa }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-24 text-slate-500 font-medium shrink-0">Kelas / Smt</span>
                            <span class="font-bold text-slate-800">: {{ $setting->kelas }} / {{ $setting->semester }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-24 text-slate-500 font-medium shrink-0">Status Raport</span>
                            <span class="font-bold text-emerald-800">: {{ $siswa->status_pengumpulan }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-24 text-slate-500 font-medium shrink-0">Tgl. Kumpul</span>
                            <span class="font-semibold text-slate-700">: {{ $siswa->tanggal_kumpul ? $siswa->tanggal_kumpul->format('d F Y') : '-' }}</span>
                        </div>
                    </div>

                    <!-- 4. TABEL RINCIAN TRANSAKSI -->
                    <div class="relative z-10 px-4 pt-2 pb-1.5 bg-slate-8000">
                        <table class="w-full text-[11px] border border-emerald-900/30 rounded overflow-hidden">
                            <thead>
                                <tr class="bg-emerald-900 text-white text-[9.5px] uppercase tracking-wider">
                                    <th class="py-1 px-2.5 text-center w-9 border-r border-emerald-800">No</th>
                                    <th class="py-1 px-3 text-left border-r border-emerald-800">Keterangan Rincian</th>
                                    <th class="py-1 px-3 text-right w-36">Jumlah (Rp)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <tr>
                                    <td class="py-1 px-2.5 text-center text-slate-500 font-semibold border-r border-slate-200">1</td>
                                    <td class="py-1 px-3 text-slate-700 border-r border-slate-200">
                                        Biaya Administrasi Raport ({{ $setting->semester }} — TP {{ $setting->tahun_pelajaran }})
                                    </td>
                                    <td class="py-1 px-3 text-right font-mono-code font-semibold text-slate-800">
                                        Rp {{ number_format($siswa->tagihan, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr class="bg-emerald-50/80">
                                    <td class="py-1 px-2.5 text-center text-emerald-900 font-bold border-r border-slate-200">2</td>
                                    <td class="py-1 px-3 font-extrabold text-emerald-950 border-r border-slate-200">
                                        Total Nominal Dibayarkan
                                    </td>
                                    <td class="py-1 px-3 text-right font-mono-code font-extrabold text-emerald-950 text-xs">
                                        Rp {{ number_format($siswa->jumlah_dibayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 px-2.5 text-center text-slate-500 font-semibold border-r border-slate-200">3</td>
                                    <td class="py-1 px-3 text-slate-700 border-r border-slate-200">
                                        @if($siswa->kurang > 0)
                                            Sisa Kekurangan Pembayaran
                                        @elseif($siswa->lebih > 0)
                                            Kelebihan Pembayaran (Kembalian)
                                        @else
                                            Sisa Tagihan
                                        @endif
                                    </td>
                                    <td class="py-1 px-3 text-right font-mono-code font-bold {{ $siswa->kurang > 0 ? 'text-rose-700' : ($siswa->lebih > 0 ? 'text-blue-700' : 'text-slate-700') }}">
                                        Rp {{ number_format(max($siswa->kurang, $siswa->lebih), 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- 5. STEMPEL STATUS & AREA TANDA TANGAN (RATA KIRI) -->
                    <div class="relative z-10 px-4 py-2 grid grid-cols-12 items-end gap-2 bg-slate-8005 text-[10.5px]">
                        <div class="col-span-6 flex flex-col justify-between">
                            <div class="mb-1.5 flex items-center gap-2">
                                <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-500">Status:</span>
                                @if($siswa->status_pembayaran === 'Lunas')
                                    <span class="stamp-badge border-emerald-700 text-emerald-800 bg-emerald-50/90">LUNAS</span>
                                @elseif($siswa->status_pembayaran === 'Lebih')
                                    <span class="stamp-badge border-blue-700 text-blue-800 bg-blue-50/90">LEBIH BAYAR</span>
                                @else
                                    <span class="stamp-badge border-rose-700 text-rose-800 bg-rose-50/90">KURANG</span>
                                @endif
                            </div>

                            <div class="text-left w-44">
                                <div class="text-slate-600">Orang Tua / Wali Siswa,</div>
                                <div class="h-7"></div>
                                <div class="font-semibold text-slate-700 border-b border-dotted border-slate-400 pb-0.5"></div>
                            </div>
                        </div>

                        <div class="col-span-6 flex flex-col items-end">
                            <div class="text-left w-48">
                                <div class="text-slate-600">{{ $setting->kota_tanggal }}</div>
                                <div class="text-slate-700 font-medium">Wali {{ $setting->kelas }},</div>
                                <div class="h-10 relative flex items-center">
                                    @if($siswa->status_pembayaran === 'Lunas')
                                        <img src="{{ asset('images/ttd_ridwan.png') }}?v={{ time() }}"
                                             alt="TTD {{ $setting->wali_kelas }}"
                                             class="h-12 w-auto object-contain -ml-1 select-none pointer-events-none">
                                    @endif
                                </div>
                                <div class="font-extrabold text-slate-900 underline decoration-emerald-800 underline-offset-2">
                                    {{ $setting->wali_kelas }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Bawah -->
                    <div class="relative z-10 bg-gradient-to-br from-[#eaf4f0] via-[#f4f7f6] to-[#e4f0ec] border-t border-slate-200 px-4 py-1 flex items-center justify-between text-[9px] text-slate-400">
                        <span>*Bukti pembayaran sah administrasi raport siswa.</span>
                        <span>Dicetak melalui Sistem Administrasi {{ $setting->nama_madrasah }}</span>
                    </div>
                </div>
            </div>

            @if($idx === 0)
                <div class="cut-line py-0.5 text-center text-[10px] text-slate-400 tracking-widest select-none">
                    ✂ - - - - - - - - - - - - - - - - - - - POTONG DI SINI - - - - - - - - - - - - - - - - - - - ✂
                </div>
            @endif
        @endfor
    </div>
</div>

<script>
    function setMode(mode) {
        const stage = document.getElementById('stage');
        const btnDouble = document.getElementById('btn-2rangkap');
        const btnSingle = document.getElementById('btn-1rangkap');

        if (mode === 'single') {
            stage.classList.add('single-mode');
            btnSingle.className = 'px-3 py-1.5 rounded-lg bg-emerald-600 text-white shadow-sm transition-all duration-200 cursor-pointer';
            btnDouble.className = 'px-3 py-1.5 rounded-lg text-slate-400 hover:text-white transition-all duration-200 cursor-pointer';
        } else {
            stage.classList.remove('single-mode');
            btnDouble.className = 'px-3 py-1.5 rounded-lg bg-emerald-600 text-white shadow-sm transition-all duration-200 cursor-pointer';
            btnSingle.className = 'px-3 py-1.5 rounded-lg text-slate-400 hover:text-white transition-all duration-200 cursor-pointer';
        }
    }

    function toggleStudentDropdown() {
        const menu = document.getElementById('student-dropdown-menu');
        const chevron = document.getElementById('dropdown-chevron');
        const searchInput = document.getElementById('student-search-input');
        const isHidden = menu.classList.contains('hidden');

        if (isHidden) {
            menu.classList.remove('hidden');
            chevron.classList.add('rotate-180');
            setTimeout(() => searchInput.focus(), 50);
        } else {
            menu.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    }

    function filterStudentList(keyword) {
        const term = keyword.toLowerCase().trim();
        document.querySelectorAll('.student-option').forEach(el => {
            const name = el.getAttribute('data-name') || '';
            el.style.display = name.includes(term) ? 'flex' : 'none';
        });
    }

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('student-dropdown-wrapper');
        const menu = document.getElementById('student-dropdown-menu');
        const chevron = document.getElementById('dropdown-chevron');
        if (wrapper && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    });
    async function downloadNota(format) {
        const target = document.getElementById('nota-capture-area');
        const btn = document.getElementById(format === 'pdf' ? 'btn-download-pdf' : 'btn-download-png');
        const originalHtml = btn.innerHTML;
        const namaSiswa = @json(preg_replace('/[^A-Za-z0-9\-]/', '_', $siswa->nama_siswa));
        const fileName = `Nota_Pembayaran_${namaSiswa}`;

        try {
            btn.disabled = true;
            btn.innerHTML = `<span class="animate-pulse">Memproses...</span>`;

            const canvas = await html2canvas(target, {
                scale: 3,
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false
            });

            if (format === 'png') {
                const link = document.createElement('a');
                link.download = `${fileName}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            } else {
                const { jsPDF } = window.jspdf;
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });

                const pageWidth = pdf.internal.pageSize.getWidth();
                const imgWidth = 175;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                const marginX = (pageWidth - imgWidth) / 2;

                pdf.addImage(imgData, 'PNG', marginX, 12, imgWidth, imgHeight, undefined, 'FAST');
                pdf.save(`${fileName}.pdf`);
            }
        } catch (err) {
            alert('Gagal mengunduh nota: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }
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