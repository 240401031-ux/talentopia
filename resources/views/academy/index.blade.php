@extends('layouts.app')

@section('title', 'Talentopia Academy — Bootcamp, Webinar & Hackathon Fokus Riau')

@section('content')
{{-- HERO ACADEMY --}}
<section class="relative overflow-hidden bg-gradient-to-br from-sky-50 via-white to-teal-50/50 pb-14 pt-14 sm:pt-20">
    <div class="pointer-events-none absolute -top-24 right-0 h-80 w-80 rounded-full bg-teal-100/60 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-16 left-0 h-72 w-72 rounded-full bg-sky-100/70 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-8 lg:flex-row lg:items-end">
            <div class="max-w-3xl">
                <div class="inline-flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-600 px-3.5 py-1 text-xs font-bold text-white shadow-xs">
                        Fokus Riau
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-200 bg-teal-50 px-3.5 py-1 text-xs font-semibold text-teal-700">
                        Inkubasi Talenta Digital &amp; Persiapan Industri
                    </span>
                </div>

                <h1 class="mt-5 font-heading text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                    Talentopia <span class="bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent">Academy</span>
                </h1>

                <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                    Program pelatihan intensif, webinar karier, dan hackathon daerah khusus pelajar SMK, mahasiswa, serta talenta muda Provinsi Riau bersama mentor praktisi Komunitas Skylabyu.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <div class="rounded-2xl border border-sky-200/80 bg-white px-5 py-3.5 shadow-xs">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lokasi Program</p>
                    <p class="mt-0.5 font-heading text-sm font-bold text-slate-900">Online &amp; Offline Pekanbaru (Riau)</p>
                </div>
                <div class="rounded-2xl border border-teal-200/80 bg-white px-5 py-3.5 shadow-xs">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Benefit Peserta</p>
                    <p class="mt-0.5 font-heading text-sm font-bold text-teal-700">E-Sertifikat &amp; Jalur Talent</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CATALOG WITH ALPINE TABS --}}
<section class="border-t border-slate-200/70 bg-white py-16" x-data="{ activeTab: 'all' }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Filter Tabs --}}
        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-center">
            <div class="flex flex-wrap gap-2">
                @foreach ([
                    ['key' => 'all', 'label' => 'Semua'],
                    ['key' => 'bootcamp', 'label' => 'Bootcamp'],
                    ['key' => 'webinar', 'label' => 'Webinar'],
                    ['key' => 'hackathon', 'label' => 'Hackathon'],
                ] as $tab)
                    <button
                        type="button"
                        @click="activeTab = '{{ $tab['key'] }}'"
                        :class="activeTab === '{{ $tab['key'] }}'
                            ? 'bg-gradient-to-r from-blue-600 to-teal-500 text-white shadow-sm shadow-blue-600/20'
                            : 'bg-slate-50 text-slate-600 border border-slate-200 hover:border-sky-300 hover:text-blue-700'"
                        class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                    >
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>

            <p class="text-xs font-medium text-slate-500">
                Menampilkan {{ $coursesEvents->count() }} program aktif &amp; terjadwal di ekosistem Riau
            </p>
        </div>

        {{-- Course / Event Cards --}}
        <div class="mt-10 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($coursesEvents as $item)
                @php
                    $enrollment = $userEnrollments->get($item->id);
                    $remainingQuota = max(0, $item->quota - $item->enrollments_count);
                    $isFull = $remainingQuota === 0;
                    $isFree = (float) $item->price <= 0;
                @endphp

                <article
                    x-show="activeTab === 'all' || activeTab === '{{ $item->type }}'"
                    x-transition
                    class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:border-sky-300 hover:shadow-xl hover:shadow-sky-950/5"
                >
                    <div>
                        {{-- Badges --}}
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span @class([
                                    'rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider',
                                    'bg-blue-50 text-blue-700' => $item->type === 'bootcamp',
                                    'bg-teal-50 text-teal-700' => $item->type === 'webinar',
                                    'bg-sky-50 text-sky-700' => $item->type === 'hackathon',
                                ])>
                                    {{ ucfirst($item->type) }}
                                </span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                                    Fokus Riau
                                </span>
                            </div>

                            <span @class([
                                'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                                'bg-emerald-50 text-emerald-700' => $item->location_type === 'offline_riau',
                                'bg-sky-50 text-sky-700' => $item->location_type === 'online',
                            ])>
                                {{ $item->location_type === 'offline_riau' ? 'Offline Riau' : 'Online' }}
                            </span>
                        </div>

                        <h2 class="mt-4 font-heading text-xl font-bold leading-snug text-slate-900">
                            {{ $item->title }}
                        </h2>

                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                            {{ $item->description }}
                        </p>

                        {{-- Meta Info --}}
                        <div class="mt-5 space-y-2 rounded-2xl border border-slate-100 bg-slate-50/70 p-4 text-xs text-slate-600">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">Mentor</span>
                                <span class="font-semibold text-slate-800">{{ $item->mentor_name }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">Jadwal</span>
                                <span class="font-semibold text-slate-800">{{ $item->schedule->translatedFormat('d M Y • H:i') }} WIB</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">Sisa Kuota</span>
                                <span class="font-semibold {{ $isFull ? 'text-rose-600' : 'text-teal-700' }}">
                                    {{ $remainingQuota }} / {{ $item->quota }} kursi
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Price & Action --}}
                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Biaya</p>
                                @if ($isFree)
                                    <p class="font-heading text-xl font-extrabold text-teal-600">Gratis</p>
                                @else
                                    <p class="font-heading text-xl font-extrabold text-blue-700">
                                        Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>

                            @auth
                                @if ($enrollment && $enrollment->payment_status === 'paid')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-teal-50 px-4 py-2.5 text-xs font-bold text-teal-700 ring-1 ring-inset ring-teal-600/20">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        Terdaftar (Paid)
                                    </span>
                                @elseif ($enrollment && $enrollment->payment_status === 'pending')
                                    <a
                                        href="{{ route('academy.payment', $enrollment) }}"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500 px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-amber-600"
                                    >
                                        Bayar Sekarang
                                    </a>
                                @elseif (! $item->is_open || $isFull)
                                    <span class="rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-semibold text-slate-500">
                                        {{ $isFull ? 'Kuota Penuh' : 'Ditutup' }}
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('academy.enroll', $item) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700"
                                        >
                                            Daftar Sekarang
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-blue-600/30 bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-700 transition hover:bg-blue-600 hover:text-white"
                                >
                                    Masuk untuk Daftar
                                </a>
                            @endauth
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-3 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-12 text-center text-sm text-slate-500">
                    Belum ada kelas atau event Academy yang tersedia saat ini.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
