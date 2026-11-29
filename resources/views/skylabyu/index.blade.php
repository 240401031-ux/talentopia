@extends('layouts.app')

@section('title', 'Komunitas Skylabyu — Trust Center, Portofolio & Mentor Riau')

@section('content')
{{-- 1. HERO TRUST CENTER --}}
<section class="relative overflow-hidden bg-gradient-to-b from-blue-50/70 via-white to-white pb-16 pt-14 sm:pb-20 sm:pt-20">
    <div class="pointer-events-none absolute -top-24 right-0 h-80 w-80 rounded-full bg-blue-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute left-0 top-24 h-64 w-64 rounded-full bg-sky-100/60 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-blue-700 shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    Trust Center &amp; Jantung Kualitas Talentopia
                </span>

                <h1 class="mt-5 font-heading text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                    Komunitas <span class="text-blue-600">Skylabyu</span>:
                    Pengkaderan Talenta &amp; Pusat Quality Control
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    Lahir dan berkembang dari ekosistem kampus <strong class="font-semibold text-slate-800">UMRI (Universitas Muhammadiyah Riau)</strong> dan komunitas teknologi Riau, Skylabyu menjadi tulang punggung kurasi mentor, penjaminan mutu (QC), dan inkubasi talenta digital di balik setiap layanan Talentopia.
                </p>

                <div class="mt-7 flex flex-wrap gap-3.5">
                    <a href="#portofolio" class="rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700">
                        Lihat Portofolio Karya
                    </a>
                    <a href="#mentor" class="rounded-2xl border border-blue-200 bg-white px-5 py-3 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                        Kenali Mentor Alumni
                    </a>
                </div>
            </div>

            {{-- Trust Center Pillar Card --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-blue-100 bg-white p-7 shadow-xl shadow-blue-950/5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Peran Strategis</p>
                            <h2 class="font-heading text-lg font-bold text-slate-900">UMRI &amp; Ekosistem Riau</h2>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">1</span>
                            <div>
                                <dt class="font-semibold text-slate-900">Pusat Quality Control (QC)</dt>
                                <dd class="text-slate-600">Review teknis kode, karya tulis, desain, hingga audit kelayakan booster Arena sebelum order diserahkan.</dd>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">2</span>
                            <div>
                                <dt class="font-semibold text-slate-900">Pengkaderan Talenta UMRI &amp; Riau</dt>
                                <dd class="text-slate-600">Membina mahasiswa &amp; pelajar SMK Riau melalui mentoring berjenjang dari tingkat junior hingga siap industri.</dd>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">3</span>
                            <div>
                                <dt class="font-semibold text-slate-900">Dana Kas &amp; Keberlanjutan Komunitas</dt>
                                <dd class="text-slate-600">Sebagian community fee dari setiap transaksi mendukung workshop gratis, riset, dan event teknologi lokal Riau.</dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Visi & Misi --}}
        <div class="mt-14 grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xs">
                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-blue-700">Visi Skylabyu</span>
                <p class="mt-3 font-heading text-lg font-bold leading-snug text-slate-900">
                    Menjadi komunitas penggerak talenta digital dan kreator teknologi terdepan dari Riau yang berdaya saing nasional dengan standar kualitas profesional.
                </p>
            </div>
            <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xs">
                <span class="inline-flex rounded-full bg-sky-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-sky-700">Misi Utama</span>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600"></span>
                        <span>Menyelenggarakan kaderisasi berbasis proyek nyata di lingkungan kampus UMRI &amp; SMK mitra Riau.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600"></span>
                        <span>Menjaga integritas dan kepuasan klien Talentopia melalui mekanisme Quality Control berlapis.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600"></span>
                        <span>Menghubungkan alumni berpengalaman dengan talenta muda melalui mentoring dan hackathon daerah.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 2. GALERI PORTOFOLIO KARYA (FILTER ALPINE.JS) --}}
