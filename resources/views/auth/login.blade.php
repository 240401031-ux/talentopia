@extends('layouts.app')

@section('title', 'Masuk — Talentopia')

@section('content')
<section class="relative overflow-hidden bg-slate-50 py-14 sm:py-20">
    <div class="pointer-events-none absolute -top-20 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-blue-100/70 blur-3xl"></div>

    <div class="relative mx-auto max-w-md px-4 sm:px-6" x-data="{ email: @js(old('email', '')), password: '' }">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-8 shadow-xl shadow-blue-950/5">
            <div class="text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                    Portal Multi-Role
                </span>
                <h1 class="mt-4 font-heading text-2xl font-extrabold tracking-tight text-slate-900">
                    Masuk ke Talentopia
                </h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    Akses dashboard Customer, Worker, Booster, QC, atau Admin.
                </p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        x-model="email"
                        required
                        autofocus
                        placeholder="nama@talentopia.id"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        x-model="password"
                        required
                        placeholder="••••••••"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/10"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600"
                        >
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">
                        Belum punya akun?
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700"
                >
                    Masuk Sekarang
                </button>
            </form>

            {{-- Quick Demo Login Helper --}}
            <div class="mt-7 border-t border-slate-100 pt-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Akun Demo (Klik untuk isi otomatis)
                </p>
                <div class="mt-2.5 flex flex-wrap gap-1.5">
                    @foreach ([
                        ['label' => 'Admin', 'email' => 'admin@talentopia.id'],
                        ['label' => 'QC', 'email' => 'qc@talentopia.id'],
                        ['label' => 'Worker', 'email' => 'worker@talentopia.id'],
                        ['label' => 'Booster', 'email' => 'booster@talentopia.id'],
                        ['label' => 'Customer', 'email' => 'customer@talentopia.id'],
                    ] as $demo)
                        <button
                            type="button"
                            @click="email = '{{ $demo['email'] }}'; password = 'password'"
                            class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700"
                        >
                            {{ $demo['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
