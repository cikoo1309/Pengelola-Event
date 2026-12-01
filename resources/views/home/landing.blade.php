<section class="relative z-10">
    <div class="mx-auto max-w-6xl px-4 py-8 text-center sm:px-6 sm:py-12">
        <span class="mb-5 inline-flex rounded-full border border-[#ef233c]/40 bg-[#ef233c]/10 px-4 py-1.5 text-xs font-semibold text-red-100">
            AIVENT Seminar AI 2026
        </span>
        <h1 class="font-manrope text-4xl font-extrabold tracking-tight text-white sm:text-6xl">
            <span id="landing-typing-line"></span><span id="landing-typing-accent" class="text-[#ef233c] inline-block relative"></span><span id="landing-typing-cursor" class="inline-block w-[3px] sm:w-[4px] h-[0.85em] bg-[#ef233c] ml-1 align-middle animate-caret hidden"></span>
        </h1>
        <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-zinc-400 sm:text-base">
            Pilih event, daftarkan email, dan tiket QR unik akan dikirim untuk check-in pada hari acara.
        </p>
    </div>

    <div id="event-mendatang" class="mx-auto max-w-6xl scroll-mt-24 px-4 pb-8 sm:px-6">
        <div class="mb-6 flex flex-col gap-5">
            <div>
                <h2 class="font-manrope text-2xl font-bold text-white">Event seminar</h2>
                <p class="mt-1 text-sm text-zinc-400">Cari berdasarkan judul, deskripsi, atau lokasi. Pilih tampilan kartu atau lihat semua event.</p>
            </div>
            <div data-event-browser class="grid gap-4 rounded-2xl border border-white/10 bg-zinc-950/80 p-4 sm:p-5">
                <label class="block text-xs font-medium text-zinc-300">
                    Cari event
                    <input
                        type="search"
                        data-event-search-input
                        placeholder="Contoh: seminar AI, coding, Jakarta..."
                        autocomplete="off"
                        class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-zinc-500 focus:border-[#ef233c]/60 focus:outline-none focus:ring-2 focus:ring-[#ef233c]/20"
                    >
                </label>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Mode tampilan event">
                        <button type="button" data-event-mode-button="upcoming" aria-pressed="true" class="rounded-full border border-[#ef233c]/50 bg-[#ef233c]/15 px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#ef233c]/25">
                            Kartu mendatang
                        </button>
                        <button type="button" data-event-mode-button="all" aria-pressed="false" class="rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-zinc-300 transition hover:border-[#ef233c]/50 hover:text-white">
                            Semua event
                        </button>
                    </div>
                    <p data-event-result-count aria-live="polite" class="text-xs text-zinc-400">{{ $events->count() }} event mendatang</p>
                </div>
            </div>
        </div>

        <div data-event-panel="upcoming">
            <div id="stacking-cards-wrapper" class="relative space-y-16 pb-16 sm:space-y-24">
            @forelse ($events as $event)
                <?php $stackIndex = $loop->index + 1; ?>
                <?php $stackTop = 76 + ($loop->index * 22); ?>
                <?php $stackSmTop = 88 + ($loop->index * 26); ?>
                <article data-event-item data-event-search="{{ $event->title }} {{ $event->description }} {{ $event->venue }}" class="stack-card top-[{{ $stackTop }}px] sm:top-[{{ $stackSmTop }}px] z-{{ $stackIndex }} group relative isolate overflow-hidden p-6 sm:p-9 border border-white/15 border-t-white/25 bg-[#0b0b0e] bg-gradient-to-br from-zinc-900 via-[#0b0b0e] to-black hover:border-[#ef233c]/60 rounded-3xl shadow-[0_-15px_40px_rgba(0,0,0,0.9)] mb-0">
                    @if ($event->image_path)
                        <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
                            <img src="{{ Storage::disk('public')->url($event->image_path) }}" alt="" class="h-full w-full object-cover opacity-40 mix-blend-screen transition duration-700 group-hover:scale-[1.03] group-hover:opacity-50">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#0b0b0e] via-[#0b0b0e]/85 to-[#0b0b0e]/25"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-[#0b0b0e]/20"></div>
                        </div>
                    @endif
                    <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                        <div class="max-w-3xl">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Seminar AI</p>
                            <h3 class="font-manrope text-xl font-bold text-white sm:text-2xl">{{ $event->title }}</h3>
                            @if ($event->description)
                                <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $event->description }}</p>
                            @endif
                            <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-xs text-zinc-300">
                                <span>{{ $event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB</span>
                                <span>{{ $event->venue }}</span>
                            </div>
                        </div>
                        <a href="{{ route('events.register', $event) }}" class="shiny-cta inline-flex shrink-0 items-center justify-center rounded-full bg-[#ef233c] px-6 py-3 text-sm font-bold text-white transition hover:bg-red-600">
                            Daftar event
                        </a>
                    </div>
                </article>
            @empty
                <div data-event-empty-state class="rounded-2xl border border-white/10 bg-zinc-950 p-8 text-center">
                    <p class="font-semibold text-white">Belum ada pendaftaran event yang dibuka.</p>
                    <p class="mt-2 text-sm text-zinc-400">Silakan cek kembali nanti.</p>
                </div>
            @endforelse
                <p data-event-no-results hidden class="rounded-2xl border border-white/10 bg-zinc-950 p-6 text-center text-sm text-zinc-400">Tidak ada event mendatang yang cocok dengan pencarian.</p>
            </div>
        </div>

        <div data-event-panel="all" hidden>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($allEvents as $event)
                    <article data-event-item data-event-search="{{ $event->title }} {{ $event->description }} {{ $event->venue }}" class="group relative isolate flex min-h-64 flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#0b0b0e] p-5 transition hover:-translate-y-1 hover:border-[#ef233c]/50">
                        @if ($event->image_path)
                            <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
                                <img src="{{ Storage::disk('public')->url($event->image_path) }}" alt="" class="h-full w-full object-cover opacity-35 mix-blend-screen transition duration-500 group-hover:scale-105 group-hover:opacity-45">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0b0b0e] via-[#0b0b0e]/85 to-[#0b0b0e]/35"></div>
                            </div>
                        @endif
                        <div class="relative z-10 flex h-full flex-1 flex-col">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#ef233c]">Seminar AI</span>
                                @if (! $event->starts_at->isFuture())
                                    <span class="rounded-full border border-white/10 bg-black/50 px-2.5 py-1 text-[10px] font-medium text-zinc-300">Selesai</span>
                                @elseif (! $event->registration_open)
                                    <span class="rounded-full border border-amber-400/20 bg-amber-400/10 px-2.5 py-1 text-[10px] font-medium text-amber-200">Pendaftaran ditutup</span>
                                @else
                                    <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2.5 py-1 text-[10px] font-medium text-emerald-200">Pendaftaran dibuka</span>
                                @endif
                            </div>
                            <h3 class="mt-4 font-manrope text-lg font-bold text-white">{{ $event->title }}</h3>
                            @if ($event->description)
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-zinc-300">{{ $event->description }}</p>
                            @endif
                            <div class="mt-auto flex flex-col gap-1 pt-5 text-xs text-zinc-300">
                                <span>{{ $event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB</span>
                                <span>{{ $event->venue }}</span>
                            </div>
                            @if ($event->starts_at->isFuture() && $event->registration_open)
                                <a href="{{ route('events.register', $event) }}" class="shiny-cta mt-4 inline-flex w-fit items-center justify-center rounded-full bg-[#ef233c] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-red-600">
                                    Daftar event
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <p data-event-empty-state class="rounded-2xl border border-white/10 bg-zinc-950 p-8 text-center text-sm text-zinc-400 sm:col-span-2 xl:col-span-3">Belum ada event yang tersedia.</p>
                @endforelse
                <p data-event-no-results hidden class="rounded-2xl border border-white/10 bg-zinc-950 p-6 text-center text-sm text-zinc-400 sm:col-span-2 xl:col-span-3">Tidak ada event yang cocok dengan pencarian.</p>
            </div>
        </div>
    </div>
</section>

@php
    $testimonialCards = $testimonials->values();
    $testimonialRows = [
        $testimonialCards,
        $testimonialCards->reverse()->values(),
    ];
@endphp

<section id="testimoni" class="testimonial-section relative z-10 scroll-mt-24 py-14 sm:py-20" aria-labelledby="testimonials-heading">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="mb-8 flex flex-col gap-3 sm:mb-10 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="testimonial-kicker">SUARA PENGGUNA</p>
                <h2 id="testimonials-heading" class="mt-2 font-manrope text-2xl font-bold sm:text-3xl">Apa kata pengguna tentang website ini?</h2>
            </div>
            <p class="max-w-md text-sm leading-6 text-zinc-400">Pendapat positif pengguna tentang kemudahan menemukan informasi seminar dan mendaftar.</p>
        </div>

        @if ($testimonialCards->isNotEmpty())
            <div class="testimonial-rails">
                @foreach ($testimonialRows as $rowIndex => $row)
                    <div class="testimonial-rail" role="list" aria-label="Testimoni pengguna baris {{ $rowIndex + 1 }}">
                        <div class="testimonial-track {{ $rowIndex === 1 ? 'testimonial-track--reverse' : '' }}">
                            <div class="testimonial-set">
                                @foreach ($row as $testimonial)
                                    @include('home.partials.testimonial-card', ['testimonial' => $testimonial])
                                @endforeach
                            </div>
                            <div class="testimonial-set" aria-hidden="true">
                                @foreach ($row as $testimonial)
                                    @include('home.partials.testimonial-card', ['testimonial' => $testimonial])
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="testimonial-static-list" role="list" aria-label="Semua testimoni pengguna">
                @foreach ($testimonialCards as $testimonial)
                    @include('home.partials.testimonial-card', ['testimonial' => $testimonial])
                @endforeach
            </div>
        @else
            <p class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-zinc-400">Belum ada testimoni pengguna untuk ditampilkan.</p>
        @endif
    </div>
</section>

<!-- FAQ journey with an SVG path that draws as the user scrolls -->
@php
    $faqItems = [
        [
            'question' => 'Bagaimana cara mendaftar event?',
            'answer' => 'Pilih event yang tersedia, klik "Daftar event", lalu isi nama dan email Anda. Tiket QR unik akan dikirim ke email.',
        ],
        [
            'question' => 'Bagaimana check-in pada hari acara?',
            'answer' => 'Tunjukkan QR tiket kepada panitia di lokasi acara. Panitia akan memindai kode dan mencatat kehadiran Anda.',
        ],
        [
            'question' => 'Kapan e-sertifikat tersedia?',
            'answer' => 'Setelah panitia mencatat absen pulang, e-sertifikat PDF dan tautan survei akan dikirim ke email Anda.',
        ],
        [
            'question' => 'Bagaimana memverifikasi sertifikat?',
            'answer' => 'Buka halaman verifikasi publik atau pindai QR pada sertifikat untuk melihat detail keasliannya.',
        ],
    ];
@endphp
<section id="faq" class="relative z-10 scroll-mt-24 px-4 py-14 sm:px-6 sm:py-20" aria-labelledby="faq-heading">
    <div class="mx-auto max-w-6xl">
        <div class="faq-intro-card relative z-20 mx-auto mb-16 max-w-md rounded-3xl border border-white/10 bg-zinc-950/90 px-6 py-7 text-center shadow-[0_20px_50px_rgba(0,0,0,0.35)] backdrop-blur-md sm:mb-24">
            <span class="mx-auto mb-4 inline-flex size-12 items-center justify-center rounded-2xl border border-[#ef233c]/30 bg-[#ef233c]/10 font-manrope text-2xl font-bold text-[#ef233c]" aria-hidden="true">?</span>
            <h2 id="faq-heading" class="font-manrope text-4xl font-bold tracking-tight text-white">FAQ</h2>
            <p class="mx-auto mt-3 max-w-sm text-sm leading-6 text-zinc-400">Gulir untuk mengikuti alur informasi pendaftaran, check-in, dan sertifikat.</p>
            <svg class="mx-auto mt-5 h-5 w-5 animate-bounce text-[#ef233c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M12 5v14m-7-7 7 7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>

        <div class="relative z-10" data-faq-journey>
            <svg
                id="faq-journey-line"
                class="pointer-events-none absolute inset-0 z-0 h-full w-full overflow-visible"
                aria-hidden="true"
                focusable="false"
                preserveAspectRatio="none"
            >
                <path
                    id="journey-path-base"
                    fill="none"
                    stroke="rgba(255,255,255,0.14)"
                    stroke-width="2"
                    stroke-linecap="round"
                    vector-effect="non-scaling-stroke"
                />
                <path
                    id="journey-path"
                    fill="none"
                    stroke="#ef233c"
                    stroke-width="3"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    vector-effect="non-scaling-stroke"
                />
            </svg>
            @foreach ($faqItems as $index => $faq)
                <article class="faq-journey-step grid min-h-[320px] grid-cols-[20px_minmax(0,1fr)] items-center gap-4 sm:min-h-[500px] sm:grid-cols-[minmax(0,1fr)_24px_minmax(0,1fr)] sm:gap-0">
                    <span class="faq-step-indicator relative z-20 col-start-1 row-start-1 flex size-5 items-center justify-center rounded-full bg-[#ef233c]/20 ring-4 ring-[#ef233c]/10 sm:col-start-2 sm:justify-self-center" aria-hidden="true">
                        <span class="size-2.5 rounded-full bg-[#ef233c] shadow-[0_0_16px_rgba(239,35,60,0.75)]"></span>
                    </span>
                    <div @class([
                        'faq-step-copy col-start-2 row-start-1 max-w-md py-8',
                        'sm:col-start-1 sm:justify-self-end sm:pr-24 sm:text-right' => $index % 2 === 0,
                        'sm:col-start-3 sm:justify-self-start sm:pl-24 sm:text-left' => $index % 2 !== 0,
                    ])>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#ef233c]">NO {{ $index + 1 }}</p>
                        <h3 class="mt-2 font-manrope text-xl font-bold leading-relaxed text-white sm:text-2xl" data-fade-up-blur-skip="true">{{ $faq['question'] }}</h3>
                        <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $faq['answer'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Form & Support Info -->
<section id="support-contact" class="scroll-mt-24 py-12 sm:py-16 px-4 sm:px-6 relative z-10 bg-white/5 border-t border-white/10">
    <div class="mx-auto max-w-6xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 sm:gap-12">
            <!-- Contact Form -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 sm:p-8">
                <h3 class="font-manrope text-xl font-bold text-white mb-6">Kontak Kami</h3>
                <form id="contact-form" class="space-y-4 sm:space-y-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-[#ef233c] mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Contoh: Raka Pratama" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#ef233c] transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-[#ef233c] mb-2">Alamat Email</label>
                        <input type="email" name="email" required placeholder="raka@example.com" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#ef233c] transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-[#ef233c] mb-2">Subjek</label>
                        <input type="text" name="subject" required placeholder="Pertanyaan tentang pendaftaran" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#ef233c] transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-[#ef233c] mb-2">Pesan</label>
                        <textarea name="message" rows="4" required placeholder="Tulis pertanyaan Anda di sini..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#ef233c] transition-colors"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-full bg-[#ef233c] px-6 py-3 text-sm font-bold text-white transition hover:bg-red-600 shiny-cta">
                        Kirim Pesan
                    </button>
                </form>
                <div id="contact-success" class="mt-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-200 text-xs hidden">
                    Pesan berhasil dikirim! Kami akan menanggapi segera.
                </div>
            </div>

            <!-- Support Info -->
            <div class="space-y-6 sm:space-y-8">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 sm:p-8">
                    <h3 class="font-manrope text-xl font-bold text-white mb-4">Informasi Dukungan</h3>
                    <div class="space-y-4 sm:space-y-5">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#ef233c]/20 border border-[#ef233c]/40 flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:mail" class="w-4 h-4 text-[#ef233c]"></iconify-icon>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-[#ef233c] uppercase">Email Support</div>
                                <div class="text-sm text-white font-medium">support@nexusai.id</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#ef233c]/20 border border-[#ef233c]/40 flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:clock" class="w-4 h-4 text-[#ef233c]"></iconify-icon>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-[#ef233c] uppercase">Jam Operasional</div>
                                <div class="text-sm text-white font-medium">Senin - Jumat, 08:00 - 17:00 WIB</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#ef233c]/20 border border-[#ef233c]/40 flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:phone" class="w-4 h-4 text-[#ef233c]"></iconify-icon>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-[#ef233c] uppercase">Telepon Darurat</div>
                                <div class="text-sm text-white font-medium">+62 812-3456-7890</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-[#ef233c] rounded-2xl p-6 sm:p-8 text-black">
                    <h3 class="font-manrope text-xl font-bold text-black mb-4">Butuh Bantuan Segera?</h3>
                    <p class="text-sm text-black/90 mb-4">Kirim email ke tim support kami dan kami akan membalas dalam waktu 1×24 jam.</p>
                    <a href="mailto:support@nexusai.id" class="inline-flex items-center gap-2 bg-black px-5 py-2.5 rounded-full text-sm font-bold text-white transition hover:bg-zinc-900">
                        <iconify-icon icon="lucide:send" class="w-4 h-4"></iconify-icon>
                        Kirim Email Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>