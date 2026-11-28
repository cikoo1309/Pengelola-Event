@extends('layouts.app')

@section('title', 'Scanner Panitia - '.$event->title)

@section('content')
    <section class="relative z-10 mx-auto max-w-xl space-y-5 px-4 py-8">
        <div class="rounded-3xl border border-white/10 bg-zinc-950 p-6">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Scanner panitia</p>
            <h1 class="mt-2 font-manrope text-xl font-bold text-white">{{ $event->title }}</h1>
            <p class="mt-2 text-xs text-zinc-400">{{ $event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB · {{ $event->venue }}</p>
        </div>

        <div class="rounded-3xl border border-white/10 bg-zinc-950 p-5">
            <label for="attendance-action" class="mb-2 block text-sm font-semibold text-white">Jenis kehadiran</label>
            <select id="attendance-action" class="w-full rounded-xl border border-white/10 bg-black px-4 py-3 text-sm text-white">
                <option value="check_in">Absen masuk</option>
                <option value="check_out">Absen pulang</option>
            </select>

            <div class="mt-4 rounded-2xl bg-black p-2" data-attendance-url="{{ route('scanner.attendance', $token) }}">
                <div id="qr-reader" class="overflow-hidden rounded-xl"></div>
            </div>
            <div class="mt-3 flex gap-2">
                <button id="start-scanner" type="button" class="flex-1 rounded-full bg-[#ef233c] px-4 py-3 text-sm font-bold text-white hover:bg-red-600">Buka kamera</button>
                <button id="stop-scanner" type="button" disabled class="flex-1 rounded-full border border-white/15 px-4 py-3 text-sm font-semibold text-zinc-300 disabled:opacity-40">Tutup kamera</button>
            </div>
            <p id="camera-message" role="status" class="mt-3 text-xs text-zinc-400">Kamera memerlukan izin browser dan HTTPS (localhost diperbolehkan).</p>
        </div>

        <form id="manual-scan-form" class="rounded-3xl border border-white/10 bg-zinc-950 p-5">
            <label for="manual-ticket-token" class="mb-2 block text-sm font-semibold text-white">Input kode QR manual</label>
            <div class="flex gap-2">
                <input id="manual-ticket-token" minlength="8" maxlength="8" required autocomplete="off" autocapitalize="characters" spellcheck="false" class="min-w-0 flex-1 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 font-mono text-xs uppercase tracking-widest text-white" placeholder="Kode tiket 8 karakter">
                <button class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white hover:border-[#ef233c]">Proses</button>
            </div>
        </form>

        <div id="scan-result" role="status" aria-live="polite" class="hidden rounded-2xl border border-white/10 bg-zinc-950 p-4 text-sm text-zinc-200"></div>
    </section>
@endsection
