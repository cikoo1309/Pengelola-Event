@extends('layouts.app')

@section('title', 'Panel Panitia')

@section('content')
    <section data-admin-dashboard class="relative z-10 mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Panel panitia</p>
                <h1 class="mt-1 font-manrope text-2xl font-bold text-white">Dashboard Panitia</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    data-admin-collapse-all
                    data-cta-enhanced="true"
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-300 transition hover:border-[#ef233c]/50 hover:text-white"
                >
                    Minimize semua
                </button>
                <button
                    type="button"
                    data-admin-expand-all
                    data-cta-enhanced="true"
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-300 transition hover:border-[#ef233c]/50 hover:text-white"
                >
                    Buka semua
                </button>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-zinc-300">
                    {{ auth()->user()->name }} · Panitia
                </span>
            </div>
        </div>

        @if (session('email_error'))
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                {{ session('email_error') }}
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-zinc-950 p-5">
                <p class="text-xs text-zinc-400">Total pendaftar</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ $totalRegistrations }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-zinc-950 p-5">
                <p class="text-xs text-zinc-400">Peserta sudah masuk</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ $totalCheckIns }}</p>
            </div>
        </div>

        @include('partials.qr-scanner', ['events' => $events])

        @include('partials.participant-crud', [
            'routePrefix' => 'panitia',
            'events' => $events,
            'registrations' => $registrations,
            'participantSearch' => $participantSearch,
            'participantEventId' => $participantEventId,
        ])
    </section>
@endsection
