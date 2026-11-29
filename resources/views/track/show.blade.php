@extends('layouts.app')

@section('title', 'Lacak ' . $order->invoice_code . ' — Talentopia')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white py-10 px-4">
<div class="max-w-3xl mx-auto">

    {{-- Back --}}
    <a href="{{ route('track.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 text-sm font-medium mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Lacak pesanan lain
    </a>

    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- ── Order Header Card ─────────────────────────────────────────────── --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-blue-200 text-xs font-medium uppercase tracking-widest mb-1">Kode Invoice</p>
                    <h1 class="font-heading text-2xl font-extrabold text-white tracking-wide">{{ $order->invoice_code }}</h1>
                </div>
                <div class="flex flex-col items-end gap-2">
                    {{-- Pillar badge --}}
                    <span class="inline-flex items-center gap-1.5 bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full backdrop-blur-sm">
                        {{ $order->pillar === 'agency' ? '💼 Agency' : '🎮 Arena' }}
                    </span>
                    {{-- Status --}}
                    @php $st = $statusLabels[$order->status] ?? ['label' => $order->status, 'color' => 'text-slate-600', 'bg' => 'bg-slate-50']; @endphp
                    <span class="inline-block {{ $st['bg'] }} {{ $st['color'] }} text-xs font-bold px-3 py-1 rounded-full border border-current/20">
                        {{ $st['label'] }}
                    </span>
                    {{-- Payment --}}
                    @php $pt = $paymentLabels[$order->payment_status] ?? ['label' => $order->payment_status, 'color' => 'text-slate-600']; @endphp
                    <span class="text-xs font-semibold {{ $pt['color'] }}">
                        💳 {{ $pt['label'] }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Order Info --}}
        <div class="p-8 grid sm:grid-cols-2 gap-x-10 gap-y-4 text-sm">
            <div>
                <span class="text-slate-400 block text-xs font-medium uppercase tracking-widest mb-1">Layanan</span>
                <span class="font-semibold text-slate-900">{{ $order->service->name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-xs font-medium uppercase tracking-widest mb-1">Jumlah</span>
                <span class="font-semibold text-slate-900">{{ $order->quantity }} {{ $order->service->unit_type }}</span>
            </div>
            @if($order->urgency_level)
            <div>
                <span class="text-slate-400 block text-xs font-medium uppercase tracking-widest mb-1">Urgensi</span>
                <span class="font-semibold text-slate-900 capitalize">{{ $order->urgency_level }}</span>
            </div>
            @endif
            @if($order->deadline)
            <div>
                <span class="text-slate-400 block text-xs font-medium uppercase tracking-widest mb-1">Deadline</span>
                <span class="font-semibold text-slate-900">{{ $order->deadline->format('d M Y, H:i') }} WIB</span>
            </div>
            @endif
            <div>
                <span class="text-slate-400 block text-xs font-medium uppercase tracking-widest mb-1">Nama Klien</span>
                <span class="font-semibold text-slate-900">{{ $order->customer_name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-xs font-medium uppercase tracking-widest mb-1">WhatsApp Klien</span>
                @php
                    $wa = $order->customer_whatsapp;
                    $maskedWa = strlen($wa) > 6
                        ? substr($wa, 0, 4) . str_repeat('*', strlen($wa) - 6) . substr($wa, -2)
                        : '****';
                @endphp
                <span class="font-semibold text-slate-900 font-mono">{{ $maskedWa }}</span>
            </div>
            @if($order->total_price)
            <div class="sm:col-span-2 border-t border-slate-100 pt-4 flex justify-between items-center">
                <span class="text-slate-500 font-medium">Total Pembayaran</span>
                <span class="font-heading font-extrabold text-blue-700 text-xl">
                    Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                </span>
            </div>
            @endif
        </div>

        {{-- Worker Info --}}
        @if($order->worker)
        <div class="border-t border-slate-100 px-8 py-5 bg-blue-50/60 flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-heading font-bold text-sm">
                {{ substr($order->worker->alias_name ?? $order->worker->name, 0, 2) }}
            </div>
            <div>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">
                    {{ $order->pillar === 'arena' ? 'Booster' : 'Worker' }} Talentopia
                </p>
                <p class="font-semibold text-slate-900">
                    {{ $order->worker->alias_name ?? ('Talent #' . $order->worker->id) }}
                </p>
            </div>
            <span class="ml-auto inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">
                ✓ Talent Terverifikasi
            </span>
        </div>
        @endif
    </div>

    {{-- ── Action Buttons ───────────────────────────────────────────────── --}}
    <div class="flex flex-wrap gap-3 mb-8">
        {{-- Pay now --}}
        @if($order->payment_status === 'unpaid')
        <a href="{{ route('checkout.show', $order->invoice_code) }}"
            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            Selesaikan Pembayaran
        </a>
        @endif

        {{-- Download result --}}
        @if($order->status === 'completed' && $order->pillar === 'agency' && $order->detail?->result_file_path)
        <a href="{{ asset('storage/' . $order->detail->result_file_path) }}"
            download
            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-6 py-3 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Unduh Hasil Karya
        </a>
        @endif

        {{-- WhatsApp --}}
        <a href="https://wa.me/6281275001001?text=Halo+Admin,+saya+ingin+menanyakan+order+{{ $order->invoice_code }}"
            target="_blank"
            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 border-2 border-slate-200 hover:border-green-400 text-slate-600 hover:text-green-600 font-semibold px-6 py-3 rounded-xl transition-all">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.133.558 4.133 1.535 5.869L0 24l6.299-1.654A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.084-1.42l-.364-.218-3.742.982.999-3.648-.238-.374A9.818 9.818 0 012.182 12C2.182 6.577 6.577 2.182 12 2.182S21.818 6.577 21.818 12 17.423 21.818 12 21.818z"/></svg>
            Hubungi Admin
        </a>
    </div>

    {{-- ── Order Timeline ────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-lg p-8">
        <h2 class="font-heading font-bold text-slate-900 text-xl mb-8 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Timeline Progres
        </h2>

        @if($order->logs->isEmpty())
        <div class="text-center py-10 text-slate-400">
            <svg class="w-10 h-10 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p>Belum ada log aktivitas.</p>
        </div>
        @else
        <div class="relative">
            {{-- Vertical line --}}
            <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-blue-100 rounded-full"></div>

            <div class="space-y-8">
                @foreach($order->logs as $index => $log)
                <div class="relative flex gap-5">
                    {{-- Dot --}}
                    <div class="flex-shrink-0 w-10 h-10 rounded-full border-2 flex items-center justify-center z-10
                        {{ $index === 0 ? 'bg-blue-600 border-blue-600' : 'bg-white border-blue-200' }}"
                    >
                        @if($index === 0)
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <div class="w-2 h-2 bg-blue-300 rounded-full"></div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 pb-2">
                        <div class="flex flex-wrap items-baseline gap-2 mb-1">
                            <span class="font-heading font-bold text-slate-900 text-base">{{ $log->status_label }}</span>
                            <span class="text-xs text-slate-400">
                                {{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        @if($log->notes)
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $log->notes }}</p>
                        @endif
                        @if($log->updater)
                        <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            oleh {{ $log->updater->alias_name ?? 'Admin Talentopia' }}
                        </p>
                        @endif
                        @if($log->proof_image_path)
                        <div class="mt-3">
                            <img
                                src="{{ asset('storage/' . $log->proof_image_path) }}"
                                alt="Bukti progres"
                                class="max-h-48 rounded-xl border border-slate-200 shadow-sm"
                                loading="lazy"
                            >
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
</div>
@endsection
