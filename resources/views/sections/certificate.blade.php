<section id="view-certificate" class="view-section relative z-10 hidden py-8 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto space-y-10">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-bold font-manrope text-white">1. Template E-Sertifikat Otomatis (DomPDF Landscape)</h2>
                    <p class="text-xs text-zinc-400">Otomatis mengisi nama peserta, topik seminar AI, tanggal acara, peran, nomor sertifikat unik, dan QR verifikasi.</p>
                </div>
                <button onclick="showToast('Mengunduh PDF: Sertifikat-Raka-Pratama.pdf')" class="px-5 py-2.5 rounded-full bg-[#ef233c] hover:bg-red-600 text-white text-xs font-bold uppercase tracking-wider shadow-[0_0_20px_rgba(239,35,60,0.3)] self-start shrink-0">
                    Simulasi Download PDF
                </button>
            </div>
            <div class="relative bg-white text-zinc-900 rounded-2xl border-2 border-[#ef233c]/40 shadow-[0_0_50px_rgba(239,35,60,0.18)] p-6 sm:p-10 overflow-hidden">
                <svg class="absolute top-0 right-0 w-56 h-56 text-[#ef233c]/10 pointer-events-none" viewBox="0 0 200 200" fill="none">
                    <circle cx="160" cy="40" r="6" fill="currentColor"/>
                    <circle cx="110" cy="70" r="4" fill="currentColor"/>
                    <circle cx="170" cy="110" r="5" fill="currentColor"/>
                    <circle cx="90" cy="25" r="3" fill="currentColor"/>
                    <path d="M90 25L160 40L110 70L170 110L160 40" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <div class="absolute inset-3 border border-zinc-200 rounded-xl pointer-events-none"></div>
                <div class="relative z-10 flex flex-col justify-between min-h-[320px] sm:min-h-[360px]">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="w-3.5 h-3.5 bg-[#ef233c] rounded-sm rotate-45"></div>
                            <span class="font-bold font-manrope text-zinc-950 tracking-tight text-sm sm:text-base">Nexus<span class="text-[#ef233c]">AI</span> Summit 2026</span>
                        </div>
                        <span class="font-mono text-[11px] text-zinc-600 bg-zinc-100 px-3 py-1 rounded-full border border-zinc-200">
                            No: AI-2026-0142
                        </span>
                    </div>
                    <div class="my-6 text-center max-w-xl mx-auto">
                        <span class="text-[10px] sm:text-[11px] font-mono uppercase tracking-[0.25em] text-[#ef233c] font-bold">
                            Certificate of Participation
                        </span>
                        <p class="text-xs text-zinc-500 mt-2.5">Diberikan secara resmi kepada:</p>
                        <h3 class="text-2xl sm:text-4xl font-extrabold font-manrope text-zinc-950 tracking-tight my-2 border-b-2 border-[#ef233c]/30 pb-2 inline-block px-5">
                            Raka Pratama
                        </h3>
                        <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed mt-2.5">
                            Atas partisipasinya sebagai <strong class="text-zinc-950">PESERTA</strong> dalam seminar kecerdasan buatan bertopik
                            <strong class="text-[#ef233c]">“Production-Ready RAG & Enterprise LLM”</strong>
                            pada tanggal <strong class="text-zinc-950">12 Desember 2026</strong>.
                        </p>
                    </div>
                    <div class="flex items-end justify-between gap-4 pt-3">
                        <div>
                            <div class="w-32 sm:w-36 border-b border-zinc-300 mb-1 pb-1 font-serif italic text-zinc-800 text-xs sm:text-sm">Dr. Hendra Wijaya</div>
                            <div class="text-xs font-bold text-zinc-950">Program Director</div>
                            <div class="text-[10px] text-zinc-500">NexusAI Indonesia</div>
                        </div>
                        <div class="flex items-center gap-2.5 bg-zinc-50 p-2 sm:p-2.5 rounded-xl border border-zinc-200">
                            <div class="text-right hidden sm:block">
                                <span class="block text-[10px] font-bold text-zinc-800">Verifikasi Keaslian</span>
                                <span class="block text-[10px] font-mono text-[#ef233c]">/verify/AI-2026-0142</span>
                            </div>
                            <svg class="w-11 h-11 text-zinc-950 shrink-0" viewBox="0 0 100 100" fill="currentColor">
                                <path d="M10,10 h25 v25 h-25 z M15,15 v15 h15 v-15 z M20,20 h5 v5 h-5 z"/>
                                <path d="M65,10 h25 v25 h-25 z M70,15 v15 h15 v-15 z M75,20 h5 v5 h-5 z"/>
                                <path d="M10,65 h25 v25 h-25 z M15,70 v15 h15 v-15 z M20,75 h5 v5 h-5 z"/>
                                <rect x="44" y="14" width="12" height="12"/><rect x="42" y="42" width="16" height="16"/>
                                <rect x="68" y="46" width="14" height="8"/><rect x="46" y="68" width="12" height="18"/>
                                <rect x="70" y="70" width="16" height="16"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-lg mx-auto">
            <div class="text-center mb-4">
                <h2 class="text-base font-bold font-manrope text-white">2. Halaman Verifikasi Publik (<code class="font-mono text-[#ef233c] text-xs">/verify/AI-2026-0142</code>)</h2>
                <p class="text-xs text-zinc-400">Tampilan saat perekrut memindai QR code dari sertifikat LinkedIn.</p>
            </div>
            <div class="bg-zinc-950/90 rounded-2xl border border-[#ef233c]/40 p-6 shadow-[0_0_40px_rgba(239,35,60,0.12)]">
                <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold">
                        <iconify-icon icon="lucide:badge-check" class="w-4 h-4"></iconify-icon>
                        Verified Certificate
                    </span>
                    <span class="font-mono text-xs text-zinc-400">ID: AI-2026-0142</span>
                </div>
                <div class="py-4 space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between gap-4">
                        <span class="text-zinc-400">Nama Pemilik</span>
                        <span class="font-bold text-white text-right">Raka Pratama</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-zinc-400">Topik Seminar</span>
                        <span class="font-semibold text-[#ef233c] text-right">Production-Ready RAG & LLM</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-zinc-400">Peran</span>
                        <span class="font-medium text-zinc-200 text-right">Peserta Seminar</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-zinc-400">Tanggal Terbit</span>
                        <span class="font-medium text-zinc-200 text-right">12 Desember 2026</span>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/10">
                    <button onclick="copyHashLink('https://nexusai.id/verify/AI-2026-0142')" class="w-full py-3 px-4 rounded-full bg-white text-black hover:bg-zinc-200 font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                        <iconify-icon icon="lucide:link" class="w-4 h-4 text-[#ef233c]"></iconify-icon>
                        <span>Salin URL Kredensial LinkedIn</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
