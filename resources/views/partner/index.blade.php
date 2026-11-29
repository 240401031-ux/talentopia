@extends('layouts.app')

@section('title', 'B2B Partner SMK Riau — Program Link & Match Industri | Talentopia')

@section('content')
{{-- 1. FORMAL NAVY HERO --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#0F172A] via-[#1E3A8A] to-blue-900 py-16 text-white sm:py-24">
    <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-sky-400/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-0 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-sky-200">
                    B2B Kemitraan Pendidikan &bull; Fokus Provinsi Riau
                </span>

                <h1 class="mt-5 font-heading text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl">
                    Portal Kemitraan Industri <span class="text-sky-300">SMK di Riau</span>
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-blue-100 sm:text-lg">
                    Talentopia bersama Komunitas Skylabyu menghadirkan jembatan resmi antara Sekolah Menengah Kejuruan (SMK) di Riau dengan standar praktik industri teknologi, penguji UKK kompeten, serta jalur magang produktif.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a
                        href="#form-mou"
                        class="inline-flex items-center gap-2 rounded-2xl bg-white px-6 py-3.5 text-sm font-bold text-[#0F172A] shadow-lg transition hover:bg-blue-50"
                    >
                        <span>Ajukan Kerja Sama / MoU</span>
                        <svg class="h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a
                        href="#pilar-kemitraan"
                        class="inline-flex items-center gap-2 rounded-2xl border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        Pelajari 3 Pilar Kemitraan
                    </a>
                </div>
            </div>

            {{-- Executive Summary Box --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-white/15 bg-white/10 p-7 backdrop-blur-md">
                    <p class="text-xs font-bold uppercase tracking-widest text-sky-300">Cakupan Kemitraan Riau</p>
                    <h2 class="mt-1 font-heading text-xl font-bold text-white">Jurusan Prioritas Link &amp; Match</h2>

                    <div class="mt-5 grid grid-cols-2 gap-3 text-xs">
                        @foreach ([
                            'RPL / PPLG (Rekayasa Perangkat Lunak)',
                            'TKJ / TJKT (Teknik Jaringan)',
                            'DKV / Multimedia',
                            'Bisnis Digital & Pemasaran',
                        ] as $major)
                            <div class="rounded-2xl border border-white/10 bg-[#0F172A]/40 px-4 py-3 font-medium text-blue-50">
                                {{ $major }}
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 border-t border-white/15 pt-4 text-xs text-blue-100">
                        Siap melayani kunjungan ke seluruh Kota &amp; Kabupaten di Provinsi Riau: Pekanbaru, Kampar, Siak, Dumai, Bengkalis, hingga Indragiri.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. 3 PILAR KEMITRAAN SMK --}}
<section id="pilar-kemitraan" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex items-center rounded-full bg-slate-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#1E3A8A]">
                Kerangka Kerja Sama Resmi
            </span>
            <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                3 Pilar Kemitraan SMK Talentopia
            </h2>
            <p class="mt-3 text-base text-slate-600">
                Program terstruktur yang dapat disesuaikan dengan kalender akademik dan kebutuhan kompetensi keahlian masing-masing sekolah.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-7 md:grid-cols-3">
            {{-- Pilar 1 --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-xs transition hover:border-blue-900/30 hover:shadow-xl hover:shadow-slate-900/5">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1E3A8A] text-white font-heading text-lg font-extrabold">
                    01
                </div>
                <h3 class="mt-5 font-heading text-xl font-bold text-slate-900">
                    Program Pelatihan &amp; Uji Kompetensi (UKK)
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Pendampingan persiapan UKK, penyediaan asesor/penguji eksternal industri, serta workshop intensif persiapan lomba LKS tingkat kabupaten hingga provinsi.
                </p>
                <ul class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-xs font-medium text-slate-700">
                    <li>&bull; Guru Tamu Praktisi Industri</li>
                    <li>&bull; Simulasi &amp; Penguji Eksternal UKK</li>
                    <li>&bull; Pembekalan Portofolio Siswa</li>
                </ul>
            </div>

            {{-- Pilar 2 --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-xs transition hover:border-blue-900/30 hover:shadow-xl hover:shadow-slate-900/5">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1E3A8A] text-white font-heading text-lg font-extrabold">
                    02
                </div>
                <h3 class="mt-5 font-heading text-xl font-bold text-slate-900">
                    Penyaluran Talent &amp; Magang Berbayar (Skylabyu Junior)
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Program PKL/Prakerin terkurasi di ekosistem Talentopia &amp; Komunitas Skylabyu. Siswa terlibat dalam proyek nyata dengan bimbingan mentor dan peluang insentif proyek.
                </p>
                <ul class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-xs font-medium text-slate-700">
                    <li>&bull; Penyaluran PKL Terbimbing</li>
                    <li>&bull; Jalur Kaderisasi Skylabyu Junior</li>
                    <li>&bull; Evaluasi Kinerja &amp; Sertifikat Industri</li>
                </ul>
            </div>

            {{-- Pilar 3 --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-xs transition hover:border-blue-900/30 hover:shadow-xl hover:shadow-slate-900/5">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1E3A8A] text-white font-heading text-lg font-extrabold">
                    03
                </div>
                <h3 class="mt-5 font-heading text-xl font-bold text-slate-900">
                    Penyelarasan Kurikulum Link &amp; Match &amp; Digitalisasi Sekolah
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Sinkronisasi silabus agar relevan dengan stack industri terkini sekaligus dukungan pengembangan sistem digital sekolah (PPDB, web profil, hingga e-learning).
                </p>
                <ul class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-xs font-medium text-slate-700">
                    <li>&bull; Workshop Sinkronisasi Kurikulum</li>
                    <li>&bull; Teaching Factory (TeFa) Bersama</li>
                    <li>&bull; Solusi Sistem Informasi Sekolah</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 3. FORMULIR PENGAJUAN KERJA SAMA / MoU --}}
<section id="form-mou" class="border-t border-slate-200 bg-slate-50 py-20">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5 sm:p-10">
            <div class="border-b border-slate-100 pb-6">
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#1E3A8A]">
                    Formulir Resmi Pengajuan MoU
                </span>
                <h2 class="mt-3 font-heading text-2xl font-extrabold text-slate-900 sm:text-3xl">
                    Ajukan Kerja Sama Sekolah SMK
                </h2>
                <p class="mt-1.5 text-sm text-slate-600">
                    Lengkapi data sekolah dan perwakilan (PIC). Tim kemitraan Talentopia akan merespons maksimal 1x24 jam kerja.
                </p>
            </div>

            {{-- Success Callout + Optional Quick WhatsApp Confirmation --}}
            @if (session('b2b_whatsapp_url'))
                <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-900">
                    <p class="font-bold">Pengajuan MoU telah tercatat di sistem Talentopia.</p>
                    <p class="mt-1 text-emerald-800">
                        Untuk koordinasi lebih cepat dengan Tim Kemitraan Riau, Anda juga dapat mengirim konfirmasi instan via WhatsApp dengan teks pengajuan yang sudah terisi otomatis:
                    </p>
                    <a
                        href="{{ session('b2b_whatsapp_url') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-700"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                        Konfirmasi Cepat via WhatsApp
                    </a>
                </div>
            @endif

            <form method="POST" action="{{ route('partner.store') }}" class="mt-7 space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="school_name" class="block text-sm font-semibold text-slate-800">Nama Sekolah</label>
                        <input
                            id="school_name"
                            name="school_name"
                            type="text"
                            value="{{ old('school_name') }}"
                            required
                            placeholder="Contoh: SMK Negeri 2 Pekanbaru"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-[#1E3A8A] focus:outline-none focus:ring-4 focus:ring-blue-900/10"
                        >
                        @error('school_name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="city_riau" class="block text-sm font-semibold text-slate-800">Kota / Kabupaten di Riau</label>
                        <select
                            id="city_riau"
                            name="city_riau"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-[#1E3A8A] focus:outline-none focus:ring-4 focus:ring-blue-900/10"
                        >
                            <option value="">-- Pilih Kota/Kabupaten --</option>
                            @foreach ($riauCities as $city)
                                <option value="{{ $city }}" @selected(old('city_riau') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                        @error('city_riau')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="pic_name" class="block text-sm font-semibold text-slate-800">Nama PIC / Guru / Waka Humas</label>
                        <input
                            id="pic_name"
                            name="pic_name"
                            type="text"
                            value="{{ old('pic_name') }}"
                            required
                            placeholder="Contoh: Bpk. Hendra Gunawan, S.Kom"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-[#1E3A8A] focus:outline-none focus:ring-4 focus:ring-blue-900/10"
                        >
                        @error('pic_name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pic_whatsapp" class="block text-sm font-semibold text-slate-800">Nomor WhatsApp PIC</label>
                        <input
                            id="pic_whatsapp"
                            name="pic_whatsapp"
                            type="text"
                            value="{{ old('pic_whatsapp') }}"
                            required
                            placeholder="62812xxxxxxxx"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-[#1E3A8A] focus:outline-none focus:ring-4 focus:ring-blue-900/10"
                        >
                        @error('pic_whatsapp')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="program_type" class="block text-sm font-semibold text-slate-800">Pilihan Program Kemitraan</label>
                    <select
                        id="program_type"
                        name="program_type"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-[#1E3A8A] focus:outline-none focus:ring-4 focus:ring-blue-900/10"
                    >
                        <option value="">-- Pilih Program --</option>
                        @foreach ($programs as $key => $label)
                            <option value="{{ $key }}" @selected(old('program_type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('program_type')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-semibold text-slate-800">Pesan / Detail Kebutuhan Sekolah</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="4"
                        required
                        placeholder="Tuliskan jurusan terkait, estimasi jumlah siswa, atau jadwal rencana pelaksanaan..."
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-[#1E3A8A] focus:outline-none focus:ring-4 focus:ring-blue-900/10"
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <p class="text-xs text-slate-500">
                        Data pengajuan disimpan aman sebagai dasar penyusunan draf MoU.
                    </p>
                    <button
                        type="submit"
                        class="rounded-xl bg-[#1E3A8A] px-7 py-3.5 text-sm font-bold text-white shadow-md shadow-blue-950/20 transition hover:bg-blue-900"
                    >
                        Kirim Pengajuan Kerja Sama
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
