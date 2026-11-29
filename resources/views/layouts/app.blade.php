<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Talentopia — Digital Hub & Agency Resmi Komunitas Skylabyu')</title>
    <meta name="description" content="@yield('meta_description', 'Talentopia adalah platform Digital Hub & Agency resmi Komunitas Skylabyu: jasa akademik & IT, joki game aman, bootcamp Riau, dan kemitraan SMK.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800 font-sans antialiased selection:bg-blue-600 selection:text-white">

    {{-- Sticky Top Navbar --}}
    <header
        x-data="{ mobileOpen: false }"
        class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/85 backdrop-blur-md"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-sm shadow-blue-600/25 transition group-hover:scale-105">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 10.5 6.75l4.5 4.5L20.25 6m0 0h-4.5m4.5 0v4.5M4.5 19.5h15" />
                        </svg>
                    </span>
                    <div class="flex flex-col leading-none">
                        <span class="font-heading text-lg font-extrabold tracking-tight bg-gradient-to-r from-blue-700 via-blue-600 to-sky-500 bg-clip-text text-transparent">
                            TALENTOPIA
                        </span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                            x Skylabyu Riau
                        </span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                @php
                    $navLinks = [
                        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
                        ['label' => 'Agency', 'route' => 'agency.index', 'active' => 'agency.*'],
                        ['label' => 'Arena', 'route' => 'arena.index', 'active' => 'arena.*'],
                        ['label' => 'Academy', 'route' => 'academy.index', 'active' => 'academy.*'],
                        ['label' => 'Partner SMK', 'route' => 'partner.index', 'active' => 'partner*'],
                        ['label' => 'Skylabyu', 'route' => 'skylabyu.index', 'active' => 'skylabyu.*'],
                    ];
                @endphp

                <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                    @foreach ($navLinks as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            @class([
                                'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                'bg-blue-50 text-blue-700 font-semibold' => request()->routeIs($link['active']),
                                'text-slate-600 hover:bg-slate-50 hover:text-blue-600' => ! request()->routeIs($link['active']),
                            ])
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Desktop Right Action Buttons --}}
                <div class="hidden lg:flex items-center gap-3 shrink-0">
                    <a
                        href="{{ route('track.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-blue-600/30 bg-white px-4 py-2 text-sm font-semibold text-blue-600 shadow-xs transition hover:border-blue-600 hover:bg-blue-50"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        Lacak Pesanan
                    </a>

                    @guest
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700"
                        >
                            Masuk / Dashboard
                        </a>
                    @else
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button
                                type="button"
                                @click="open = !open"
                                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700"
                            >
                                <span>Dashboard</span>
                                <span class="rounded-md bg-white/20 px-1.5 py-0.5 text-[10px] uppercase tracking-wider">
                                    {{ auth()->user()->role }}
                                </span>
                                <svg class="h-4 w-4 opacity-80" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                x-cloak
                                x-show="open"
                                x-transition.origin.top.right
                                class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10"
                            >
                                <div class="border-b border-slate-100 px-3 py-2">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                                </div>
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="mt-1 flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    Buka Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>

                {{-- Mobile Menu Toggle --}}
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-50 hover:text-blue-600 lg:hidden"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-cloak x-show="mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div
            x-cloak
            x-show="mobileOpen"
            x-transition
            class="border-t border-slate-200 bg-white px-4 pb-5 pt-3 lg:hidden"
        >
            <nav class="space-y-1">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        @class([
                            'block rounded-xl px-3 py-2.5 text-sm font-medium',
                            'bg-blue-50 text-blue-700 font-semibold' => request()->routeIs($link['active']),
                            'text-slate-700 hover:bg-slate-50 hover:text-blue-600' => ! request()->routeIs($link['active']),
                        ])
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-slate-100 pt-4">
                <a
                    href="{{ route('track.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-600/30 bg-white px-4 py-2.5 text-sm font-semibold text-blue-600 hover:bg-blue-50"
                >
                    Lacak Pesanan
                </a>

                @guest
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Masuk / Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Dashboard ({{ strtoupper(auth()->user()->role) }})
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-100"
                        >
                            Keluar
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    {{-- Flash Alerts --}}
    @if (session('success') || session('error'))
        <div class="mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-800">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Modern Dark-Blue Footer --}}
    <footer class="relative overflow-hidden bg-[#0F172A] text-slate-300">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/50 to-transparent"></div>
        <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-blue-900/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
                {{-- Brand & Community Info --}}
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 10.5 6.75l4.5 4.5L20.25 6m0 0h-4.5m4.5 0v4.5M4.5 19.5h15" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-heading text-lg font-extrabold tracking-tight text-white">TALENTOPIA</p>
                            <p class="text-xs font-medium text-sky-400">Digital Hub & Agency Resmi Komunitas Skylabyu (Riau)</p>
                        </div>
                    </div>

                    <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">
                        Menghubungkan talenta digital &amp; esports terverifikasi dari Komunitas Skylabyu Riau dengan kebutuhan industri, pelajar, mahasiswa, hingga kemitraan SMK melalui sistem escrow yang aman dan Quality Control ketat.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a
                            href="https://wa.me/6281275001001?text=Halo%20Admin%20Talentopia%2C%20saya%20ingin%20konsultasi%20layanan."
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-500"
                        >
                            <svg class="h-4 w-4 text-sky-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                            Narahubung WhatsApp Resmi
                        </a>
                        <span class="rounded-xl border border-slate-700/80 bg-slate-800/60 px-3 py-2 text-xs text-slate-300">
                            Pekanbaru, Riau • Indonesia
                        </span>
                    </div>
                </div>

                {{-- 4 Pilar Links --}}
                <div>
                    <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-white">4 Pilar Ekosistem</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('agency.index') }}" class="text-slate-400 transition hover:text-sky-400">
                                Talentopia Agency
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('arena.index') }}" class="text-slate-400 transition hover:text-sky-400">
                                Talentopia Arena
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('academy.index') }}" class="text-slate-400 transition hover:text-sky-400">
                                Talentopia Academy (Riau)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('partner.index') }}" class="text-slate-400 transition hover:text-sky-400">
                                B2B Partner SMK (Riau)
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Platform Links --}}
                <div>
                    <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-white">Platform &amp; Komunitas</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="text-slate-400 transition hover:text-sky-400">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('skylabyu.index') }}" class="text-slate-400 transition hover:text-sky-400">
                                Tentang Komunitas Skylabyu
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('track.index') }}" class="text-slate-400 transition hover:text-sky-400">
                                Lacak Pesanan Real-Time
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="text-slate-400 transition hover:text-sky-400">
                                Masuk / Daftar Akun
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-800 pt-8 text-xs text-slate-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} Talentopia &times; Komunitas Skylabyu Riau. Seluruh hak cipta dilindungi.</p>
                <p class="text-slate-400">Escrow Protected &bull; QC Verified &bull; AES-256 Encrypted</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
