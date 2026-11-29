@extends('layouts.app')

@section('title', $title.' — Talentopia')

@section('content')
<section class="bg-slate-50 py-20">
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
            {{ $badge ?? 'Modul Talentopia' }}
        </span>
        <h1 class="mt-4 font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
            {{ $title }}
        </h1>
        <p class="mt-3 text-base leading-relaxed text-slate-600">
            {{ $description }}
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ route('home') }}"
                class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
            >
                Kembali ke Beranda
            </a>
            <a
                href="https://wa.me/6281275001001?text=Halo%20Admin%20Talentopia%2C%20saya%20ingin%20bertanya%20mengenai%20{{ urlencode($title) }}."
                target="_blank"
                rel="noopener noreferrer"
                class="rounded-xl border border-blue-600/30 bg-white px-5 py-2.5 text-sm font-semibold text-blue-600 transition hover:bg-blue-50"
            >
                Hubungi WhatsApp Resmi
            </a>
        </div>
    </div>
</section>
@endsection
