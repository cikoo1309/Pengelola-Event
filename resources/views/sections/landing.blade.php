<!-- PillNav-style navigation (Red Noir theme) — smooth & high-contrast -->
<header class="sticky top-0 z-50 border-b border-white/20 bg-black/95 backdrop-blur-2xl">
    @php
        $participantNavItems = [
            ['label' => 'Daftar Event', 'href' => route('home').'#event-mendatang'],
            ['label' => 'Testimoni', 'href' => route('home').'#testimoni'],
            ['label' => 'FAQ', 'href' => route('home').'#faq'],
            ['label' => 'Support', 'href' => route('home').'#support-contact'],
        ];
    @endphp
    <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-4 gap-y-2 px-4 py-2 sm:flex-nowrap sm:justify-between">
        <div
            id="participant-pill-nav"
            class="min-w-0 flex-1 basis-full sm:basis-auto"
            data-home-href="{{ route('home') }}"
            data-items="{{ json_encode($participantNavItems) }}"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="nav-logo group relative flex items-center gap-2.5 text-sm font-bold text-white transition-all duration-700 hover:scale-105 active:scale-95 overflow-hidden">
                    <span class="relative z-10 h-4 w-4 rotate-45 rounded-sm bg-[#ef233c] shadow-[0_0_16px_rgba(239,35,60,0.8)] transition-all duration-700 ease-out group-hover:shadow-[0_0_28px_rgba(239,35,60,1)] group-hover:rotate-90"></span>
                    Nexus<span class="-ml-2 text-[#ef233c] transition-colors duration-700 ease-out group-hover:text-red-200">AI</span>
                    <span class="text-zinc-300 transition-colors duration-700 ease-out group-hover:text-white">Event</span>
                    <span class="absolute inset-0 w-full h-full bg-white/15 scale-0 transition-transform duration-700 ease-out origin-top group-hover:scale-100"></span>
                </a>

                <!-- Nav pills -->
                <nav class="flex flex-wrap items-center gap-2 text-xs sm:gap-3" aria-label="Navigasi utama">
                    @foreach ($participantNavItems as $item)
                        <a href="{{ $item['href'] }}" class="nav-pill relative flex items-center px-3.5 py-1.5 rounded-full text-zinc-400 font-medium text-xs sm:text-sm transition-all duration-700 ease-out hover:bg-white/10 hover:text-white hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                            <span class="nav-pill-glow absolute inset-0 rounded-full bg-[#ef233c]/30 scale-0 transition-transform duration-700 ease-out origin-center"></span>
                            <span class="relative z-10 nav-pill-label transition-colors duration-700 ease-out">{{ $item['label'] }}</span>
                            <span class="nav-pill-underline absolute -bottom-px left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#ef233c] transition-all duration-700 ease-out"></span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Auth / actions -->
        <div class="ml-auto flex shrink-0 items-center gap-2 text-xs">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="nav-pill-item px-3.5 py-1.5 rounded-full text-zinc-400 font-medium transition-all duration-700 ease-out hover:bg-white/10 hover:text-white hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">Dashboard Admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-pill-item px-3.5 py-1.5 rounded-full border border-white/20 text-zinc-400 font-medium transition-all duration-700 ease-out hover:bg-white/10 hover:text-white hover:border-[#ef233c] hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                            Keluar
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="nav-login relative inline-flex items-center justify-center px-4 py-2 rounded-full bg-[#ef233c] text-white font-semibold text-xs transition-all duration-700 ease-out hover:bg-red-600 hover:shadow-[0_0_30px_rgba(239,35,60,0.8)] hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                    Login Admin
                    <span class="nav-login-glow absolute inset-0 rounded-full bg-white/30 scale-0 transition-transform duration-700 ease-out origin-center group-hover:scale-110"></span>
                </a>
            @endauth
        </div>
    </div>
</header>

<style>
    .nav-pill-glow {
        transform-origin: center;
    }
    .nav-pill-underline {
        transform-origin: center;
    }
    .nav-login-glow {
        transform-origin: center;
    }
    .nav-logo span:last-child {
        transition: transform 0.7s ease-out;
    }
</style>

<!-- Hero Landing Section -->
<section id="view-landing" class="view-section relative z-10 block">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-12 pb-16 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md mb-6 animate-fade-up">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#ef233c]"></span>
            </span>
            <span class="text-xs font-medium text-red-100/90 tracking-wide font-manrope">
                NexusAI Conference Series 2026 • 3 Sesi Eksklusif
            </span>
        </div>
        <div class="mb-6">
            <h1 id="hero-typing-headline" data-no-clip="true" aria-label="Artificial Intelligence for the Next Era" class="text-4xl sm:text-6xl lg:text-7xl font-semibold tracking-tight font-manrope leading-[1.1] min-h-[2.25em]">
                <span class="block text-white">
                    <span id="typing-line-1"></span><span id="typing-cursor" class="inline-block w-[3px] sm:w-[4px] h-[0.85em] bg-[#ef233c] ml-1 align-middle animate-caret hidden"></span>
                </span>
                <span class="block text-white mt-1 relative">
                    <span id="typing-line-2-prefix"></span><span id="typing-line-2-accent" class="text-[#ef233c] inline-block relative"></span>
                </span>
            </h1>
        </div>
        <p class="text-base sm:text-lg text-zinc-400 max-w-2xl mx-auto mb-9 leading-relaxed animate-fade-up">
            Pelajari arsitektur LLM, Multi-Agent Workflows, dan Edge Vision langsung dari praktisi. Registrasi instan dengan tiket QR otomatis & e-sertifikat terverifikasi LinkedIn.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-up">
            <a href="#jadwal-seminar" class="shiny-cta group inline-flex items-center justify-center w-full sm:w-auto">
                <span class="relative z-10 flex items-center gap-2 text-white font-semibold text-sm">
                    Pilih 3 Seminar AI <iconify-icon icon="lucide:arrow-right" class="transition-transform group-hover:translate-x-1 text-[#ef233c]"></iconify-icon>
                </span>
            </a>
            <button onclick="switchView('ticket')" class="w-full sm:w-auto px-7 py-3.5 rounded-full bg-zinc-900/90 border border-white/10 text-zinc-300 text-sm font-medium hover:text-white hover:border-[#ef233c]/50 transition-all flex items-center justify-center gap-2">
                <iconify-icon icon="lucide:qr-code" class="w-4 h-4 text-[#ef233c]"></iconify-icon>
                Lihat Portal Tiket
            </button>
        </div>
    </div>
    <div id="jadwal-seminar" class="py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            <div class="mb-14 text-center max-w-2xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] font-mono text-zinc-400 mb-3">
                    <iconify-icon icon="lucide:layers" class="text-[#ef233c] w-3.5 h-3.5"></iconify-icon>
                    <span>SCROLL UNTUK MENJELAJAHI DECK SESI</span>
                </div>
                <h2 class="text-3xl sm:text-5xl font-semibold text-white tracking-tight font-manrope mb-3">
                    Pilih Sesi <span class="text-[#ef233c]">Seminar AI</span>
                </h2>
                <p class="text-sm sm:text-base text-zinc-400">
                    Tersedia 3 rangkaian seminar utama. Setiap pendaftaran otomatis mengirimkan barcode QR ke email Anda.
                </p>
            </div>
            <div id="stacking-cards-wrapper" class="relative space-y-24 sm:space-y-32 pb-20">
                <div class="stack-card top-[76px] sm:top-[88px] z-10 group overflow-hidden p-6 sm:p-9 border border-white/15 border-t-white/25 bg-[#0b0b0e] bg-gradient-to-br from-zinc-900 via-[#0b0b0e] to-black hover:border-[#ef233c]/60 rounded-3xl shadow-[0_-15px_40px_rgba(0,0,0,0.9)]">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex p-3 rounded-2xl bg-white/5 border border-white/10 text-[#ef233c]">
                                <iconify-icon icon="lucide:cpu" class="w-6 h-6"></iconify-icon>
                            </div>
                            <div>
                                <span class="block text-[11px] font-mono uppercase tracking-widest text-[#ef233c] font-bold">LLM & RAG Architecture</span>
                                <span class="text-xs text-zinc-500">Track 01 • Enterprise Engineering</span>
                            </div>
                        </div>
                        <span class="text-xs font-mono text-zinc-300 bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full">SESI #01 / 03</span>
                    </div>
                    <div class="mb-8">
                        <h3 class="text-2xl sm:text-3xl font-bold text-white font-manrope mb-3 tracking-tight leading-snug">
                            Production-Ready RAG & Enterprise LLM
                        </h3>
                        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed max-w-2xl">
                            Optimasi vector database, strategi chunking dokumen skala besar, hybrid search, serta mitigasi halusinasi model bahasa untuk kebutuhan sistem produksi.
                        </p>
                    </div>
                    <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm text-zinc-300">
                            <div class="flex items-center gap-2">
                                <iconify-icon icon="lucide:calendar" class="text-[#ef233c] w-4 h-4 shrink-0"></iconify-icon>
                                <span>Sabtu, 12 Des 2026 • 09:00 WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <iconify-icon icon="lucide:map-pin" class="text-[#ef233c] w-4 h-4 shrink-0"></iconify-icon>
                                <span>Auditorium Tech Hub, Jakarta</span>
                            </div>
                        </div>
                        <button onclick="openRegisterModal('Production-Ready RAG & Enterprise LLM')" class="w-full sm:w-auto py-3.5 px-7 rounded-full bg-white/10 hover:bg-[#ef233c] border border-white/15 hover:border-[#ef233c] text-white font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shrink-0">
                            <span>Registrasi Sesi 01</span>
                            <iconify-icon icon="lucide:arrow-right" class="w-4 h-4"></iconify-icon>
                        </button>
                    </div>
                </div>
                <div class="stack-card top-[98px] sm:top-[114px] z-20 group overflow-hidden p-6 sm:p-9 border border-[#ef233c]/60 border-t-[#ef233c] bg-[#140407] bg-gradient-to-br from-[#28070d] via-[#120407] to-black rounded-3xl shadow-[0_-25px_55px_rgba(0,0,0,0.95)]">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex p-3 rounded-2xl bg-[#ef233c]/15 border border-[#ef233c]/40 text-[#ef233c]">
                                <iconify-icon icon="lucide:bot" class="w-6 h-6"></iconify-icon>
                            </div>
                            <div>
                                <span class="block text-[11px] font-mono uppercase tracking-widest text-[#ef233c] font-bold">Autonomous AI Agents</span>
                                <span class="text-xs text-zinc-400">Track 02 • Keynote Session</span>
                            </div>
                        </div>
                        <span class="text-[11px] font-mono font-bold uppercase tracking-wider bg-[#ef233c] text-white px-3.5 py-1.5 rounded-full shadow-[0_0_15px_rgba(239,35,60,0.45)]">SESI #02 • UTAMA</span>
                    </div>
                    <div class="mb-8">
                        <h3 class="text-2xl sm:text-3xl font-bold text-white font-manrope mb-3 tracking-tight leading-snug">
                            Multi-Agent Workflows & Tool Calling
                        </h3>
                        <p class="text-zinc-300 text-sm sm:text-base leading-relaxed max-w-2xl">
                            Rancang orkestrasi agen AI otonom yang mampu mengeksekusi kode, memanggil API eksternal secara aman, dan menyelesaikan alur kerja kompleks secara kolaboratif.
                        </p>
                    </div>
                    <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm text-zinc-200">
                            <div class="flex items-center gap-2">
                                <iconify-icon icon="lucide:calendar" class="text-[#ef233c] w-4 h-4 shrink-0"></iconify-icon>
                                <span>Sabtu, 19 Des 2026 • 13:00 WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <iconify-icon icon="lucide:map-pin" class="text-[#ef233c] w-4 h-4 shrink-0"></iconify-icon>
                                <span>Innovation Hall, Bandung</span>
                            </div>
                        </div>
                        <button onclick="openRegisterModal('Multi-Agent Workflows & Tool Calling')" class="w-full sm:w-auto py-3.5 px-7 rounded-full bg-[#ef233c] hover:bg-red-600 text-white font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-[0_0_25px_rgba(239,35,60,0.4)] shrink-0">
                            <span>Registrasi Sesi 02</span>
                            <iconify-icon icon="lucide:arrow-right" class="w-4 h-4"></iconify-icon>
                        </button>
                    </div>
                </div>
                <div class="stack-card top-[120px] sm:top-[140px] z-30 group overflow-hidden p-6 sm:p-9 border border-white/15 border-t-white/25 bg-[#0b0b0e] bg-gradient-to-br from-zinc-900 via-[#0b0b0e] to-black hover:border-[#ef233c]/60 rounded-3xl shadow-[0_-25px_55px_rgba(0,0,0,0.95)]">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex p-3 rounded-2xl bg-white/5 border border-white/10 text-[#ef233c]">
                                <iconify-icon icon="lucide:scan-eye" class="w-6 h-6"></iconify-icon>
                            </div>
                            <div>
                                <span class="block text-[11px] font-mono uppercase tracking-widest text-[#ef233c] font-bold">Computer Vision & Edge</span>
                                <span class="text-xs text-zinc-500">Track 03 • Low-Latency Inference</span>
                            </div>
                        </div>
                        <span class="text-xs font-mono text-zinc-300 bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full">SESI #03 / 03</span>
                    </div>
                    <div class="mb-8">
                        <h3 class="text-2xl sm:text-3xl font-bold text-white font-manrope mb-3 tracking-tight leading-snug">
                            Real-Time Computer Vision on Edge
                        </h3>
                        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed max-w-2xl">
                            Teknik kuantisasi model visi komputer, akselerasi TensorRT, dan deployment inferensi latensi rendah secara lokal di perangkat edge tanpa ketergantungan cloud.
                        </p>
                    </div>
                    <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm text-zinc-300">
                            <div class="flex items-center gap-2">
                                <iconify-icon icon="lucide:calendar" class="text-[#ef233c] w-4 h-4 shrink-0"></iconify-icon>
                                <span>Sabtu, 26 Des 2026 • 09:30 WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <iconify-icon icon="lucide:map-pin" class="text-[#ef233c] w-4 h-4 shrink-0"></iconify-icon>
                                <span>Digital Park Convention, Surabaya</span>
                            </div>
                        </div>
                        <button onclick="openRegisterModal('Real-Time Computer Vision on Edge')" class="w-full sm:w-auto py-3.5 px-7 rounded-full bg-white/10 hover:bg-[#ef233c] border border-white/15 hover:border-[#ef233c] text-white font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shrink-0">
                            <span>Registrasi Sesi 03</span>
                            <iconify-icon icon="lucide:arrow-right" class="w-4 h-4"></iconify-icon>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="w-full bg-[#ef233c] py-12 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/15 text-black text-[11px] font-bold uppercase tracking-widest mb-4">
                Verified Credential System
            </div>
            <h3 class="text-2xl sm:text-4xl font-extrabold text-black font-manrope leading-tight mb-6">
                "Hadir di lokasi, scan tiket QR Anda, isi evaluasi singkat, dan klaim e-sertifikat resmi dengan QR verifikasi publik."
            </h3>
            <button onclick="switchView('certificate')" class="px-6 py-3 rounded-full bg-black text-white font-bold text-xs uppercase tracking-wider hover:bg-zinc-900 transition-all">
                Lihat Preview E-Sertifikat
            </button>
        </div>
    </div>
    <footer class="bg-black border-t border-zinc-900 pt-10 pb-8 relative overflow-hidden">
        <div class="flex justify-center items-center py-2 opacity-25 pointer-events-none">
            <span class="text-[12vw] leading-none font-bold font-manrope tracking-tighter text-stroke select-none">NEXUSAI</span>
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 border-t border-zinc-900 pt-5 flex flex-col sm:flex-row items-center justify-between text-zinc-500 text-[11px] uppercase tracking-widest">
            <p>&copy; 2026 NexusAI Seminar Management System.</p>
            <p class="mt-2 sm:mt-0 text-zinc-600">Laravel • DomPDF • Simple-QRCode</p>
        </div>
    </footer>
</section>