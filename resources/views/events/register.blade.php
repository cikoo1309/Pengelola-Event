@extends('layouts.app')

@section('title', 'Registrasi '.$event->title)

@section('content')
    <section class="relative z-10 mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <a href="{{ route('home') }}" class="text-sm text-zinc-400 hover:text-white">← Kembali ke daftar event</a>
        <div class="mt-5 rounded-3xl border border-white/10 bg-zinc-950 p-6 sm:p-9">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Form registrasi</p>
            <h1 class="mt-2 font-manrope text-2xl font-bold text-white">{{ $event->title }}</h1>
            <p class="mt-3 text-sm text-zinc-400">{{ $event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB · {{ $event->venue }}</p>
            @if ($event->description)
                <p class="mt-4 text-sm leading-6 text-zinc-300">{{ $event->description }}</p>
            @endif

            <form method="POST" action="{{ route('registrations.store', $event) }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-zinc-200">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white outline-none focus:border-[#ef233c]" />
                    @error('name') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-zinc-200">Email aktif</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white outline-none focus:border-[#ef233c]" />
                    <p class="mt-2 text-xs text-zinc-500">Tiket dan QR check-in akan dikirim ke alamat ini.</p>
                    @error('email') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-full bg-[#ef233c] px-6 py-3.5 text-sm font-bold text-white transition hover:bg-red-600">
                    Daftar dan kirim tiket QR
                </button>
            </form>
        </div>
    </section>
@endsection
