<!-- PillNav-style navigation (Red Noir theme) — smooth & high-contrast -->
<header id="site-navbar" class="site-navbar sticky top-0 z-50 border-b border-white/10 bg-[#120508]">
    @php
        $participantNavItems = [
            ['label' => 'Daftar Event', 'href' => route('home').'#event-mendatang'],
            ['label' => 'Testimoni', 'href' => route('home').'#testimoni'],
            ['label' => 'FAQ', 'href' => route('home').'#faq'],
            ['label' => 'Support', 'href' => route('home').'#support-contact'],
        ];
    @endphp
    <div class="relative mx-auto flex max-w-6xl flex-wrap items-center gap-x-4 gap-y-2 px-4 py-2 sm:flex-nowrap sm:justify-between sm:px-6">
        <div
            id="participant-pill-nav"
            class="min-w-0 flex-1 basis-full sm:basis-auto"
            data-home-href="{{ route('home') }}"
            data-logo-src="{{ asset('images/aivent3.png') }}"
            data-items="{{ json_encode($participantNavItems) }}"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="nav-logo group relative flex items-center gap-2.5 overflow-hidden text-sm font-bold text-white transition-all duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)] hover:scale-105 active:scale-95">
                    <img src="{{ asset('images/aivent3.png') }}" alt="" class="relative z-10 h-8 w-8 object-contain">
                    <span class="relative z-10 tracking-wide"><span class="text-[#ef233c]">AI</span>VENT</span>
                    <span class="absolute inset-0 h-full w-full origin-top scale-0 bg-white/15 transition-transform duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-100"></span>
                </a>

                <!-- Nav pills -->
                <nav class="mx-auto flex flex-wrap items-center justify-center gap-1.5 rounded-full border border-[#ef233c]/30 bg-[#120508] p-1 text-xs sm:gap-2 md:absolute md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2" aria-label="Navigasi utama">
                    @foreach ($participantNavItems as $item)
                        <a href="{{ $item['href'] }}" class="nav-pill group relative flex items-center overflow-hidden rounded-full border border-white/10 bg-[#50121f] px-3 py-1 text-xs font-medium text-zinc-200 transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-0.5 hover:border-[#ef233c]/60 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                            <span class="nav-pill-glow absolute inset-0 scale-0 rounded-full bg-[#120508] opacity-0 transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-100 group-hover:opacity-100"></span>
                            <span class="nav-pill-label relative z-10 transition-colors duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]">{{ $item['label'] }}</span>
                            <span class="nav-pill-underline absolute -bottom-px left-1/2 h-[2px] w-0 -translate-x-1/2 bg-[#ff5268] transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:w-1/2"></span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Auth / actions -->
        <div class="ml-auto flex shrink-0 items-center justify-end gap-1.5 text-xs">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="light-beam-btn group relative isolate inline-flex items-center justify-center overflow-hidden rounded-full bg-neutral-950 px-3 py-1.5 text-xs font-semibold text-white transition-all duration-300 hover:scale-[1.02] hover:bg-neutral-900 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                        <span class="relative z-10 flex items-center gap-1.5">Dashboard Admin</span>
                        <span class="light-beam-ring animate-border-spin" aria-hidden="true"></span>
                        <span class="light-beam-surface" aria-hidden="true"></span>
                        <span class="light-beam-shine" aria-hidden="true"></span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-pill-item rounded-full border border-white/20 px-3 py-1.5 font-medium text-zinc-300 transition-all duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-0.5 hover:border-[#ef233c] hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                            Keluar
                        </button>
                    </form>
                @elseif (auth()->user()->isPanitia())
                    <a href="{{ route('panitia.index') }}" class="light-beam-btn group relative isolate inline-flex items-center justify-center overflow-hidden rounded-full bg-neutral-950 px-3 py-1.5 text-xs font-semibold text-white transition-all duration-300 hover:scale-[1.02] hover:bg-neutral-900 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                        <span class="relative z-10 flex items-center gap-1.5">Panel Panitia</span>
                        <span class="light-beam-ring animate-border-spin" aria-hidden="true"></span>
                        <span class="light-beam-surface" aria-hidden="true"></span>
                        <span class="light-beam-shine" aria-hidden="true"></span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-pill-item rounded-full border border-white/20 px-3 py-1.5 font-medium text-zinc-300 transition-all duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-0.5 hover:border-[#ef233c] hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                            Keluar
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="light-beam-btn group relative isolate inline-flex items-center justify-center overflow-hidden rounded-full bg-neutral-950 px-4 py-2 text-xs font-semibold text-white transition-all duration-300 hover:scale-[1.02] hover:bg-neutral-900 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef233c]/60">
                    <span class="relative z-10 flex items-center gap-1.5">Login Pengelola</span>
                    <span class="light-beam-ring animate-border-spin" aria-hidden="true"></span>
                    <span class="light-beam-surface" aria-hidden="true"></span>
                    <span class="light-beam-shine" aria-hidden="true"></span>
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
        transition: transform 1s cubic-bezier(0.16, 1, 0.3, 1);
    }
</style>