<section id="portofolio" class="border-y border-slate-200/70 bg-[#F8FAFC] py-20" x-data="{ activeCategory: 'Semua' }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                    Galeri Portofolio Karya
                </span>
                <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-slate-900">
                    Rekam Jejak Proyek Komunitas Skylabyu
                </h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                    Karya nyata yang dibangun oleh talent dan alumni Skylabyu untuk sekolah, UMKM, maupun turnamen komunitas.
                </p>
            </div>

            {{-- Filter Buttons --}}
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="activeCategory = 'Semua'"
                    :class="activeCategory === 'Semua' ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300 hover:text-blue-600'"
                    class="rounded-xl px-4 py-2 text-xs font-semibold transition"
                >
                    Semua
                </button>
                @foreach ($portfolioCategories as $category)
                    <button
                        type="button"
                        @click="activeCategory = @js($category)"
                        :class="activeCategory === @js($category) ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300 hover:text-blue-600'"
                        class="rounded-xl px-4 py-2 text-xs font-semibold transition"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            @forelse ($portfolios as $portfolio)
                <article
                    x-show="activeCategory === 'Semua' || activeCategory === @js($portfolio->filter_category)"
                    x-transition
                    class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xs transition hover:border-blue-300 hover:shadow-lg hover:shadow-blue-950/5"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ $portfolio->filter_category }}
                            </span>
                            @if ($portfolio->is_featured)
                                <span class="rounded-full bg-sky-50 px-3 py-1 text-[11px] font-bold text-sky-700">
                                    Proyek Unggulan
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-4 font-heading text-xl font-bold text-slate-900">
                            {{ $portfolio->title }}
                        </h3>
                        @if ($portfolio->subtitle)
                            <p class="mt-1 text-xs font-semibold text-blue-600">{{ $portfolio->subtitle }}</p>
                        @endif
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ $portfolio->description }}
                        </p>
                    </div>

                    @if ($portfolio->external_link)
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a
                                href="{{ $portfolio->external_link }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700"
                            >
                                <span>Lihat Dokumentasi / Repositori</span>
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="col-span-2 rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                    Belum ada portofolio yang ditampilkan.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 3. DAFTAR MENTOR & ALUMNI TERNAMA --}}
<section id="mentor" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="inline-flex items-center rounded-full bg-sky-50 px-3.5 py-1 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-400/30">
                Dewan Mentor &amp; Alumni
            </span>
            <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-slate-900">
                Dibimbing Praktisi &amp; Alumni Berprestasi
            </h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Mentor Skylabyu aktif mengawasi kualitas proyek Agency, standar Arena, serta membimbing peserta Academy &amp; SMK mitra.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            @forelse ($mentors as $mentor)
                <div class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
                    <div>
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-sky-500 font-heading text-lg font-extrabold text-white shadow-sm">
                                {{ collect(explode(' ', $mentor->title))->take(2)->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') }}
                            </div>
                            <div>
                                <h3 class="font-heading text-lg font-bold text-slate-900">{{ $mentor->title }}</h3>
                                @if ($mentor->subtitle)
                                    <p class="text-xs font-semibold text-blue-600">{{ $mentor->subtitle }}</p>
                                @endif
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            {{ $mentor->description }}
                        </p>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                        <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Verified Skylabyu Mentor
                        </span>
                        @if ($mentor->external_link)
                            <a
                                href="{{ $mentor->external_link }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-semibold text-blue-600 hover:text-blue-700"
                            >
                                Profil &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 rounded-3xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                    Data mentor sedang diperbarui.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 4. AGENDA & ACARA SKYLABYU + BOX NARAHUBUNG RESMI --}}
<section class="border-t border-slate-200/70 bg-[#EFF6FF]/60 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {{-- Agenda & Acara --}}
            <div class="lg:col-span-7">
                <span class="inline-flex items-center rounded-full bg-white px-3.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                    Agenda &amp; Acara Skylabyu
                </span>
                <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-slate-900">
                    Kegiatan Komunitas Mendatang
                </h2>

                <div class="mt-7 space-y-4">
                    @forelse ($events as $event)
                        <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-xs transition hover:border-blue-300">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                @if ($event->event_date)
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                        </svg>
                                        {{ $event->event_date->translatedFormat('d M Y • H:i') }} WIB
                                    </span>
                                @endif

                                @if ($event->subtitle)
                                    <span class="text-xs font-semibold text-sky-700">{{ $event->subtitle }}</span>
                                @endif
                            </div>

                            <h3 class="mt-3 font-heading text-lg font-bold text-slate-900">{{ $event->title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>

                            @if ($event->external_link)
                                <a
                                    href="{{ $event->external_link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700"
                                >
                                    Info Selengkapnya &rarr;
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-3xl border border-dashed border-blue-200 bg-white p-8 text-center text-sm text-slate-500">
                            Belum ada agenda acara komunitas terbaru.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Box Narahubung Resmi --}}
            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-3xl bg-gradient-to-br from-blue-700 via-blue-800 to-[#0F172A] p-8 text-white shadow-xl shadow-blue-950/15">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-sky-200">
                        Narahubung Resmi Komunitas
                    </span>
                    <h3 class="mt-4 font-heading text-2xl font-extrabold">
                        Sekretariat &amp; Admin Skylabyu Riau
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-blue-100">
                        Ingin berkolaborasi, mendaftar sebagai calon talent Skylabyu, atau melakukan verifikasi resmi mentor &amp; order? Hubungi admin resmi kami secara langsung.
                    </p>

                    <div class="mt-6 space-y-3 rounded-2xl border border-white/15 bg-white/10 p-4 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-blue-200">Admin Komunitas</span>
                            <span class="font-semibold text-white">HQ Admin Skylabyu</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-blue-200">Basis Komunitas</span>
                            <span class="font-semibold text-white">UMRI &amp; Pekanbaru, Riau</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-blue-200">WhatsApp Resmi</span>
                            <span class="font-mono font-semibold text-sky-300">+62 812-7500-1001</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-blue-200">Email Resmi</span>
                            <span class="font-semibold text-white">komunitas@skylabyu.id</span>
                        </div>
                    </div>

                    <a
                        href="https://wa.me/6281275001001?text=Halo%20Admin%20Komunitas%20Skylabyu%20Riau%2C%20saya%20ingin%20bertanya%20mengenai%20komunitas%20dan%20layanan%20Talentopia."
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3.5 text-sm font-bold text-blue-800 shadow-lg transition hover:bg-blue-50"
                    >
                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                        Chat WhatsApp Resmi Skylabyu
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
