@extends('layouts.app')

@section('title', 'Verifikasi Sertifikat')

@section('content')
    <section class="relative z-10 mx-auto max-w-2xl px-4 py-12">
        <div class="rounded-3xl border border-emerald-500/30 bg-zinc-950 p-7 sm:p-9">
            <span class="rounded-full bg-emerald-500/10 px-3 py-1.5 text-xs font-bold text-emerald-300">Sertifikat terverifikasi</span>
            <h1 class="mt-5 font-manrope text-2xl font-bold text-white">{{ $registration->name }}</h1>
            <p class="mt-2 text-sm text-zinc-400">Berpartisipasi dalam <span class="font-semibold text-[#ef233c]">{{ $registration->event->title }}</span>.</p>
            <dl class="mt-6 grid gap-4 border-t border-white/10 pt-5 text-sm sm:grid-cols-2">
                <div><dt class="text-zinc-500">Nomor sertifikat</dt><dd class="mt-1 font-mono text-white">{{ $registration->certificate_number }}</dd></div>
                <div><dt class="text-zinc-500">Tanggal acara</dt><dd class="mt-1 text-white">{{ $registration->event->starts_at->locale('id')->translatedFormat('d F Y') }}</dd></div>
                <div><dt class="text-zinc-500">Check-in</dt><dd class="mt-1 text-white">{{ $registration->checked_in_at->format('d/m/Y H:i') }}</dd></div>
                <div><dt class="text-zinc-500">Rating survei</dt><dd class="mt-1 text-white">{{ $registration->feedback_rating }} / 5</dd></div>
            </dl>
        </div>
    </section>
@endsection
