<section
    data-admin-section="qr-scanner"
    class="rounded-3xl border border-white/10 bg-zinc-950 p-5 sm:p-7"
>
    <div class="admin-section-header flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="font-manrope text-lg font-bold text-white">QR Scanner Kehadiran</h2>
                <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">{{ $events->count() }} event</span>
            </div>
            <p class="mt-1 text-sm text-zinc-400">Pindai QR peserta dengan kamera atau masukkan kode tiket 8 karakter secara manual.</p>
        </div>
        <button
            type="button"
            data-admin-section-toggle
            data-cta-enhanced="true"
            aria-expanded="true"
            aria-controls="section-body-qr-scanner"
            class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
        >
            <span data-toggle-label>Minimize</span>
            <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </button>
    </div>

    <div id="section-body-qr-scanner" data-admin-section-body class="admin-section-body">
        <div class="admin-section-inner">
            <div class="pt-5">
                @if ($events->isEmpty())
                    <p class="rounded-2xl border border-white/10 bg-black/40 p-5 text-sm text-zinc-400">Belum ada event aktif untuk dipindai.</p>
                @else
                    <div class="grid gap-5 lg:grid-cols-2">
                        <div class="space-y-4 rounded-2xl border border-white/10 bg-black/40 p-4 sm:p-5">
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="text-xs text-zinc-300">Event yang dipindai
                                    <select id="scanner-event-select" class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950 px-3 py-2.5 text-sm text-white">
                                        @foreach ($events as $scannerEvent)
                                            <option
                                                value="{{ $scannerEvent->id }}"
                                                data-attendance-url="{{ route('panitia.scanner.attendance', $scannerEvent) }}"
                                            >
                                                {{ $scannerEvent->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </label>
                                <label for="attendance-action" class="text-xs text-zinc-300">Jenis kehadiran
                                    <select id="attendance-action" class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950 px-3 py-2.5 text-sm text-white">
                                        <option value="check_in">Absen masuk</option>
                                        <option value="check_out">Absen pulang</option>
                                    </select>
                                </label>
                            </div>

                            <div class="rounded-2xl bg-black p-2" data-attendance-url="{{ route('panitia.scanner.attendance', $events->first()) }}">
                                <div id="qr-reader" class="overflow-hidden rounded-xl"></div>
                            </div>

                            <div class="flex gap-2">
                                <button id="start-scanner" type="button" class="flex-1 rounded-full bg-[#ef233c] px-4 py-3 text-sm font-bold text-white hover:bg-red-600">Buka kamera</button>
                                <button id="stop-scanner" type="button" disabled class="flex-1 rounded-full border border-white/15 px-4 py-3 text-sm font-semibold text-zinc-300 disabled:opacity-40">Tutup kamera</button>
                            </div>
                            <p id="camera-message" role="status" class="text-xs text-zinc-400">Kamera memerlukan izin browser dan HTTPS (localhost diperbolehkan).</p>
                        </div>

                        <div class="space-y-4">
                            <form id="manual-scan-form" class="rounded-2xl border border-white/10 bg-black/40 p-4 sm:p-5">
                                <label for="manual-ticket-token" class="mb-2 block text-sm font-semibold text-white">Input kode QR manual</label>
                                <p class="mb-3 text-xs text-zinc-400">Masukkan 8 karakter kode tiket yang tertera di email atau halaman tiket peserta.</p>
                                <div class="flex gap-2">
                                    <input
                                        id="manual-ticket-token"
                                        minlength="8"
                                        maxlength="8"
                                        required
                                        autocomplete="off"
                                        autocapitalize="characters"
                                        spellcheck="false"
                                        class="min-w-0 flex-1 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 font-mono text-xs uppercase tracking-widest text-white"
                                        placeholder="Kode tiket 8 karakter"
                                    >
                                    <button class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white hover:border-[#ef233c]">Proses</button>
                                </div>
                            </form>

                            <div id="scan-result" role="status" aria-live="polite" class="hidden rounded-2xl border border-white/10 bg-black/40 p-4 text-sm text-zinc-200"></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
