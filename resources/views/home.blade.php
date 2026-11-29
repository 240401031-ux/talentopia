@extends('layouts.app')

@section('title', 'Talentopia — Tempat Skill Bertemu Industri & Cuan | Komunitas Skylabyu')

@section('content')
{{-- 1. HERO SECTION --}}
<section class="relative overflow-hidden bg-white pb-20 pt-12 sm:pb-28 sm:pt-20">
    {{-- Subtle Blue & Sky Decorative Glows --}}
    <div class="pointer-events-none absolute -top-32 right-0 h-[420px] w-[420px] rounded-full bg-blue-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-sky-100/70 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">
            {{-- Hero Copy --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-blue-50/90 px-3.5 py-1.5 text-xs font-semibold text-blue-700 shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-sky-400 ring-4 ring-sky-400/25"></span>
                    Digital Hub &amp; Agency Resmi Komunitas Skylabyu Riau
                </div>

                <h1 class="mt-6 font-heading text-4xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:text-5xl lg:text-[3.4rem]">
                    Tempat Skill Bertemu
                    <span class="bg-gradient-to-r from-blue-600 via-blue-700 to-sky-500 bg-clip-text text-transparent">
                        Industri &amp; Cuan
                    </span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    Ekosistem terpadu Komunitas Skylabyu yang menghadirkan layanan
                    <strong class="font-semibold text-slate-800">Agency</strong> (joki tugas, web &amp; desain),
                    <strong class="font-semibold text-slate-800">Arena</strong> (push rank game aman),
                    <strong class="font-semibold text-slate-800">Academy</strong> (bootcamp &amp; hackathon Riau), serta kemitraan
                    <strong class="font-semibold text-slate-800">B2B Partner SMK</strong>.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a
                        href="#pilar-ekosistem"
                        class="inline-flex items-center gap-2 rounded-2xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:bg-blue-700"
                    >
                        <span>Pesan Jasa &amp; Joki</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('skylabyu.index') }}"
                        class="inline-flex items-center gap-2 rounded-2xl border border-blue-200 bg-white px-6 py-3.5 text-sm font-semibold text-blue-700 shadow-xs transition hover:border-blue-400 hover:bg-blue-50/70"
                    >
                        <span>Jelajahi Skylabyu</span>
                    </a>
                </div>

                {{-- Trust Micro Indicators --}}
                <div class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-slate-100 pt-6 text-xs font-medium text-slate-500 sm:text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <span>Escrow Proteksi Dana</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span>Kredensial Terenkripsi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                        <span>Lacak Progres Real-Time</span>
                    </div>
                </div>
            </div>

            {{-- Floating Blue-White Stats Card Visual --}}
            <div class="relative lg:col-span-5">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    {{-- Main Card --}}
                    <div class="rounded-3xl border border-blue-100 bg-gradient-to-b from-white to-blue-50/40 p-6 shadow-2xl shadow-blue-900/10 sm:p-7">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Talentopia Live Hub</p>
                                <p class="mt-0.5 font-heading text-lg font-bold text-slate-900">Ringkasan Ekosistem</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-400/30">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                Sistem Aktif
                            </span>
                        </div>

                        {{-- Stats Grid --}}
                        <div class="mt-5 grid grid-cols-3 gap-3">
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 text-center shadow-xs">
                                <p class="font-heading text-2xl font-extrabold text-blue-600">{{ max($stats['services_count'], 10) }}+</p>
                                <p class="mt-1 text-[11px] font-medium text-slate-500">Katalog Layanan</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 text-center shadow-xs">
                                <p class="font-heading text-2xl font-extrabold text-slate-900">4</p>
                                <p class="mt-1 text-[11px] font-medium text-slate-500">Pilar Utama</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 text-center shadow-xs">
                                <p class="font-heading text-2xl font-extrabold text-sky-500">{{ max($stats['courses_count'], 3) }}</p>
                                <p class="mt-1 text-[11px] font-medium text-slate-500">Program Riau</p>
                            </div>
                        </div>

                        {{-- Live Order Tracking Preview --}}
                        <div class="mt-5 rounded-2xl border border-blue-100 bg-white p-4 shadow-xs">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-mono font-semibold text-slate-700">TLP-AGY-2026001</span>
                                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-semibold text-blue-700">In Progress</span>
                            </div>
                            <p class="mt-2 text-sm font-semibold text-slate-900">Pembuatan Website Custom &bull; Express</p>
                            <div class="mt-3">
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span>Ditangani oleh <strong class="text-slate-700">DevCraft #04</strong></span>
                                    <span class="font-semibold text-blue-600">65%</span>
                                </div>
                                <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-blue-600 to-sky-400"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Escrow Guarantee Strip --}}
                        <div class="mt-4 flex items-center justify-between rounded-2xl bg-blue-600 px-4 py-3 text-white">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-sky-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <div class="text-xs">
                                    <p class="font-semibold">Garansi QC Skylabyu</p>
                                    <p class="text-blue-100">Dana aman di escrow hingga lolos review</p>
                                </div>
                            </div>
                            <a href="{{ route('track.index') }}" class="rounded-lg bg-white/15 px-2.5 py-1 text-xs font-semibold hover:bg-white/25">
                                Cek
                            </a>
                        </div>
                    </div>

                    {{-- Floating Mini Badge Top-Right --}}
                    <div class="animate-float-slow absolute -right-3 -top-4 hidden rounded-2xl border border-blue-100 bg-white px-4 py-2.5 shadow-lg shadow-blue-950/10 sm:flex sm:items-center sm:gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4h8Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-900">Privasi Aman</p>
                            <p class="text-[11px] text-slate-500">AES-256 &amp; Alias Talent</p>
                        </div>
                    </div>

                    {{-- Floating Mini Badge Bottom-Left --}}
                    <div class="animate-float-slow absolute -bottom-4 -left-3 hidden rounded-2xl border border-sky-100 bg-white px-4 py-2.5 shadow-lg shadow-blue-950/10 sm:flex sm:items-center sm:gap-2.5" style="animation-delay: 1.5s;">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-900">Berbasis di Riau</p>
                            <p class="text-[11px] text-slate-500">Jangkauan Nasional</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. SECTION 4 PILAR EKOSISTEM --}}
