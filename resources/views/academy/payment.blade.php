@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran Academy — Talentopia')

@section('content')
<section class="bg-gradient-to-b from-sky-50/70 to-white py-14 sm:py-20">
    <div class="mx-auto max-w-2xl px-4 sm:px-6" x-data="{ method: 'qris' }">
        <div class="rounded-3xl border border-sky-100 bg-white p-8 shadow-xl shadow-blue-950/5">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-5">
                <div>
                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700 ring-1 ring-inset ring-amber-500/20">
                        Menunggu Konfirmasi Pembayaran
                    </span>
                    <h1 class="mt-3 font-heading text-2xl font-extrabold text-slate-900">
                        Checkout Talentopia Academy
                    </h1>
                </div>

                <span class="rounded-xl bg-blue-50 px-3 py-1.5 font-mono text-xs font-bold text-blue-700">
                    ENR-{{ str_pad((string) $enrollment->id, 5, '0', STR_PAD_LEFT) }}
                </span>
            </div>

            {{-- Summary Box --}}
            <div class="mt-6 rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Program Dipilih</p>
                <h2 class="mt-1 font-heading text-lg font-bold text-slate-900">
                    {{ $enrollment->courseEvent->title }}
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Mentor: {{ $enrollment->courseEvent->mentor_name }} &bull;
                    {{ $enrollment->courseEvent->schedule->translatedFormat('d M Y • H:i') }} WIB
                </p>

                <div class="mt-4 flex items-center justify-between border-t border-slate-200/80 pt-4">
                    <span class="text-sm font-medium text-slate-600">Total Pembayaran</span>
                    <span class="font-heading text-2xl font-extrabold text-blue-700">
                        Rp{{ number_format((float) $enrollment->courseEvent->price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Simulated Payment Form --}}
            <form method="POST" action="{{ route('academy.payment.confirm', $enrollment) }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-800">Pilih Metode Pembayaran (Simulasi Demo)</label>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ([
                            ['id' => 'qris', 'name' => 'QRIS Instant', 'detail' => 'Scan QRIS semua e-wallet & m-banking'],
                            ['id' => 'va_brk', 'name' => 'VA Bank Riau Kepri Syariah', 'detail' => 'Virtual Account 8801 0812 7500 1001'],
                            ['id' => 'va_bca', 'name' => 'Virtual Account BCA', 'detail' => 'No. VA 3901 0812 7500 1001'],
                            ['id' => 'va_mandiri', 'name' => 'Virtual Account Mandiri', 'detail' => 'No. VA 8950 0812 7500 1001'],
                        ] as $opt)
                            <label
                                @click="method = '{{ $opt['id'] }}'"
                                :class="method === '{{ $opt['id'] }}' ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-600/20' : 'border-slate-200 hover:border-slate-300'"
                                class="cursor-pointer rounded-2xl border p-4 transition"
                            >
                                <input type="radio" name="payment_method" value="{{ $opt['id'] }}" x-model="method" class="sr-only">
                                <p class="font-heading text-sm font-bold text-slate-900">{{ $opt['name'] }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $opt['detail'] }}</p>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Dummy QRIS Preview Box --}}
                <div x-show="method === 'qris'" x-transition class="rounded-2xl border border-dashed border-sky-300 bg-sky-50/60 p-5 text-center">
                    <div class="mx-auto flex h-32 w-32 items-center justify-center rounded-2xl border border-slate-200 bg-white shadow-xs">
                        <svg class="h-20 w-20 text-slate-800" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                        </svg>
                    </div>
                    <p class="mt-3 text-xs font-semibold text-slate-700">QRIS Simulasi Demo — Talentopia Academy Riau</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <a
                        href="{{ route('academy.index') }}"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        &larr; Kembali ke Academy
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-gradient-to-r from-blue-600 to-teal-500 px-6 py-3 text-sm font-bold text-white shadow-md shadow-blue-600/20 transition hover:opacity-95"
                    >
                        Konfirmasi Pembayaran (Simulasi Paid)
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
