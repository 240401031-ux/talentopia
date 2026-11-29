@extends('layouts.app')

@section('title', 'Pembayaran Escrow — ' . $order->invoice_code)

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white py-12 px-4">
<div class="max-w-2xl mx-auto">

    {{-- Back Link --}}
    <a href="{{ route('agency.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 text-sm font-medium mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    {{-- Invoice Header --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-200 text-sm font-medium">Kode Invoice</p>
                    <p class="font-heading text-2xl font-extrabold text-white tracking-wide">{{ $order->invoice_code }}</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-white/20 text-white text-sm font-bold px-4 py-2 rounded-full backdrop-blur-sm">
                    @if($order->pillar === 'agency')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Agency
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                        Arena
                    @endif
                </span>
            </div>
        </div>

        {{-- Order Summary Table --}}
        <div class="p-8">
            <h2 class="font-heading font-bold text-slate-900 text-lg mb-4">Ringkasan Pesanan</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-slate-50">
                    <span class="text-slate-500">Layanan</span>
                    <span class="font-semibold text-slate-900 text-right">{{ $order->service->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-50">
                    <span class="text-slate-500">Jumlah</span>
                    <span class="font-semibold text-slate-900">{{ $order->quantity }} {{ $order->service->unit_type }}</span>
                </div>
                @if($order->urgency_level)
                <div class="flex justify-between py-2 border-b border-slate-50">
                    <span class="text-slate-500">Urgensi</span>
                    <span class="font-semibold text-slate-900 capitalize">
                        {{ $order->urgency_level }}
                        @if($order->urgency_level === 'express') <span class="text-amber-600 text-xs">(+30%)</span>
                        @elseif($order->urgency_level === 'kilat') <span class="text-red-600 text-xs">(+60%)</span>
                        @endif
                    </span>
                </div>
                @endif
                @if($order->detail?->addons_json)
                <div class="flex justify-between py-2 border-b border-slate-50">
                    <span class="text-slate-500">Add-on</span>
                    <span class="font-semibold text-slate-900">
                        @php
                            $addonLabels = [
                                'plagiarism'    => 'Cek Plagiarisme (+Rp 15.000)',
                                'explanation'   => 'Catatan Penjelasan (+Rp 25.000)',
                                'hero_request'  => 'Request Hero (+20%)',
                                'mabar_vip'     => 'Mabar VIP (+30%)',
                                'express_queue' => 'Express Queue (+20%)',
                            ];
                        @endphp
                        {{ collect($order->detail->addons_json)->map(fn($a) => $addonLabels[$a] ?? $a)->implode(', ') }}
                    </span>
                </div>
                @endif
                @if($order->deadline)
                <div class="flex justify-between py-2 border-b border-slate-50">
                    <span class="text-slate-500">Deadline</span>
                    <span class="font-semibold text-slate-900">{{ $order->deadline->format('d M Y, H:i') }}</span>
                </div>
                @endif
                <div class="flex justify-between items-center pt-3">
                    <span class="font-heading font-bold text-slate-900 text-base">Total Pembayaran</span>
                    <span class="font-heading font-extrabold text-blue-700 text-2xl">
                        Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Escrow Info Banner --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl px-6 py-5 mb-6 flex items-start gap-4">
        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <div>
            <h3 class="font-heading font-bold text-blue-900 mb-1">Pembayaran Escrow Talentopia</h3>
            <p class="text-blue-700 text-sm leading-relaxed">
                Dana Anda <strong>tidak langsung diterima talent</strong> — tersimpan aman di rekening escrow Talentopia. Dana baru dicairkan ke talent setelah QC Komunitas Skylabyu memverifikasi hasil pengerjaan dan Anda menyetujui hasilnya.
            </p>
        </div>
    </div>

    {{-- Payment Form --}}
    <div
        class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden"
        x-data="{ selectedMethod: '' }"
    >
        <div class="px-8 py-6 border-b border-slate-100">
            <h2 class="font-heading font-bold text-slate-900 text-xl">Pilih Metode Pembayaran</h2>
        </div>
        <form action="{{ route('checkout.confirm', $order->invoice_code) }}" method="POST" class="p-8 space-y-6">
            @csrf

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-2xl p-4 text-sm text-red-600">
                {{ $errors->first('payment_method') }}
            </div>
            @endif

            {{-- Payment Methods --}}
            <div class="space-y-3">
                @foreach($paymentMethods as $key => $method)
                <label
                    class="flex items-center justify-between p-4 border-2 rounded-2xl cursor-pointer transition-all duration-150"
                    :class="selectedMethod === '{{ $key }}'
                        ? 'border-blue-500 bg-blue-50'
                        : 'border-slate-100 hover:border-blue-200'"
                >
                    <div class="flex items-center gap-3">
                        <input type="radio" name="payment_method" value="{{ $key }}" x-model="selectedMethod" class="accent-blue-600">
                        <div>
                            <span class="font-semibold text-slate-900 text-sm">{{ $method['name'] }}</span>
                            @if($method['code'])
                                <p class="text-xs text-slate-500 mt-0.5">No: {{ $method['code'] }}</p>
                            @endif
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full"
                        :class="selectedMethod === '{{ $key }}' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500'">
                        @if($method['icon'] === 'qr') QRIS
                        @elseif($method['icon'] === 'bank') VA
                        @else E-Wallet
                        @endif
                    </span>
                </label>
                @endforeach
            </div>

            {{-- Amount Display --}}
            <div class="bg-slate-50 rounded-2xl px-6 py-4 flex justify-between items-center">
                <span class="text-slate-500 font-medium">Jumlah Transfer</span>
                <span class="font-heading font-extrabold text-blue-700 text-2xl">
                    Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                </span>
            </div>

            {{-- Demo Payment Button --}}
            <div class="border-t border-slate-100 pt-6">
                <p class="text-center text-xs text-slate-400 mb-4 flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Ini adalah simulasi demo. Tidak ada transfer uang nyata.
                </p>
                <button
                    type="submit"
                    :disabled="!selectedMethod"
                    :class="selectedMethod
                        ? 'bg-emerald-500 hover:bg-emerald-600 text-white cursor-pointer shadow-lg shadow-emerald-100'
                        : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                    class="w-full py-4 rounded-2xl font-heading font-bold text-lg transition-all duration-200 flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simulasikan Pembayaran Berhasil (Demo)
                </button>
            </div>
        </form>
    </div>

    {{-- Help --}}
    <div class="mt-6 text-center text-sm text-slate-400">
        Ada kendala pembayaran?
        <a href="https://wa.me/6281275001001?text=Halo+Admin,+saya+butuh+bantuan+untuk+invoice+{{ $order->invoice_code }}"
            target="_blank"
            class="text-blue-600 font-semibold hover:underline">
            Hubungi Admin via WhatsApp
        </a>
    </div>
</div>
</div>
@endsection