<section id="pilar-ekosistem" class="border-y border-slate-200/70 bg-[#F8FAFC] py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex items-center rounded-full bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                4 Pilar Ekosistem Talentopia
            </span>
            <h2 class="mt-4 font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Satu Platform, Empat Solusi Terintegrasi
            </h2>
            <p class="mt-3 text-base text-slate-600">
                Pilih layanan sesuai kebutuhan Anda — dari skala nasional hingga program pemberdayaan talenta digital lokal di Provinsi Riau.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            {{-- Pilar 1: Agency --}}
            <a href="{{ route('agency.index') }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-300 hover:-translate-y-1.5 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-900/5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-sky-50 px-3 py-1 text-[11px] font-bold text-sky-700 ring-1 ring-inset ring-sky-400/30">
                            Universal
                        </span>
                    </div>

                    <h3 class="mt-5 font-heading text-xl font-bold text-slate-900 group-hover:text-blue-600">
                        Talentopia Agency
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Joki tugas akademik (makalah, PPT, coding), pembuatan website custom, dan desain UI/UX profesional.
                    </p>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-semibold text-blue-600">
                    <span>Joki Tugas, Web &amp; Desain</span>
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>

            {{-- Pilar 2: Arena --}}
            <a href="{{ route('arena.index') }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-300 hover:-translate-y-1.5 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-900/5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 0 1-.657.643 48.39 48.39 0 0 1-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 0 1-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 0 0-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 0 1-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 0 0 .657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 0 1-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 0 0 5.427-.63 48.05 48.05 0 0 0 .582-4.717.532.532 0 0 0-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 0 0 .658-.663 48.422 48.422 0 0 0-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 0 1-.61-.58v0Z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-sky-50 px-3 py-1 text-[11px] font-bold text-sky-700 ring-1 ring-inset ring-sky-400/30">
                            Universal
                        </span>
                    </div>

                    <h3 class="mt-5 font-heading text-xl font-bold text-slate-900 group-hover:text-blue-600">
                        Talentopia Arena
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Push rank Mobile Legends, Honor of Kings, Valorant, Dota 2 &amp; Genshin Impact dengan booster terverifikasi.
                    </p>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-semibold text-blue-600">
                    <span>Joki Game MOBA &amp; PC</span>
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>

            {{-- Pilar 3: Academy --}}
            <a href="{{ route('academy.index') }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-300 hover:-translate-y-1.5 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-900/5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                            Fokus Riau
                        </span>
                    </div>

                    <h3 class="mt-5 font-heading text-xl font-bold text-slate-900 group-hover:text-blue-600">
                        Talentopia Academy
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Bootcamp intensif, webinar karier tech, dan hackathon daerah bersama mentor alumni Skylabyu Riau.
                    </p>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-semibold text-blue-600">
                    <span>Bootcamp &amp; Hackathon</span>
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>

            {{-- Pilar 4: B2B Partner SMK --}}
            <a href="{{ route('partner.index') }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-300 hover:-translate-y-1.5 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-900/5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                            Fokus Riau
                        </span>
                    </div>

                    <h3 class="mt-5 font-heading text-xl font-bold text-slate-900 group-hover:text-blue-600">
                        B2B Partner SMK
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Program Guru Tamu, Workshop UKK, penyelarasan kurikulum industri, dan penyaluran PKL SMK se-Riau.
                    </p>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-semibold text-blue-600">
                    <span>Link &amp; Match Sekolah</span>
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- 3. SECTION KEUNGGULAN (WHY TALENTOPIA) --}}
<section class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-end gap-6 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center rounded-full bg-sky-50 px-3.5 py-1 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-400/30">
                    Kenapa Memilih Talentopia?
                </span>
                <h2 class="mt-4 font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Standar Keamanan &amp; Kualitas Level Agensi Profesional
                </h2>
            </div>
            <p class="text-base text-slate-600 lg:col-span-5">
                Kami menyingkirkan risiko transaksi informal dengan mekanisme escrow, kurasi talent internal, serta pelacakan progres yang transparan.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 transition hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-sm shadow-blue-600/25">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </span>
                <h3 class="mt-5 font-heading text-lg font-bold text-slate-900">Sistem Escrow Aman</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pembayaran ditahan di rekening resmi Talentopia dan baru diteruskan ke worker/booster setelah hasil dinyatakan selesai.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 transition hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-sm shadow-blue-600/25">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                </span>
                <h3 class="mt-5 font-heading text-lg font-bold text-slate-900">Quality Control Skylabyu</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Tim QC Komunitas Skylabyu memeriksa setiap kode, dokumen, desain, hingga hasil match sebelum dikirim ke klien.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 transition hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-sm shadow-blue-600/25">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </span>
                <h3 class="mt-5 font-heading text-lg font-bold text-slate-900">Privasi Data Terenkripsi</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Kredensial game dienkripsi penuh di database dan identitas talent menggunakan alias demi keamanan kedua pihak.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 transition hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-sm shadow-blue-600/25">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                    </svg>
                </span>
                <h3 class="mt-5 font-heading text-lg font-bold text-slate-900">Lacak Progres Real-Time</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pantau status order, catatan pengerjaan, dan bukti screenshot progres kapan saja lewat halaman tracking invoice.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- 4. SECTION HIGHLIGHT SKYLABYU --}}
