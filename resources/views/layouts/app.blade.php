<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administrasi Raport - MIS Darussalam')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50/85 via-slate-100/90 to-teal-50/85 text-slate-800 antialiased">
    @yield('content')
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
