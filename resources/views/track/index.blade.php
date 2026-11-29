@extends('layouts.app')

@section('title', 'Lacak Pesanan Talentopia')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">

    {{-- Hero --}}
    <section class="bg-gradient-to-br from-blue-700 to-blue-800 py-20 px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-2 bg-white/15 text-white text-sm font-semibold px-4 py-1.5 rounded-full mb-6 backdrop-blur-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Order Tracking System
            </span>
            <h1 class="font-heading text-4xl md:text-5xl font-extrabold text-white mb-4">
                Lacak Pesanan Talentopia
            </h1>
            <p class="text-blue-200 text-lg">
                Masukkan kode invoice untuk memantau status pengerjaan dan timeline progres terbaru secara real-time.
            </p>
        </div>
    </section>

    {{-- Search Form --}}
    <section class="max-w-2xl mx-auto px-4 -mt-8 relative z-10">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8">

            @if(session('error'))
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 flex items-start gap-3">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <form action="{{ route('track.search') }}" method="POST" x-data="{ invoice: '' }">
                @csrf
                <label for="invoice_code" class="block text-sm font-semibold text-slate-700 mb-2">
                    Kode Invoice
                </label>
                <div class="flex gap-3">
                    <input
                        type="text"
                        id="invoice_code"
                        name="invoice_code"
                        x-model="invoice"
                        placeholder="Contoh: TLP-AGY-20260001"
                        value="{{ old('invoice_code') }}"
                        class="flex-1 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase @error('invoice_code') border-red-400 @enderror"
                        style="text-transform: uppercase"
                    >
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Lacak
                    </button>
                </div>
                @error('invoice_code')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </form>

            {{-- Quick Fill Buttons --}}
            <div
                class="mt-5 pt-5 border-t border-slate-100"
                x-data="{ fill(code) { document.getElementById('invoice_code').value = code; } }"
            >
                <p class="text-xs text-slate-400 font-medium mb-3">🔍 Coba dengan data demo:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['TLP-AGY-20260001', 'TLP-ARN-20260001'] as $demo)
                    <button
                        type="button"
                        @click="fill('{{ $demo }}')"
                        class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-mono font-semibold px-3 py-1.5 rounded-lg transition-colors"
                    >{{ $demo }}</button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="max-w-4xl mx-auto px-4 py-16">
        <h2 class="font-heading text-2xl font-bold text-slate-900 text-center mb-10">Cara Lacak Pesanan</h2>
        <div class="grid sm:grid-cols-3 gap-6">
            @foreach([
                ['01', '📋', 'Masukkan Kode Invoice', 'Gunakan kode invoice format TLP-AGY-... atau TLP-ARN-... yang dikirim ke WhatsApp Anda saat order dibuat.'],
                ['02', '📊', 'Lihat Timeline Progres', 'Pantau setiap tahap pengerjaan: dari konfirmasi pembayaran, proses boosting/pengerjaan, hingga QC review.'],
                ['03', '📥', 'Unduh Hasil Karya', 'Setelah status Selesai, unduh file hasil pengerjaan (khusus Agency) langsung dari halaman tracking.'],
            ] as [$num, $icon, $title, $desc])
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 text-center">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl">{{ $icon }}</div>
                <span class="inline-block text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-full mb-2">Step {{ $num }}</span>
                <h3 class="font-heading font-bold text-slate-900 mb-2">{{ $title }}</h3>
                <p class="text-slate-500 text-sm">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
