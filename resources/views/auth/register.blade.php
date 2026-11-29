@extends('layouts.app')

@section('title', 'Daftar Akun — Talentopia')

@section('content')
<section class="relative overflow-hidden bg-slate-50 py-12 sm:py-16">
    <div class="pointer-events-none absolute -top-20 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-blue-100/70 blur-3xl"></div>

    <div class="relative mx-auto max-w-lg px-4 sm:px-6" x-data="{ role: @js(old('role', 'customer')) }">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-8 shadow-xl shadow-blue-950/5">
            <div class="text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                    Registrasi Akun Baru
                </span>
                <h1 class="mt-4 font-heading text-2xl font-extrabold tracking-tight text-slate-900">
                    Bergabung ke Ekosistem Talentopia
                </h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    Daftar sebagai Customer untuk pesan layanan &amp; Academy, atau Worker untuk bergabung menjadi talent.
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5">
                @csrf

                {{-- Role Selector --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Daftar Sebagai</label>
                    <div class="mt-2 grid grid-cols-2 gap-3">
                        <label
                            @click="role = 'customer'"
                            :class="role === 'customer' ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-600/20' : 'border-slate-200 hover:border-slate-300'"
                            class="cursor-pointer rounded-2xl border p-3.5 transition"
                        >
                            <input type="radio" name="role" value="customer" x-model="role" class="sr-only">
                            <p class="font-heading text-sm font-bold text-slate-900">Customer</p>
                            <p class="mt-0.5 text-xs text-slate-500">Pesan jasa Agency, Arena &amp; Academy</p>
                        </label>

                        <label
                            @click="role = 'worker'"
                            :class="role === 'worker' ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-600/20' : 'border-slate-200 hover:border-slate-300'"
                            class="cursor-pointer rounded-2xl border p-3.5 transition"
                        >
                            <input type="radio" name="role" value="worker" x-model="role" class="sr-only">
                            <p class="font-heading text-sm font-bold text-slate-900">Worker / Talent</p>
                            <p class="mt-0.5 text-xs text-slate-500">Ambil proyek Agency &amp; tarik saldo</p>
                        </label>
                    </div>
                    @error('role')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        placeholder="Contoh: Budi Santoso"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div x-cloak x-show="role === 'worker'" x-transition>
                    <label for="alias_name" class="block text-sm font-semibold text-slate-700">
                        Nama Alias Worker <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <input
                        id="alias_name"
                        name="alias_name"
                        type="text"
                        value="{{ old('alias_name') }}"
                        placeholder="Contoh: DevCraft #12 (untuk privasi di hadapan klien)"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                    >
                    @error('alias_name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@email.com"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-sm font-semibold text-slate-700">No. WhatsApp</label>
                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="text"
                            value="{{ old('whatsapp') }}"
                            required
                            placeholder="62812xxxxxxxx"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                        >
                        @error('whatsapp')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="Min. 8 karakter"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            placeholder="Ulangi kata sandi"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700"
                >
                    Buat Akun Talentopia
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Sudah terdaftar?
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</section>
@endsection
