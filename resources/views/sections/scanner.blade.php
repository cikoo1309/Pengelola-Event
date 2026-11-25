<section id="view-scanner" class="view-section relative z-10 hidden py-6 px-4">
    <div class="max-w-md mx-auto space-y-4">
        <div class="flex items-center justify-between bg-zinc-950/90 border border-white/10 rounded-2xl px-4 py-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#ef233c] animate-ping"></span>
                    <span class="text-[11px] font-mono uppercase tracking-widest text-[#ef233c] font-bold">Scanner Panitia Live</span>
                </div>
                <h2 class="text-sm font-bold font-manrope text-white mt-0.5">Production-Ready RAG & LLM</h2>
            </div>
            <div class="text-right">
                <span class="block text-[10px] font-mono text-zinc-500">HASH LINK</span>
                <span class="text-[11px] font-mono text-zinc-300 bg-white/5 px-2.5 py-1 rounded-full border border-white/10">/scan/8f92a...x91</span>
            </div>
        </div>
        <div class="relative rounded-3xl bg-zinc-950/90 border border-white/10 h-[330px] flex flex-col items-center justify-center overflow-hidden shadow-2xl">
            <div class="absolute inset-0 opacity-25 bg-[radial-gradient(#ef233c_1px,transparent_1px)] [background-size:18px_18px]"></div>
            <div class="relative w-52 h-52 mb-8">
                <div class="absolute top-0 left-0 w-7 h-7 border-t-4 border-l-4 border-[#ef233c] rounded-tl-xl"></div>
                <div class="absolute top-0 right-0 w-7 h-7 border-t-4 border-r-4 border-[#ef233c] rounded-tr-xl"></div>
                <div class="absolute bottom-0 left-0 w-7 h-7 border-b-4 border-l-4 border-[#ef233c] rounded-bl-xl"></div>
                <div class="absolute bottom-0 right-0 w-7 h-7 border-b-4 border-r-4 border-[#ef233c] rounded-br-xl"></div>
                <div class="absolute left-3 right-3 h-0.5 bg-gradient-to-r from-transparent via-[#ef233c] to-transparent shadow-[0_0_15px_#ef233c] animate-scan"></div>
                <div class="inset-0 absolute flex items-center justify-center text-center p-4">
                    <p class="text-xs text-zinc-400 font-medium">Arahkan kamera ke barcode QR tiket peserta</p>
                </div>
            </div>
            <div class="absolute bottom-3.5 inset-x-4 flex gap-2">
                <button onclick="simulateScan('valid')" class="flex-1 py-2.5 px-3 rounded-full bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/40 text-emerald-300 text-xs font-bold transition-all">
                    Simulasi Valid
                </button>
                <button onclick="simulateScan('duplicate')" class="flex-1 py-2.5 px-3 rounded-full bg-[#ef233c]/20 hover:bg-[#ef233c]/30 border border-[#ef233c]/50 text-red-200 text-xs font-bold transition-all">
                    Simulasi Duplikat
                </button>
            </div>
        </div>
        <div id="scanner-result-box" class="rounded-2xl bg-emerald-500/10 border border-emerald-500/40 p-4 backdrop-blur-md transition-all">
            <div class="flex items-center gap-3.5">
                <div id="scanner-result-icon" class="w-11 h-11 rounded-xl bg-emerald-500 text-black flex items-center justify-center shrink-0 font-extrabold text-lg">
                    ✓
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span id="scanner-result-status" class="text-xs font-mono font-bold uppercase text-emerald-400 truncate">CHECK-IN BERHASIL</span>
                        <span id="scanner-result-time" class="text-[11px] font-mono text-zinc-400 shrink-0">Baru saja</span>
                    </div>
                    <h4 id="scanner-result-name" data-clip-text class="text-base font-bold font-manrope text-white truncate">Raka Pratama</h4>
                    <p id="scanner-result-meta" class="text-xs text-zinc-300 font-mono truncate">TKT-89F2-AI01 • Cert: AI-2026-0142</p>
                </div>
            </div>
        </div>
    </div>
</section>