<section class="border-t border-slate-200/70 bg-[#EFF6FF]/60 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="inline-flex items-center rounded-full bg-white px-3.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                    Didukung Komunitas Skylabyu
                </span>
                <h2 class="mt-4 font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Portofolio &amp; Mentor Pilihan Skylabyu
                </h2>
                <p class="mt-2 max-w-2xl text-base text-slate-600">
                    Setiap proyek dan pelatihan digawangi praktisi, alumni berprestasi, dan kreator teknologi dari komunitas Skylabyu Riau.
                </p>
            </div>

            <a
                href="{{ route('skylabyu.index') }}"
                class="inline-flex shrink-0 items-center gap-2 rounded-2xl border border-blue-600/25 bg-white px-5 py-3 text-sm font-semibold text-blue-700 shadow-xs transition hover:border-blue-600 hover:bg-blue-50"
            >
                <span>Kenali Komunitas Skylabyu</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            @forelse ($highlights as $item)
                <article class="flex flex-col justify-between rounded-3xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-950/5">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span @class([
                                'rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider',
                                'bg-blue-50 text-blue-700' => $item->section_type === 'portfolio',
                                'bg-sky-50 text-sky-700' => $item->section_type === 'mentor',
                                'bg-slate-100 text-slate-700' => $item->section_type === 'event',
                            ])>
                                {{ $item->section_type === 'portfolio' ? 'Portofolio Proyek' : ($item->section_type === 'mentor' ? 'Mentor Alumni' : 'Agenda Komunitas') }}
                            </span>

                            @if ($item->is_featured)
                                <span class="text-xs font-semibold text-sky-600">Unggulan</span>
                            @endif
                        </div>

                        <h3 class="mt-4 font-heading text-lg font-bold text-slate-900">
                            {{ $item->title }}
                        </h3>

                        @if ($item->subtitle)
                            <p class="mt-1 text-xs font-semibold text-blue-600">
                                {{ $item->subtitle }}
                            </p>
                        @endif

                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ \Illuminate\Support\Str::limit($item->description, 150) }}
                        </p>
                    </div>

                    @if ($item->external_link)
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <a
                                href="{{ $item->external_link }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700"
                            >
                                <span>Lihat Detail</span>
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="col-span-3 rounded-3xl border border-dashed border-blue-200 bg-white p-10 text-center text-sm text-slate-500">
                    Data profil Komunitas Skylabyu sedang disiapkan. Kunjungi halaman Skylabyu untuk info lengkap.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 5. SECTION CTA BAWAH --}}
