@extends('layouts.app')

@section('title', 'Dashboard — Talentopia')

@section('content')
<section class="bg-slate-50 py-12 sm:py-16">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-center">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-blue-700">
                        Role: {{ auth()->user()->role }}
                    </span>
                    <h1 class="mt-3 font-heading text-2xl font-extrabold text-slate-900">
                        Halo, {{ auth()->user()->name }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ auth()->user()->email }} &bull; WhatsApp: {{ auth()->user()->whatsapp ?? '-' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-100"
                    >
                        Keluar Akun
                    </button>
                </form>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Verifikasi</p>
                    <p class="mt-2 font-heading text-lg font-bold text-slate-900">
                        {{ auth()->user()->is_verified ? 'Terverifikasi Skylabyu' : 'Menunggu Verifikasi' }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saldo Wallet</p>
                    <p class="mt-2 font-heading text-lg font-bold text-blue-700">
                        Rp{{ number_format((float) auth()->user()->wallet_balance, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alias Publik</p>
                    <p class="mt-2 font-heading text-lg font-bold text-slate-900">
                        {{ auth()->user()->displayAlias() }}
                    </p>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/60 p-5 text-sm text-blue-900">
                <p class="font-semibold">Akses Panel Multi-Role (Dilindungi RoleMiddleware):</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                            Panel Admin
                        </a>
                    @elseif (auth()->user()->role === 'qc')
                        <a href="{{ route('qc.dashboard') }}" class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                            Panel Quality Control
                        </a>
                    @elseif (in_array(auth()->user()->role, ['worker', 'booster'], true))
                        <a href="{{ route('talent.dashboard') }}" class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                            Panel Worker / Booster
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                            Panel Customer
                        </a>
                    @endif
                    <a href="{{ route('track.index') }}" class="rounded-xl border border-blue-200 bg-white px-3.5 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                        Lacak Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
