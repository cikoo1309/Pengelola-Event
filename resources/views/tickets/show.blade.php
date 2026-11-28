@extends('layouts.app')

@section('title', 'Tiket '.$registration->event->title)

@section('content')
    <section class="relative z-10 mx-auto max-w-4xl space-y-5 px-4 py-8 sm:px-6">
        <div class="rounded-3xl border border-white/10 bg-zinc-950 p-6 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Tiket peserta</p>
            <div class="mt-4 flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="font-manrope text-2xl font-bold text-white">{{ $registration->event->title }}</h1>
                    <p class="mt-2 text-sm text-zinc-400">{{ $registration->event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB</p>
                    <p class="mt-1 text-sm text-zinc-400">{{ $registration->event->venue }}</p>
                    <dl class="mt-6 space-y-2 text-sm">
                        <div><dt class="inline text-zinc-500">Nama: </dt><dd class="inline font-semibold text-white">{{ $registration->name }}</dd></div>
                        <div><dt class="inline text-zinc-500">Email: </dt><dd class="inline text-zinc-300">{{ $registration->email }}</dd></div>
                        <div><dt class="inline text-zinc-500">Status: </dt><dd class="inline text-zinc-300">
                            @if ($registration->checked_out_at)
                                Sudah absen pulang
                            @elseif ($registration->checked_in_at)
                                Sudah absen masuk
                            @else
                                Belum check-in
                            @endif
                        </dd></div>
                    </dl>
                    <div class="mt-5 max-w-md rounded-2xl border border-white/10 bg-black/40 p-3.5">
                        <p class="text-xs font-semibold text-zinc-300">Kode QR manual (8 karakter)</p>
                        <p class="mt-1.5 select-all font-mono text-base font-bold tracking-[0.2em] text-white">{{ $registration->manual_code }}</p>
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-3 text-center">
                    <img src="{{ $qrDataUri }}" alt="QR tiket peserta" width="220" height="220" class="h-44 w-44 sm:h-52 sm:w-52">
                    <p class="mt-2 text-xs font-semibold text-zinc-900">Tunjukkan QR ini ke panitia</p>
                </div>
            </div>
        </div>

        @if (session('status'))
            <p class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-200">{{ session('status') }}</p>
        @endif
        @if (session('email_error'))
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                <p>{{ session('email_error') }}</p>
            </div>
        @endif
        @if (session('survey_email_error'))
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                <p>{{ session('survey_email_error') }}</p>
            </div>
        @endif
        @if (session('certificate_email_error'))
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                <p>{{ session('certificate_email_error') }}</p>
            </div>
        @endif
        <form method="POST" action="{{ route('tickets.email', $token) }}">
            @csrf
            <button class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-zinc-200 hover:border-[#ef233c]">Kirim ulang QR ke email terdaftar</button>
        </form>

        @if (! $registration->checked_out_at)
            <div class="rounded-3xl border border-white/10 bg-zinc-950 p-6">
                <h2 class="font-semibold text-white">Survei dan sertifikat belum tersedia</h2>
                <p class="mt-2 text-sm text-zinc-400">Link Google Form dan e-sertifikat PDF akan dikirim ke email setelah panitia mencatat absen pulang.</p>
            </div>
        @else
            <div class="rounded-3xl border border-emerald-500/30 bg-zinc-950 p-6">
                <p class="font-semibold text-emerald-300">Survei dan e-sertifikat tersedia</p>
                <p class="mt-2 text-sm text-zinc-400">Isi survei melalui Google Form. E-sertifikat PDF sudah dikirim ke email setelah absen pulang.</p>
                <p class="mt-2 text-sm text-zinc-400">Nomor sertifikat: <span class="font-mono text-white">{{ $registration->certificate_number }}</span></p>
                <a href="{{ $surveyUrl }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex rounded-full border border-white/15 px-5 py-3 text-sm font-semibold text-white hover:border-[#ef233c]">Isi survei Google Form</a>
                <a href="{{ route('tickets.certificate', $token) }}" class="mt-4 inline-flex rounded-full bg-emerald-400 px-5 py-3 text-sm font-bold text-black hover:bg-emerald-300">Unduh sertifikat PDF</a>
                <a href="{{ route('certificates.verify', $registration->certificate_number) }}" class="ml-2 inline-flex rounded-full border border-white/15 px-5 py-3 text-sm text-white hover:border-[#ef233c]">Verifikasi publik</a>
                <form method="POST" action="{{ route('tickets.certificate.email', $token) }}" class="mt-4">
                    @csrf
                    <button class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-zinc-200 hover:border-[#ef233c]">Kirim ulang link survei dan e-sertifikat</button>
                </form>
            </div>
        @endif
    </section>
@endsection
