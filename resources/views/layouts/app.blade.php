<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Perpustakaan') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans">
        @auth
            <div class="sidebar" x-data="{ sidebarOpen: false }">
                <div class="flex h-full flex-col">
                    <div class="flex h-14 items-center border-b border-white/10 px-4">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                            <x-application-logo class="h-7 w-7 fill-current text-primary" />
                            <span class="text-[15px] font-bold text-white">Perpustakaan</span>
                        </a>
                    </div>

                    <nav class="flex-1 overflow-y-auto py-3">
                        <div class="px-4 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/40">Menu</div>

                        <a href="{{ route('dashboard') }}"
                           class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                            <x-icon-dashboard class="h-4 w-4" />
                            Dashboard
                        </a>

                        <div class="px-4 mt-4 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/40">Master Data</div>

                        <a href="{{ route('categories.index') }}"
                           class="sidebar-link {{ request()->routeIs('categories.*') ? 'sidebar-link-active' : '' }}">
                            <x-icon-category class="h-4 w-4" />
                            Kategori Buku
                        </a>

                        <a href="{{ route('books.index') }}"
                           class="sidebar-link {{ request()->routeIs('books.*') ? 'sidebar-link-active' : '' }}">
                            <x-icon-book class="h-4 w-4" />
                            Buku
                        </a>

                        <a href="{{ route('members.index') }}"
                           class="sidebar-link {{ request()->routeIs('members.*') ? 'sidebar-link-active' : '' }}">
                            <x-icon-member class="h-4 w-4" />
                            Anggota
                        </a>

                        <div class="px-4 mt-4 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/40">Transaksi</div>

                        <a href="{{ route('borrowings.index') }}"
                           class="sidebar-link {{ request()->routeIs('borrowings.*') ? 'sidebar-link-active' : '' }}">
                            <x-icon-borrowing class="h-4 w-4" />
                            Peminjaman
                        </a>

                        <div class="px-4 mt-4 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/40">Lainnya</div>

                        <a href="{{ route('reports.index') }}"
                           class="sidebar-link {{ request()->routeIs('reports.*') ? 'sidebar-link-active' : '' }}">
                            <x-icon-report class="h-4 w-4" />
                            Laporan
                        </a>
                    </nav>

                    <div class="border-t border-white/10 p-4">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="sidebar-link w-full">
                                <x-icon-logout class="h-4 w-4" />
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="main-content">
                <header class="topbar">
                    <div class="breadcrumb">
                        @if(isset($breadcrumbs))
                            @foreach($breadcrumbs as $index => $breadcrumb)
                                @if($index > 0)
                                    <span class="breadcrumb-separator">/</span>
                                @endif
                                @if(isset($breadcrumb['url']))
                                    <a href="{{ $breadcrumb['url'] }}" class="breadcrumb-link">{{ $breadcrumb['label'] }}</a>
                                @else
                                    <span class="breadcrumb-current">{{ $breadcrumb['label'] }}</span>
                                @endif
                            @endforeach
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-[13px] text-white/70">{{ Auth::user()->name }}</span>
                    </div>
                </header>

                <main class="p-5">
                    @if(session('success'))
                        <x-flash-success :message="session('success')" />
                    @endif

                    @if(session('error'))
                        <x-flash-error :message="session('error')" />
                    @endif

                    {{ $slot }}
                </main>
            </div>
        @else
            {{ $slot }}
        @endauth
    </body>
</html>
