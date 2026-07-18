<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Sistem Informasi Perpustakaan</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-canvas-subdued font-sans antialiased">
        <nav class="fixed top-0 right-0 left-0 z-50 border-b border-border bg-nav-bg">
            <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-5">
                <div class="flex items-center gap-2">
                    <svg class="h-7 w-7 fill-current text-primary" viewBox="0 0 316 316" xmlns="http://www.w3.org/2000/svg">
                        <path d="M305.8 81.125C305.77 80.995 305.69 80.885 305.65 80.755C305.56 80.525 305.49 80.285 305.37 80.075C305.29 79.935 305.17 79.815 305.07 79.685C304.94 79.515 304.83 79.325 304.68 79.175C304.55 79.045 304.39 78.955 304.25 78.845C304.09 78.715 303.95 78.575 303.77 78.475L251.32 48.275C249.97 47.495 248.31 47.495 246.96 48.275L194.51 78.475C194.33 78.575 194.19 78.725 194.03 78.845C193.89 78.955 193.73 79.045 193.6 79.175C193.45 79.325 193.34 79.515 193.21 79.685C193.11 79.815 192.99 79.935 192.91 80.075C192.79 80.285 192.71 80.525 192.63 80.755C192.58 80.875 192.51 80.995 192.48 81.125C192.38 81.495 192.33 81.875 192.33 82.265V139.625L148.62 164.795V52.575C148.62 52.185 148.57 51.805 148.47 51.435C148.44 51.305 148.36 51.195 148.32 51.065C148.23 50.835 148.16 50.595 148.04 50.385C147.96 50.245 147.84 50.125 147.74 49.995C147.61 49.825 147.5 49.635 147.35 49.485C147.22 49.355 147.06 49.265 146.92 49.155C146.76 49.025 146.62 48.885 146.44 48.785L93.99 18.585C92.64 17.805 90.98 17.805 89.63 18.585L37.18 48.785C37 48.885 36.86 49.035 36.7 49.155C36.56 49.265 36.4 49.355 36.27 49.485C36.12 49.635 36.01 49.825 35.88 49.995C35.78 50.125 35.66 50.245 35.58 50.385C35.46 50.595 35.38 50.835 35.3 51.065C35.25 51.185 35.18 51.305 35.15 51.435C35.05 51.805 35 52.185 35 52.575V232.235C35 233.795 35.84 235.245 37.19 236.025L142.1 296.425C142.33 296.555 142.58 296.635 142.82 296.725C142.93 296.765 143.04 296.835 143.16 296.865C143.53 296.965 143.9 297.015 144.28 297.015C144.66 297.015 145.03 296.965 145.4 296.865C145.5 296.835 145.59 296.775 145.69 296.745C145.95 296.655 146.21 296.565 146.45 296.435L251.36 236.035C252.72 235.255 253.55 233.815 253.55 232.245V174.885L303.81 145.945C305.17 145.165 306 143.725 306 142.155V82.265C305.95 81.875 305.89 81.495 305.8 81.125Z"/>
                    </svg>
                    <span class="text-[15px] font-bold text-white">Sistem Perpustakaan</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="rounded-[4px] px-4 py-2 text-[13px] font-bold text-white/80 transition-colors hover:text-white">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="rounded-[4px] bg-primary px-4 py-2 text-[13px] font-bold text-on-primary transition-colors hover:bg-primary-hover">
                        Daftar
                    </a>
                </div>
            </div>
        </nav>

        <section class="flex min-h-screen items-center justify-center pt-14">
            <div class="mx-auto max-w-4xl px-5 py-20 text-center">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/5 px-4 py-1.5 text-[12px] font-bold text-primary">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-primary"></span>
                    Sistem Informasi Perpustakaan
                </div>

                <h1 class="text-[36px] font-bold leading-tight text-ink lg:text-[48px]">
                    Kelola Perpustakaan
                    <span class="text-primary">Lebih Mudah</span>
                </h1>

                <p class="mx-auto mt-5 max-w-2xl text-[15px] leading-relaxed text-ink-muted">
                    Platform modern untuk mengelola koleksi buku, data anggota, serta transaksi peminjaman dan pengembalian. Terintegrasi, cepat, dan mudah digunakan.
                </p>

                <div class="mt-8 flex items-center justify-center gap-3">
                    <a href="{{ route('login') }}" class="btn-primary px-6 py-3 text-[14px]">
                        Mulai Sekarang
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="btn-secondary px-6 py-3 text-[14px]">
                        Lihat Demo
                    </a>
                </div>

                <div class="mt-16 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    <div class="stat-card text-left">
                        <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-[4px] bg-primary/10">
                            <svg class="h-5 w-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
                        </div>
                        <h3 class="text-[15px] font-bold text-ink">Manajemen Buku</h3>
                        <p class="mt-1 text-[12px] text-ink-subdued">Kelola koleksi buku lengkap dengan kategori dan stok</p>
                    </div>

                    <div class="stat-card text-left">
                        <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-[4px] bg-status-running/10">
                            <svg class="h-5 w-5 text-status-running" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <h3 class="text-[15px] font-bold text-ink">Data Anggota</h3>
                        <p class="mt-1 text-[12px] text-ink-subdued">Database anggota perpustakaan yang terorganisir</p>
                    </div>

                    <div class="stat-card text-left">
                        <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-[4px] bg-status-provisioning/10">
                            <svg class="h-5 w-5 text-status-provisioning" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                        </div>
                        <h3 class="text-[15px] font-bold text-ink">Peminjaman</h3>
                        <p class="mt-1 text-[12px] text-ink-subdued">Catat dan lacak peminjaman buku secara otomatis</p>
                    </div>

                    <div class="stat-card text-left">
                        <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-[4px] bg-status-pending/10">
                            <svg class="h-5 w-5 text-status-pending" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        </div>
                        <h3 class="text-[15px] font-bold text-ink">Laporan</h3>
                        <p class="mt-1 text-[12px] text-ink-subdued">Laporan lengkap dengan filter, export CSV, dan cetak</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-border bg-surface-1 py-6">
            <div class="mx-auto max-w-6xl px-5 text-center text-[12px] text-ink-subdued">
                Sistem Informasi Perpustakaan &mdash; Dibangun dengan Laravel
            </div>
        </footer>
    </body>
</html>