<section class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-600 via-blue-700 to-[#0F172A] px-6 py-12 text-white shadow-2xl shadow-blue-900/20 sm:px-12 sm:py-16">
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-sky-400/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 left-10 h-56 w-56 rounded-full bg-blue-400/20 blur-3xl"></div>

            <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-sky-200 backdrop-blur-xs">
                        Siap Eksekusi Hari Ini
                    </span>
                    <h2 class="mt-4 font-heading text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Butuh Jasa Digital, Joki Rank Aman, atau Program SMK?
                    </h2>
                    <p class="mt-3 text-base leading-relaxed text-blue-100">
                        Mulai order dengan perlindungan escrow atau konsultasikan kebutuhan proyek maupun kemitraan sekolah Anda langsung bersama tim Talentopia &amp; Skylabyu.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3.5 shrink-0">
                    <a
                        href="{{ route('agency.index') }}"
                        class="inline-flex items-center gap-2 rounded-2xl bg-white px-6 py-3.5 text-sm font-bold text-blue-700 shadow-lg transition hover:bg-blue-50"
                    >
                        <span>Order Sekarang</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a
                        href="https://wa.me/6281275001001?text=Halo%20Admin%20Talentopia%2C%20saya%20ingin%20order%20atau%20konsultasi."
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-2xl border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/20"
                    >
                        <svg class="h-4 w-4 text-sky-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                        <span>Hubungi WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
