<section id="view-ticket" class="view-section relative z-10 hidden py-10 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-white/10">
            <div>
                <h2 class="text-xl font-bold font-manrope text-white">Portal Tiket & Klaim E-Sertifikat</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Tunjukkan QR di hari-H, lalu isi survei singkat untuk membuka sertifikat.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span class="text-[11px] font-mono text-zinc-400">Simulasi:</span>
                <div class="flex rounded-full bg-zinc-950 p-1 border border-white/15 text-xs font-semibold">
                    <button id="btn-sim-unscanned" onclick="setCheckInState(false)" class="px-3 py-1 rounded-full text-zinc-400 transition-all">Belum Scan</button>
                    <button id="btn-sim-scanned" onclick="setCheckInState(true)" class="px-3 py-1 rounded-full bg-[#ef233c] text-white transition-all">Sudah Check-In</button>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <div class="md:col-span-6 bg-zinc-950 rounded-3xl border border-white/15 shadow-[0_0_45px_rgba(239,35,60,0.12)] overflow-hidden">
                <div class="bg-gradient-to-br from-[#2c060c] via-zinc-950 to-black p-6 border-b border-white/10">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] font-mono tracking-wider text-zinc-300">
                            <span class="w-1.5 h-1.5 bg-[#ef233c] rotate-45"></span> NEXUSAI PASS
                        </span>
                        <span id="ticket-status-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Hadir • 09:14 WIB
                        </span>
                    </div>
                    <h3 id="ticket-event-title" class="text-lg font-bold font-manrope text-white leading-snug mb-1">
                        Production-Ready RAG & Enterprise LLM
                    </h3>
                    <p class="text-zinc-400 text-xs">Sabtu, 12 Des 2026 • Auditorium Tech Hub, Jakarta</p>
                    <div class="mt-5 pt-4 border-t border-white/10 grid grid-cols-2 gap-4">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-zinc-500">Nama Peserta</span>
                            <span id="ticket-user-name" class="font-bold text-sm text-white">Raka Pratama</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-zinc-500">Peran</span>
                            <span class="font-bold text-sm text-[#ef233c]">Peserta Seminar</span>
                        </div>
                    </div>
                </div>
                <div class="relative flex items-center justify-between bg-zinc-950">
                    <div class="w-5 h-5 rounded-full bg-black border-r border-white/15 -ml-2.5"></div>
                    <div class="w-full border-t-2 border-dashed border-white/15 mx-1"></div>
                    <div class="w-5 h-5 rounded-full bg-black border-l border-white/15 -mr-2.5"></div>
                </div>
                <div class="p-6 text-center bg-zinc-950">
                    <div class="inline-block p-3.5 rounded-2xl bg-white shadow-[0_0_25px_rgba(255,255,255,0.1)] mb-3">
                        <svg class="w-36 h-36 text-black" viewBox="0 0 100 100" fill="currentColor">
                            <path d="M10,10 h25 v25 h-25 z M15,15 v15 h15 v-15 z M20,20 h5 v5 h-5 z"/>
                            <path d="M65,10 h25 v25 h-25 z M70,15 v15 h15 v-15 z M75,20 h5 v5 h-5 z"/>
                            <path d="M10,65 h25 v25 h-25 z M15,70 v15 h15 v-15 z M20,75 h5 v5 h-5 z"/>
                            <rect x="42" y="10" width="6" height="6"/><rect x="52" y="15" width="6" height="12"/>
                            <rect x="40" y="32" width="14" height="6"/><rect x="10" y="42" width="12" height="6"/>
                            <rect x="28" y="45" width="8" height="12"/><rect x="44" y="44" width="12" height="12"/>
                            <rect x="64" y="42" width="6" height="14"/><rect x="78" y="46" width="12" height="6"/>
                            <rect x="42" y="64" width="10" height="6"/><rect x="58" y="62" width="8" height="14"/>
                            <rect x="72" y="68" width="18" height="6"/><rect x="44" y="78" width="14" height="12"/>
                            <rect x="66" y="82" width="8" height="8"/><rect x="80" y="80" width="10" height="10"/>
                        </svg>
                    </div>
                    <div class="font-mono text-sm font-bold text-white tracking-widest">TKT-89F2-AI01</div>
                    <p class="text-xs text-zinc-500 mt-1">Tunjukkan barcode QR ini ke panitia saat registrasi hari-H</p>
                </div>
            </div>
            <div class="md:col-span-6">
                <div id="cert-locked-unscanned" class="hidden bg-zinc-950/90 rounded-3xl border border-white/10 p-7 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-zinc-400 flex items-center justify-center mx-auto mb-4">
                        <iconify-icon icon="lucide:lock" class="w-6 h-6"></iconify-icon>
                    </div>
                    <h3 class="text-base font-bold font-manrope text-white">E-Sertifikat Terkunci</h3>
                    <p class="text-xs text-zinc-400 mt-2 leading-relaxed max-w-xs mx-auto">
                        Kolom <code class="font-mono text-[#ef233c]">checked_in_at</code> Anda masih kosong. E-sertifikat hanya terbuka setelah tiket QR berhasil di-scan panitia di lokasi acara.
                    </p>
                </div>
                <div id="cert-locked-survey" class="bg-zinc-950/95 rounded-3xl border border-[#ef233c]/40 p-6 shadow-[0_0_30px_rgba(239,35,60,0.1)]">
                    <div class="flex items-start gap-3.5 mb-5 pb-4 border-b border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-[#ef233c]/15 border border-[#ef233c]/30 text-[#ef233c] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:sparkles" class="w-5 h-5"></iconify-icon>
                        </div>
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-widest text-[#ef233c] font-bold">Langkah Terakhir</span>
                            <h3 class="text-base font-bold font-manrope text-white">Buka Gembok E-Sertifikat</h3>
                            <p class="text-xs text-zinc-400 mt-0.5">Isi survei kepuasan singkat untuk mengaktifkan tombol unduh sertifikat.</p>
                        </div>
                    </div>
                    <form onsubmit="submitFeedbackSurvey(event)" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-2">Penilaian Materi & Pembicara</label>
                            <div class="flex items-center gap-2 bg-white/5 border border-white/10 rounded-xl px-4 py-2.5">
                                <button type="button" onclick="setRating(1)" class="star-btn text-xl text-[#ef233c] hover:scale-110 transition-transform" data-val="1">★</button>
                                <button type="button" onclick="setRating(2)" class="star-btn text-xl text-[#ef233c] hover:scale-110 transition-transform" data-val="2">★</button>
                                <button type="button" onclick="setRating(3)" class="star-btn text-xl text-[#ef233c] hover:scale-110 transition-transform" data-val="3">★</button>
                                <button type="button" onclick="setRating(4)" class="star-btn text-xl text-[#ef233c] hover:scale-110 transition-transform" data-val="4">★</button>
                                <button type="button" onclick="setRating(5)" class="star-btn text-xl text-[#ef233c] hover:scale-110 transition-transform" data-val="5">★</button>
                                <span id="rating-label" class="text-xs font-mono text-zinc-300 ml-auto">5 / 5 Sangat Puas</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Ulasan & Masukan Singkat</label>
                            <textarea id="feedback-comment" rows="3" required placeholder="Sesi demo RAG sangat aplikatif dan mudah dipahami..." class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-[#ef233c]"></textarea>
                        </div>
                        <button type="submit" class="w-full py-3.5 px-4 rounded-full bg-[#ef233c] hover:bg-red-600 text-white font-bold text-xs uppercase tracking-wider transition-all shadow-[0_0_20px_rgba(239,35,60,0.3)]">
                            Kirim Survei & Buka Sertifikat
                        </button>
                    </form>
                </div>
                <div id="cert-unlocked-box" class="hidden bg-gradient-to-b from-zinc-900 to-black rounded-3xl border border-emerald-500/40 p-7 text-center shadow-[0_0_30px_rgba(16,185,129,0.12)]">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-semibold mb-3">
                        ✓ Survei Diterima • E-Sertifikat Aktif
                    </div>
                    <h3 class="text-lg font-bold font-manrope text-white">E-Sertifikat Siap Diunduh</h3>
                    <p class="text-xs text-zinc-400 mt-1 mb-5">Nomor Sertifikat: <span class="font-mono font-semibold text-white">AI-2026-0142</span></p>
                    <button onclick="switchView('certificate')" class="w-full py-3.5 px-4 rounded-full bg-emerald-500 hover:bg-emerald-400 text-black font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                        <iconify-icon icon="lucide:download" class="w-4 h-4"></iconify-icon>
                        Unduh E-Sertifikat PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
