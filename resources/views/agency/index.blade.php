@extends('layouts.app')

@section('title', 'Talentopia Agency — Joki Tugas & Jasa Digital')

@section('content')
{{-- ── Hero Section ───────────────────────────────────────────────────────── --}}
<section class="relative bg-gradient-to-br from-blue-700 via-blue-600 to-blue-800 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#fff" d="M0,160L60,170.7C120,181,240,203,360,186.7C480,171,600,117,720,101.3C840,85,960,107,1080,128C1200,149,1320,171,1380,181.3L1440,192V320H0Z"/>
        </svg>
    </div>
    <div class="relative max-w-6xl mx-auto px-4 py-20 text-center">
        <span class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-semibold px-4 py-1.5 rounded-full mb-6 backdrop-blur-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Universal · Joki Tugas, Web & Desain
        </span>
        <h1 class="font-heading text-4xl md:text-5xl font-extrabold text-white leading-tight mb-4">
            Talentopia <span class="text-sky-300">Agency</span>
        </h1>
        <p class="text-blue-100 text-lg md:text-xl max-w-2xl mx-auto">
            Pengerjaan tugas akademik, coding, website custom, dan desain profesional oleh talent terkurasi Komunitas Skylabyu — dengan sistem escrow aman dan QC ketat.
        </p>
        <div class="flex flex-wrap justify-center gap-6 mt-10">
            @php
                $stats = [
                    ['value' => $services->count(), 'label' => 'Layanan Aktif'],
                    ['value' => $services->where('is_slot_open', true)->count(), 'label' => 'Slot Tersedia'],
                    ['value' => '65%', 'label' => 'Payout Talent'],
                    ['value' => 'QC 100%', 'label' => 'Jaminan Kualitas'],
                ];
            @endphp
            @foreach($stats as $s)
            <div class="bg-white/15 backdrop-blur-sm rounded-2xl px-6 py-4 text-center border border-white/20">
                <div class="font-heading text-2xl font-bold text-white">{{ $s['value'] }}</div>
                <div class="text-blue-200 text-sm">{{ $s['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Service Catalog + Order Form ─────────────────────────────────────── --}}
<section
    class="max-w-6xl mx-auto px-4 py-16"
    x-data="{
        services: @js($services->map(fn($s) => [
            'id'          => $s->id,
            'name'        => $s->name,
            'category'    => $s->category,
            'base_price'  => (float) $s->base_price,
            'unit_type'   => $s->unit_type,
            'description' => $s->description,
            'is_slot_open'=> $s->is_slot_open,
        ])),
        categories: @js(['Semua', ...$categories->toArray()]),
        activeCategory: 'Semua',
        selectedId: null,
        quantity: 1,
        urgency: 'reguler',
        addons: { plagiarism: false, explanation: false },
        get filteredServices() {
            if (this.activeCategory === 'Semua') return this.services;
            return this.services.filter(s => s.category === this.activeCategory);
        },
        get selectedService() { return this.services.find(s => s.id == this.selectedId) },
        get basePrice() { return this.selectedService ? this.selectedService.base_price : 0 },
        get multiplier() { return { reguler: 1, express: 1.3, kilat: 1.6 }[this.urgency] },
        get subtotal() { return this.basePrice * this.quantity * this.multiplier },
        get addonsTotal() { return (this.addons.plagiarism ? 15000 : 0) + (this.addons.explanation ? 25000 : 0) },
        get total() { return this.subtotal + this.addonsTotal },
        fmt(n) { return new Intl.NumberFormat('id-ID').format(Math.round(n)) },
        selectService(id) {
            this.selectedId = id;
            document.getElementById('order-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }"
>
    {{-- Flash Messages --}}
    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-6 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Section: Katalog Layanan --}}
    <div class="mb-12">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="font-heading text-2xl font-bold text-slate-900">Katalog Layanan Agency</h2>
                <p class="text-slate-500 mt-1">Pilih layanan, klik "Pesan Sekarang" untuk mengisi form order.</p>
            </div>
            {{-- Category Tabs --}}
            <div class="flex flex-wrap gap-2">
                <template x-for="cat in categories" :key="cat">
                    <button
                        @click="activeCategory = cat"
                        :class="activeCategory === cat
                            ? 'bg-blue-600 text-white shadow-md'
                            : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300 hover:text-blue-600'"
                        class="px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200"
                        x-text="cat"
                    ></button>
                </template>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <template x-for="svc in filteredServices" :key="svc.id">
                <div
                    :class="selectedId == svc.id ? 'ring-2 ring-blue-500 shadow-lg' : 'shadow-sm hover:shadow-md'"
                    class="bg-white rounded-3xl border border-slate-100 p-6 flex flex-col transition-all duration-200"
                >
                    <div class="flex items-start justify-between mb-3">
                        <span class="inline-block bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full" x-text="svc.category"></span>
                        <span
                            x-show="!svc.is_slot_open"
                            class="inline-block bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full"
                        >Slot Penuh</span>
                        <span
                            x-show="svc.is_slot_open"
                            class="inline-block bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full"
                        >Slot Terbuka</span>
                    </div>
                    <h3 class="font-heading font-bold text-slate-900 text-lg leading-snug mb-2" x-text="svc.name"></h3>
                    <p class="text-slate-500 text-sm flex-1 mb-4" x-text="svc.description"></p>
                    <div class="border-t border-slate-100 pt-4">
                        <div class="text-blue-700 font-heading font-bold text-lg">
                            Rp <span x-text="fmt(svc.base_price)"></span>
                            <span class="text-slate-400 font-normal text-sm" x-text="'/ ' + svc.unit_type"></span>
                        </div>
                        <button
                            @click="svc.is_slot_open && selectService(svc.id)"
                            :disabled="!svc.is_slot_open"
                            :class="svc.is_slot_open
                                ? (selectedId == svc.id ? 'bg-blue-700 text-white' : 'bg-blue-600 hover:bg-blue-700 text-white')
                                : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
                            class="mt-3 w-full py-2 rounded-xl font-semibold text-sm transition-all duration-200"
                        >
                            <span x-show="selectedId != svc.id">Pesan Sekarang</span>
                            <span x-show="selectedId == svc.id">✓ Terpilih</span>
                        </button>
                    </div>
                </div>
            </template>
            <div x-show="filteredServices.length === 0" class="col-span-full text-center py-12 text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p>Tidak ada layanan di kategori ini.</p>
            </div>
        </div>
    </div>

    {{-- ── Order Form ───────────────────────────────────────────────────────── --}}
    <div id="order-form" class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
            <h2 class="font-heading text-2xl font-bold text-white">Form Pemesanan Agency</h2>
            <p class="text-blue-200 text-sm mt-1">Harga dihitung otomatis secara real-time sebelum Anda submit.</p>
        </div>

        <form action="{{ route('agency.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf

            {{-- Validation Errors --}}
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
                <p class="font-semibold text-red-700 mb-2">Mohon perbaiki kesalahan berikut:</p>
                <ul class="list-disc list-inside space-y-1 text-sm text-red-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Service Selection --}}
            <div>
                <label for="service_id" class="block text-sm font-semibold text-slate-700 mb-2">
                    Pilih Layanan <span class="text-red-500">*</span>
                </label>
                <select
                    id="service_id"
                    name="service_id"
                    x-model="selectedId"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('service_id') border-red-400 @enderror"
                >
                    <option value="">— Pilih layanan dari katalog di atas —</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}" {{ old('service_id') == $svc->id ? 'selected' : '' }}>
                            {{ $svc->category }} · {{ $svc->name }} — Rp {{ number_format($svc->base_price, 0, ',', '.') }} / {{ $svc->unit_type }}
                        </option>
                    @endforeach
                </select>
                @error('service_id')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Quantity + Urgency Row --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-2">
                        Jumlah / Skala <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        x-model.number="quantity"
                        min="1"
                        value="{{ old('quantity', 1) }}"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('quantity') border-red-400 @enderror"
                    >
                    <p class="mt-1 text-xs text-slate-400">Sesuai unit layanan yang dipilih (halaman, proyek, dst.)</p>
                    @error('quantity')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tingkat Urgensi <span class="text-red-500">*</span>
                    </label>
                    <div class="space-y-2">
                        @foreach([
                            ['reguler', 'Reguler (> 3 hari)', '1× harga dasar', 'text-slate-600'],
                            ['express', 'Express (1–2 hari)', '+30% dari harga dasar', 'text-amber-600'],
                            ['kilat',   'Kilat (< 24 jam)',   '+60% dari harga dasar', 'text-red-600'],
                        ] as [$val, $label, $sub, $color])
                        <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer hover:border-blue-300 transition-colors" :class="urgency === '{{ $val }}' ? 'border-blue-500 bg-blue-50' : 'border-slate-200'">
                            <input type="radio" name="urgency_level" value="{{ $val }}" x-model="urgency" class="accent-blue-600">
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ $label }}</span>
                                <span class="ml-2 text-xs font-medium {{ $color }}">{{ $sub }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('urgency_level')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Add-ons --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Layanan Tambahan (Opsional)</label>
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="flex items-start gap-3 p-4 border rounded-2xl cursor-pointer hover:border-blue-300 transition-colors" :class="addons.plagiarism ? 'border-blue-500 bg-blue-50' : 'border-slate-200'">
                        <input type="checkbox" name="addons[]" value="plagiarism" x-model="addons.plagiarism" class="accent-blue-600 mt-0.5">
                        <div>
                            <span class="text-sm font-semibold text-slate-900">Cek Plagiarisme / Turnitin</span>
                            <p class="text-xs text-blue-600 font-medium mt-0.5">+Rp 15.000</p>
                            <p class="text-xs text-slate-400 mt-1">Laporan Turnitin atau Grammarly plagiarism checker.</p>
                        </div>
                    </label>
                    <label class="flex items-start gap-3 p-4 border rounded-2xl cursor-pointer hover:border-blue-300 transition-colors" :class="addons.explanation ? 'border-blue-500 bg-blue-50' : 'border-slate-200'">
                        <input type="checkbox" name="addons[]" value="explanation" x-model="addons.explanation" class="accent-blue-600 mt-0.5">
                        <div>
                            <span class="text-sm font-semibold text-slate-900">Catatan Penjelasan Materi</span>
                            <p class="text-xs text-blue-600 font-medium mt-0.5">+Rp 25.000</p>
                            <p class="text-xs text-slate-400 mt-1">Ringkasan dan penjelasan jawaban agar mudah dipahami.</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Customer Info --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="customer_name" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Klien <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="customer_name"
                        name="customer_name"
                        value="{{ old('customer_name', auth()->user()?->name) }}"
                        placeholder="Nama lengkap Anda"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('customer_name') border-red-400 @enderror"
                    >
                    @error('customer_name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="customer_whatsapp" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nomor WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="customer_whatsapp"
                        name="customer_whatsapp"
                        value="{{ old('customer_whatsapp', auth()->user()?->whatsapp) }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('customer_whatsapp') border-red-400 @enderror"
                    >
                    @error('customer_whatsapp')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Deadline + Brief --}}
            <div>
                <label for="deadline" class="block text-sm font-semibold text-slate-700 mb-2">
                    Deadline Pengerjaan
                </label>
                <input
                    type="datetime-local"
                    id="deadline"
                    name="deadline"
                    value="{{ old('deadline') }}"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deadline') border-red-400 @enderror"
                >
                @error('deadline')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="brief_text" class="block text-sm font-semibold text-slate-700 mb-2">
                    Deskripsi Brief / Instruksi <span class="text-red-500">*</span>
                </label>
                <textarea
                    id="brief_text"
                    name="brief_text"
                    rows="5"
                    placeholder="Jelaskan detail pekerjaan, referensi, format file yang diinginkan, dll. Semakin detail semakin baik hasilnya."
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('brief_text') border-red-400 @enderror resize-none"
                >{{ old('brief_text') }}</textarea>
                @error('brief_text')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="attachment" class="block text-sm font-semibold text-slate-700 mb-2">
                    Upload File Panduan (Opsional)
                </label>
                <div class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-blue-300 transition-colors">
                    <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.zip" class="hidden" onchange="this.nextElementSibling.textContent = this.files[0]?.name || 'Pilih file'">
                    <label for="attachment" class="cursor-pointer text-blue-600 font-semibold hover:underline text-sm">Pilih file</label>
                    <p id="file-label" class="text-xs text-slate-400 mt-1">PDF, DOCX, DOC, atau ZIP — Maks. 20 MB</p>
                </div>
                @error('attachment')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- ── Live Price Calculator ─────────────────────────────────── --}}
            <div class="bg-gradient-to-br from-blue-50 to-sky-50 rounded-3xl border border-blue-100 p-6">
                <h3 class="font-heading font-bold text-slate-900 text-lg mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Kalkulator Harga Real-Time
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga Dasar</span>
                        <span x-show="!selectedService" class="text-slate-400 italic">Pilih layanan dahulu</span>
                        <span x-show="selectedService">Rp <span x-text="fmt(basePrice)"></span> × <span x-text="quantity"></span> <span x-text="selectedService?.unit_type || ''"></span></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Urgensi</span>
                        <span class="font-medium" :class="urgency === 'kilat' ? 'text-red-600' : urgency === 'express' ? 'text-amber-600' : 'text-slate-600'">
                            × <span x-text="multiplier.toFixed(2)"></span>
                        </span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Add-on</span>
                        <span>+ Rp <span x-text="fmt(addonsTotal)"></span></span>
                    </div>
                    <div class="border-t border-blue-200 pt-3 mt-3 flex justify-between items-center">
                        <span class="font-heading font-bold text-slate-900 text-base">Total Pembayaran</span>
                        <span class="font-heading font-extrabold text-blue-700 text-2xl">
                            Rp <span x-text="fmt(total)"></span>
                        </span>
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-3">Dana tersimpan aman di escrow Talentopia. Dicairkan ke talent setelah QC menyetujui hasil.</p>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col sm:flex-row gap-4">
                <button
                    type="submit"
                    :disabled="!selectedId"
                    :class="selectedId ? 'bg-blue-600 hover:bg-blue-700 text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                    class="flex-1 py-4 rounded-2xl font-heading font-bold text-lg transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Buat Order & Lanjut Pembayaran
                </button>
                <a href="{{ route('home') }}" class="px-6 py-4 rounded-2xl border-2 border-slate-200 text-slate-600 font-semibold hover:border-slate-300 transition-colors text-center">
                    Batal
                </a>
            </div>

            @guest
            <p class="text-center text-sm text-slate-500">
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Masuk</a> untuk tracking otomatis dan riwayat pesanan tersimpan.
            </p>
            @endguest
        </form>
    </div>
</section>
@endsection
