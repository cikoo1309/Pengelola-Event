<div id="register-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-md p-4">
    <div class="bg-zinc-950 w-full max-w-md rounded-2xl border border-white/15 shadow-[0_0_50px_rgba(239,35,60,0.2)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-mono uppercase tracking-widest text-[#ef233c] font-bold">Registrasi Seminar AI</span>
                <h3 id="modal-event-title" class="text-base font-bold text-white font-manrope mt-0.5">Production-Ready RAG</h3>
            </div>
            <button onclick="closeRegisterModal()" class="p-2 rounded-full text-zinc-400 hover:text-white hover:bg-white/10 transition-colors">
                <iconify-icon icon="lucide:x" class="w-5 h-5"></iconify-icon>
            </button>
        </div>
        <form onsubmit="handleRegistrationSubmit(event)" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Lengkap (Tercetak di E-Sertifikat)</label>
                <input type="text" id="reg-name" required placeholder="Contoh: Raka Pratama" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-[#ef233c] transition-colors">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Alamat Email Aktif</label>
                <input type="email" id="reg-email" required placeholder="raka@example.com" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-[#ef233c] transition-colors">
                <p class="text-[11px] text-zinc-500 mt-1.5">Barcode QR unik untuk check-in hari-H akan dikirim ke email ini.</p>
            </div>
            <div class="pt-3 flex items-center gap-3">
                <button type="button" onclick="closeRegisterModal()" class="w-1/3 py-3 rounded-full border border-white/10 text-zinc-400 hover:text-white text-xs font-bold uppercase tracking-wider">
                    Batal
                </button>
                <button type="submit" class="w-2/3 py-3 rounded-full bg-[#ef233c] hover:bg-red-600 text-white text-xs font-bold uppercase tracking-wider shadow-[0_0_20px_rgba(239,35,60,0.35)] transition-all">
                    Kirim Tiket QR
                </button>
            </div>
        </form>
    </div>
</div>
