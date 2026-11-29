@extends('layouts.app')

@section('title', 'Talentopia Arena — Joki Game MOBA & PC')

@push('styles')
<style>
    .arena-bg { background-color: #0B1120; }
    .arena-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(56,189,248,0.15); }
    .arena-card:hover { border-color: rgba(56,189,248,0.4); background: rgba(255,255,255,0.07); }
    .electric-text { color: #38BDF8; }
    .arena-tab-active { background: linear-gradient(135deg, #2563EB, #38BDF8); color: #fff; }
</style>
@endpush

@section('content')
{{-- Override main background for Arena --}}
<div class="arena-bg min-h-screen">

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden py-24 px-4">
    {{-- Decorative glows --}}
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-700 opacity-20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-sky-500 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-6xl mx-auto text-center">
        <span class="inline-flex items-center gap-2 bg-sky-500/10 text-sky-400 border border-sky-500/30 text-sm font-bold px-5 py-2 rounded-full mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
            Universal · Joki Game MOBA & PC
        </span>
        <h1 class="font-heading text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6">
            Talentopia <span class="electric-text">Arena</span>
        </h1>
        <p class="text-slate-300 text-xl max-w-2xl mx-auto leading-relaxed">
            Rank boost profesional oleh booster Skylabyu — terenkripsi AES-256, QC ketat, dan checkout cepat tanpa perlu login.
        </p>
        <div class="flex flex-wrap justify-center gap-4 mt-10">
            @foreach([
                ['🎮', 'MOBA & PC Game'],
                ['🔒', 'Enkripsi AES-256'],
                ['⚡', 'Checkout Tanpa Login'],
                ['🛡️', 'QC Komunitas Skylabyu'],
            ] as [$icon, $text])
            <div class="flex items-center gap-2 bg-white/5 border border-sky-500/20 text-slate-300 text-sm font-semibold px-4 py-2 rounded-full">
                <span>{{ $icon }}</span> {{ $text }}
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Service Catalog + Checkout Form ─────────────────────────────────── --}}
<section
    class="max-w-6xl mx-auto px-4 pb-20"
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
        addons: { hero_request: false, mabar_vip: false, express_queue: false },
        get filteredServices() {
            if (this.activeCategory === 'Semua') return this.services;
            return this.services.filter(s => s.category === this.activeCategory);
        },
        get selectedService() { return this.services.find(s => s.id == this.selectedId) },
        get basePrice() { return this.selectedService ? this.selectedService.base_price : 0 },
        get multiplier() { return { reguler: 1, express: 1.3, kilat: 1.6 }[this.urgency] },
        get subtotal() { return this.basePrice * this.quantity * this.multiplier },
        get addonsPercent() {
            return (this.addons.hero_request ? 0.20 : 0)
                 + (this.addons.mabar_vip ? 0.30 : 0)
                 + (this.addons.express_queue ? 0.20 : 0);
        },
        get addonsTotal() { return this.subtotal * this.addonsPercent },
        get total() { return this.subtotal + this.addonsTotal },
        fmt(n) { return new Intl.NumberFormat('id-ID').format(Math.round(n)) },
        selectService(id) {
            this.selectedId = id;
            document.getElementById('checkout-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }"
>
    {{-- Flash Messages --}}
    @if(session('error'))
    <div class="mb-6 bg-red-900/40 border border-red-500/40 text-red-300 rounded-2xl px-6 py-4">{{ session('error') }}</div>
    @endif

    {{-- ── Catalog ──────────────────────────────────────────────────────── --}}
    <div class="mb-12">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="font-heading text-2xl font-bold text-white">Pilih Game & Paket</h2>
                <p class="text-slate-400 mt-1 text-sm">Klik kartu game untuk langsung ke form checkout.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <template x-for="cat in categories" :key="cat">
                    <button
                        @click="activeCategory = cat"
                        :class="activeCategory === cat ? 'arena-tab-active' : 'bg-white/5 text-slate-400 border border-white/10 hover:border-sky-500/40 hover:text-sky-400'"
                        class="px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200"
                        x-text="cat"
                    ></button>
                </template>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <template x-for="svc in filteredServices" :key="svc.id">
                <div
                    @click="svc.is_slot_open && selectService(svc.id)"
                    :class="[
                        selectedId == svc.id ? 'border-sky-400 bg-sky-900/20 shadow-sky-900/50 shadow-lg' : 'arena-card',
                        svc.is_slot_open ? 'cursor-pointer hover:arena-card' : 'opacity-60 cursor-not-allowed'
                    ]"
                    class="rounded-3xl p-6 flex flex-col transition-all duration-200"
                >
                    <div class="flex items-start justify-between mb-3">
                        <span class="inline-block text-xs font-bold px-3 py-1 rounded-full"
                            :class="{
                                'bg-blue-900/60 text-blue-300': svc.category === 'MOBA',
                                'bg-purple-900/60 text-purple-300': svc.category === 'PC Game',
                                'bg-emerald-900/60 text-emerald-300': svc.category === 'RPG & Open World',
                                'bg-slate-700 text-slate-300': !['MOBA','PC Game','RPG & Open World'].includes(svc.category)
                            }"
                            x-text="svc.category"
                        ></span>
                        <span x-show="!svc.is_slot_open" class="text-xs font-bold bg-red-900/60 text-red-400 px-3 py-1 rounded-full">Slot Penuh</span>
                        <span x-show="svc.is_slot_open && selectedId == svc.id" class="text-xs font-bold bg-sky-900/60 text-sky-400 px-3 py-1 rounded-full">✓ Terpilih</span>
                    </div>
                    <h3 class="font-heading font-bold text-white text-lg mb-2" x-text="svc.name"></h3>
                    <p class="text-slate-400 text-sm flex-1 mb-4" x-text="svc.description"></p>
                    <div class="border-t border-white/10 pt-4">
                        <div class="electric-text font-heading font-bold text-xl">
                            Rp <span x-text="fmt(svc.base_price)"></span>
                            <span class="text-slate-500 font-normal text-sm" x-text="'/ ' + svc.unit_type"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- ── Checkout Form ────────────────────────────────────────────────── --}}
    <div id="checkout-form" class="arena-card rounded-3xl overflow-hidden border border-sky-500/20">
        <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-sky-500 px-8 py-6">
            <h2 class="font-heading text-2xl font-bold text-white">Form Checkout Cepat</h2>
            <p class="text-blue-200 text-sm mt-1">Tidak perlu login — isi data dan checkout langsung.</p>
        </div>

        <form action="{{ route('arena.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            @if($errors->any())
            <div class="bg-red-900/30 border border-red-500/30 rounded-2xl p-4">
                <p class="font-semibold text-red-400 mb-2">Mohon perbaiki kesalahan berikut:</p>
                <ul class="list-disc list-inside space-y-1 text-sm text-red-400">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Service Select --}}
            <div>
                <label for="service_id" class="block text-sm font-semibold text-slate-300 mb-2">
                    Game / Paket <span class="text-red-400">*</span>
                </label>
                <select
                    id="service_id"
                    name="service_id"
                    x-model="selectedId"
                    class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('service_id') border-red-500/60 @enderror"
                >
                    <option value="" class="bg-slate-800">— Pilih game dari katalog di atas —</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}" class="bg-slate-800" {{ old('service_id') == $svc->id ? 'selected' : '' }}>
                            {{ $svc->category }} · {{ $svc->name }} — Rp {{ number_format($svc->base_price, 0, ',', '.') }} / {{ $svc->unit_type }}
                        </option>
                    @endforeach
                </select>
                @error('service_id')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Quantity + Urgency --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-slate-300 mb-2">
                        Jumlah (Bintang / Tier / Win) <span class="text-red-400">*</span>
                    </label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        x-model.number="quantity"
                        min="1"
                        value="{{ old('quantity', 1) }}"
                        class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('quantity') border-red-500/60 @enderror"
                    >
                    @error('quantity')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        Kecepatan Pengerjaan <span class="text-red-400">*</span>
                    </label>
                    <div class="space-y-2">
                        @foreach([
                            ['reguler', 'Reguler (> 3 hari)', '1× harga', 'text-slate-400'],
                            ['express', 'Express (1–2 hari)', '+30%', 'text-amber-400'],
                            ['kilat',   'Kilat (< 24 jam)',   '+60%', 'text-red-400'],
                        ] as [$val, $label, $sub, $color])
                        <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-colors"
                            :class="urgency === '{{ $val }}' ? 'border-sky-500 bg-sky-900/20' : 'border-white/10 hover:border-sky-500/40'">
                            <input type="radio" name="urgency_level" value="{{ $val }}" x-model="urgency" class="accent-sky-400">
                            <div>
                                <span class="text-sm font-semibold text-white">{{ $label }}</span>
                                <span class="ml-2 text-xs font-medium {{ $color }}">{{ $sub }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('urgency_level')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Add-ons --}}
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-3">Layanan Tambahan</label>
                <div class="grid sm:grid-cols-3 gap-3">
                    @foreach([
                        ['hero_request', 'Request Hero / Agent Spesifik', '+20%', 'Booster akan menggunakan hero/agent yang Anda minta.'],
                        ['mabar_vip',    'Mode Mabar / Gendong VIP',      '+30%', 'Main bareng tanpa perlu berbagi password akun Anda.'],
                        ['express_queue','Express Queue (Main 15 Menit)', '+20%', 'Booster standby dan mulai dalam 15 menit.'],
                    ] as [$key, $label, $pct, $desc])
                    <label class="flex flex-col gap-2 p-4 border rounded-2xl cursor-pointer transition-colors"
                        :class="addons.{{ $key }} ? 'border-sky-500 bg-sky-900/20' : 'border-white/10 hover:border-sky-500/30'">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="addons[]" value="{{ $key }}" x-model="addons.{{ $key }}" class="accent-sky-400">
                            <span class="text-sm font-semibold text-white">{{ $label }}</span>
                        </div>
                        <span class="electric-text text-xs font-bold">{{ $pct }}</span>
                        <p class="text-xs text-slate-500">{{ $desc }}</p>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Customer Info --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="customer_name" class="block text-sm font-semibold text-slate-300 mb-2">
                        Nama Anda <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="customer_name" name="customer_name"
                        value="{{ old('customer_name', auth()->user()?->name) }}"
                        placeholder="Nama / nickname"
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('customer_name') border-red-500/60 @enderror">
                    @error('customer_name')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="customer_whatsapp" class="block text-sm font-semibold text-slate-300 mb-2">
                        Nomor WhatsApp <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="customer_whatsapp" name="customer_whatsapp"
                        value="{{ old('customer_whatsapp', auth()->user()?->whatsapp) }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('customer_whatsapp') border-red-500/60 @enderror">
                    @error('customer_whatsapp')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Game Credentials --}}
            <div class="border border-sky-500/20 rounded-3xl p-6 space-y-5">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 electric-text" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <h3 class="font-heading font-bold text-white">Data Akun Game</h3>
                </div>
                <div class="bg-sky-900/20 border border-sky-500/20 rounded-2xl px-4 py-3 flex items-start gap-3">
                    <svg class="w-5 h-5 text-sky-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p class="text-sky-300 text-xs">Kredensial dienkripsi AES-256 dan hanya dapat diakses oleh booster terverifikasi Talentopia. Tidak disimpan dalam teks biasa.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="login_method" class="block text-sm font-semibold text-slate-300 mb-2">
                            Metode Login <span class="text-red-400">*</span>
                        </label>
                        <select id="login_method" name="login_method"
                            class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('login_method') border-red-500/60 @enderror">
                            @foreach(['Moonton', 'Riot', 'Steam', 'Epic Games', 'VNG', 'Google', 'Facebook'] as $method)
                                <option value="{{ $method }}" class="bg-slate-800" {{ old('login_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                        @error('login_method')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="game_email_or_id" class="block text-sm font-semibold text-slate-300 mb-2">
                            Email / Username / ID Game <span class="text-red-400">*</span>
                        </label>
                        <input type="text" id="game_email_or_id" name="game_email_or_id"
                            value="{{ old('game_email_or_id') }}"
                            placeholder="user@email.com atau ID123456"
                            class="w-full bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('game_email_or_id') border-red-500/60 @enderror">
                        @error('game_email_or_id')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="game_password" class="block text-sm font-semibold text-slate-300 mb-2">Password Akun</label>
                        <input type="password" id="game_password" name="game_password"
                            placeholder="Dikosongkan jika pilih Mabar VIP"
                            class="w-full bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label for="game_server" class="block text-sm font-semibold text-slate-300 mb-2">Server / Region</label>
                        <input type="text" id="game_server" name="game_server"
                            value="{{ old('game_server') }}"
                            placeholder="Contoh: ID-Server, Asia, SEA"
                            class="w-full bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>
                <div>
                    <label for="game_notes" class="block text-sm font-semibold text-slate-300 mb-2">Catatan Tambahan / Brief</label>
                    <textarea id="game_notes" name="game_notes" rows="3"
                        placeholder="Contoh: main di jam malam, prefer hero tank, target rank Diamond III..."
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-sky-500 resize-none">{{ old('game_notes') }}</textarea>
                </div>
            </div>

            {{-- Live Price Calculator --}}
            <div class="bg-gradient-to-br from-blue-900/40 to-sky-900/20 border border-sky-500/20 rounded-3xl p-6">
                <h3 class="font-heading font-bold text-white text-lg mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 electric-text" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Kalkulator Harga
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Harga Dasar</span>
                        <span x-show="!selectedService" class="italic text-slate-600">Pilih game dahulu</span>
                        <span x-show="selectedService" class="text-slate-300">Rp <span x-text="fmt(basePrice)"></span> × <span x-text="quantity"></span></span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>Urgensi</span>
                        <span class="text-slate-300">× <span x-text="multiplier.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>Add-on</span>
                        <span class="text-slate-300">+ Rp <span x-text="fmt(addonsTotal)"></span></span>
                    </div>
                    <div class="border-t border-sky-500/20 pt-3 mt-3 flex justify-between items-center">
                        <span class="font-heading font-bold text-white text-base">Total</span>
                        <span class="font-heading font-extrabold electric-text text-2xl">
                            Rp <span x-text="fmt(total)"></span>
                        </span>
                    </div>
                </div>
            </div>

            @guest
            <div class="bg-blue-900/20 border border-blue-500/20 rounded-2xl px-5 py-4 text-sm text-blue-300 flex items-center gap-3">
                <svg class="w-5 h-5 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>
                    <a href="{{ route('login') }}" class="text-blue-300 font-semibold underline">Daftar / Masuk</a>
                    untuk tracking otomatis, riwayat pesanan, dan notifikasi WhatsApp progres boost.
                </span>
            </div>
            @endguest

            <button
                type="submit"
                :disabled="!selectedId"
                :class="selectedId
                    ? 'bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white cursor-pointer shadow-lg shadow-blue-900/40'
                    : 'bg-white/5 text-slate-500 cursor-not-allowed'"
                class="w-full py-4 rounded-2xl font-heading font-bold text-lg transition-all duration-200 flex items-center justify-center gap-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Checkout & Lanjut Pembayaran
            </button>
        </form>
    </div>
</section>
</div>
@endsection
