<section id="view-admin" class="view-section relative z-10 hidden py-8 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#ef233c]/15 border border-[#ef233c]/40 flex items-center justify-center">
                    <div class="w-3.5 h-3.5 bg-[#ef233c] rounded-sm rotate-45"></div>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-bold font-manrope text-white tracking-tight">Dashboard Admin</h1>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-white/5 border border-white/10 text-zinc-400">ROLE: ADMIN</span>
                    </div>
                    <p class="text-xs text-zinc-400">Kelola CRUD 3 event seminar AI, aktifkan link scanner hash panitia, dan pantau statistik.</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <button onclick="showToast('Menampilkan rekap 428 peserta & hasil survei')" class="px-4 py-2.5 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-zinc-200 text-xs font-semibold transition-all">
                    Rekap Peserta
                </button>
                <button onclick="showToast('Modal tambah seminar AI dibuka')" class="px-5 py-2.5 rounded-full bg-[#ef233c] hover:bg-red-600 text-white text-xs font-bold uppercase tracking-wider shadow-[0_0_20px_rgba(239,35,60,0.3)] transition-all">
                    + Tambah Event
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-zinc-950/90 p-5 rounded-2xl border border-white/10">
                <span class="text-xs font-medium text-zinc-400">Total Pendaftar (3 Seminar)</span>
                <div class="text-3xl font-extrabold font-manrope text-white mt-1.5">428 <span class="text-xs font-mono font-normal text-[#ef233c]">+24 hari ini</span></div>
            </div>
            <div class="bg-zinc-950/90 p-5 rounded-2xl border border-white/10">
                <span class="text-xs font-medium text-zinc-400">Peserta Hadir (Checked-in)</span>
                <div class="text-3xl font-extrabold font-manrope text-white mt-1.5">364 <span class="text-xs font-mono font-medium text-emerald-400">(85.0%)</span></div>
            </div>
            <div class="bg-zinc-950/90 p-5 rounded-2xl border border-white/10">
                <span class="text-xs font-medium text-zinc-400">Skor Kepuasan Survei</span>
                <div class="text-3xl font-extrabold font-manrope text-white mt-1.5">4.9 <span class="text-base text-[#ef233c]">★</span> <span class="text-xs font-normal text-zinc-500">/ 5.0</span></div>
            </div>
        </div>
        <div class="bg-zinc-950/95 rounded-2xl border border-white/10 overflow-hidden">
            <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
                <h2 class="text-sm font-bold font-manrope text-white">Daftar 3 Event Seminar AI & Token Scanner</h2>
                <span class="text-[11px] font-mono text-zinc-500">CRUD & HASH TOKEN</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/[0.02] text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                            <th class="py-3.5 px-5">Topik Seminar AI</th>
                            <th class="py-3.5 px-4">Jadwal</th>
                            <th class="py-3.5 px-4">Scanner</th>
                            <th class="py-3.5 px-4">Link Hash Panitia</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-xs">
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-4 px-5 min-w-[220px]">
                                <div class="font-bold text-white">Production-Ready RAG & Enterprise LLM</div>
                                <div class="text-[11px] text-zinc-400 mt-0.5">Auditorium Tech Hub, Jakarta • 162 Peserta</div>
                            </td>
                            <td class="py-4 px-4 text-zinc-300 whitespace-nowrap">12 Des 2026</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <label class="inline-flex items-center cursor-pointer gap-2">
                                    <input type="checkbox" checked onchange="showToast('Status scanner Event #1 diperbarui')" class="ts-input sr-only">
                                    <div class="ts-toggle"></div>
                                    <span class="text-[11px] font-semibold text-emerald-400">Aktif</span>
                                </label>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <code class="px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-zinc-300 font-mono text-[11px]">/scan/8f92a7c1...x91</code>
                                    <button onclick="copyHashLink('https://nexusai.id/scan/8f92a7c190b4e2x91')" class="p-1.5 rounded-lg border border-white/10 hover:border-[#ef233c] hover:text-[#ef233c] text-zinc-400 transition-all" title="Salin Link Panitia">
                                        <iconify-icon icon="lucide:copy" class="w-3.5 h-3.5"></iconify-icon>
                                    </button>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <button onclick="showToast('Edit Event: Production-Ready RAG')" class="text-zinc-300 hover:text-white font-semibold mr-3">Edit</button>
                                <button onclick="showToast('Hapus Event #1')" class="text-[#ef233c] hover:underline font-semibold">Hapus</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-4 px-5 min-w-[220px]">
                                <div class="font-bold text-white">Multi-Agent Workflows & Tool Calling</div>
                                <div class="text-[11px] text-zinc-400 mt-0.5">Innovation Hall, Bandung • 144 Peserta</div>
                            </td>
                            <td class="py-4 px-4 text-zinc-300 whitespace-nowrap">19 Des 2026</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <label class="inline-flex items-center cursor-pointer gap-2">
                                    <input type="checkbox" checked onchange="showToast('Status scanner Event #2 diperbarui')" class="ts-input sr-only">
                                    <div class="ts-toggle"></div>
                                    <span class="text-[11px] font-semibold text-emerald-400">Aktif</span>
                                </label>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <code class="px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-zinc-300 font-mono text-[11px]">/scan/3d71b0e4...k08</code>
                                    <button onclick="copyHashLink('https://nexusai.id/scan/3d71b0e471c9a2k08')" class="p-1.5 rounded-lg border border-white/10 hover:border-[#ef233c] hover:text-[#ef233c] text-zinc-400 transition-all" title="Salin Link Panitia">
                                        <iconify-icon icon="lucide:copy" class="w-3.5 h-3.5"></iconify-icon>
                                    </button>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <button onclick="showToast('Edit Event: Multi-Agent Workflows')" class="text-zinc-300 hover:text-white font-semibold mr-3">Edit</button>
                                <button onclick="showToast('Hapus Event #2')" class="text-[#ef233c] hover:underline font-semibold">Hapus</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-4 px-5 min-w-[220px]">
                                <div class="font-bold text-white">Real-Time Computer Vision on Edge</div>
                                <div class="text-[11px] text-zinc-400 mt-0.5">Digital Park, Surabaya • 122 Peserta</div>
                            </td>
                            <td class="py-4 px-4 text-zinc-300 whitespace-nowrap">26 Des 2026</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <label class="inline-flex items-center cursor-pointer gap-2">
                                    <input type="checkbox" onchange="showToast('Status scanner Event #3 diubah')" class="ts-input sr-only">
                                    <div class="ts-toggle"></div>
                                    <span class="text-[11px] font-semibold text-zinc-500">Nonaktif</span>
                                </label>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <code class="px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-zinc-300 font-mono text-[11px]">/scan/9a14f6c2...m44</code>
                                    <button onclick="copyHashLink('https://nexusai.id/scan/9a14f6c255d8b1m44')" class="p-1.5 rounded-lg border border-white/10 hover:border-[#ef233c] hover:text-[#ef233c] text-zinc-400 transition-all" title="Salin Link Panitia">
                                        <iconify-icon icon="lucide:copy" class="w-3.5 h-3.5"></iconify-icon>
                                    </button>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <button onclick="showToast('Edit Event: Computer Vision Edge')" class="text-zinc-300 hover:text-white font-semibold mr-3">Edit</button>
                                <button onclick="showToast('Hapus Event #3')" class="text-[#ef233c] hover:underline font-semibold">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
