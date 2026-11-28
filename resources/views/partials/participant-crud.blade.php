@php
    $isCreateError = old('form_scope') === 'registration-create';
    $isEditError = \Illuminate\Support\Str::startsWith((string) old('form_scope'), 'registration-edit-');
@endphp

<section
    data-admin-section="participants"
    data-bulk-selection-group="participants"
    data-force-open="{{ request()->hasAny(['page', 'q', 'event_id']) || $isCreateError || $isEditError || $errors->has('registration_ids') || $errors->has('registration_ids.0') ? 'true' : 'false' }}"
    class="overflow-hidden rounded-3xl border border-white/10 bg-zinc-950"
>
    <div class="admin-section-header flex flex-wrap items-center justify-between gap-4 border-b border-white/10 px-5 py-4 transition-colors">
        <div class="flex flex-wrap items-center gap-2.5">
            <h2 class="font-manrope text-lg font-bold text-white">Daftar peserta</h2>
            <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">{{ $registrations->total() }} peserta</span>
        </div>
        <button
            type="button"
            data-admin-section-toggle
            data-cta-enhanced="true"
            aria-expanded="true"
            aria-controls="section-body-participants"
            class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
        >
            <span data-toggle-label>Minimize</span>
            <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </button>
    </div>

    <div id="section-body-participants" data-admin-section-body class="admin-section-body">
        <div class="admin-section-inner">
            <div class="space-y-4 p-5">
                <form method="POST" action="{{ route($routePrefix.'.registrations.store') }}" class="grid gap-4 rounded-2xl border border-white/10 bg-black/40 p-4 md:grid-cols-3">
                    @csrf
                    <input type="hidden" name="form_scope" value="registration-create">
                    <label class="text-xs text-zinc-300">Event
                        <select name="event_id" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950 px-3 py-2.5 text-sm text-white">
                            <option value="">Pilih event</option>
                            @foreach ($events as $eventOption)
                                <option value="{{ $eventOption->id }}" @selected($isCreateError && old('event_id') == $eventOption->id)>
                                    {{ $eventOption->title }}
                                </option>
                            @endforeach
                        </select>
                        @if ($isCreateError)
                            @error('event_id') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        @endif
                    </label>
                    <label class="text-xs text-zinc-300">Nama peserta
                        <input name="name" value="{{ $isCreateError ? old('name') : '' }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                        @if ($isCreateError)
                            @error('name') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        @endif
                    </label>
                    <label class="text-xs text-zinc-300">Email peserta
                        <input type="email" name="email" value="{{ $isCreateError ? old('email') : '' }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                        @if ($isCreateError)
                            @error('email') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        @endif
                    </label>
                    <label class="flex items-center gap-2 text-xs text-zinc-300 md:col-span-2">
                        <input type="checkbox" name="send_email" value="1" class="accent-[#ef233c]">
                        Kirim tiket QR ke email peserta (jika SMTP aktif)
                    </label>
                    <button class="rounded-full bg-[#ef233c] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-red-600">Tambah peserta</button>
                </form>

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/10 bg-black/40 p-4">
                    <form method="GET" action="{{ route($routePrefix.'.index') }}" class="flex flex-wrap items-center gap-2">
                        <input
                            type="search"
                            name="q"
                            value="{{ $participantSearch ?? '' }}"
                            placeholder="Cari nama, email, atau kode..."
                            class="w-56 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs text-white"
                        >
                        <select name="event_id" class="rounded-xl border border-white/10 bg-zinc-950 px-3 py-2 text-xs text-white">
                            <option value="">Semua event</option>
                            @foreach ($events as $eventOption)
                                <option value="{{ $eventOption->id }}" @selected(($participantEventId ?? 0) === $eventOption->id)>
                                    {{ $eventOption->title }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded-full border border-white/15 px-3.5 py-2 text-xs font-semibold text-white hover:border-[#ef233c]">Cari</button>
                        @if (! empty($participantSearch) || ! empty($participantEventId))
                            <a href="{{ route($routePrefix.'.index') }}" class="rounded-full border border-white/10 px-3 py-2 text-xs text-zinc-300 hover:text-white">Reset</a>
                        @endif
                    </form>

                    <div class="flex flex-wrap items-center gap-3">
                        <form id="bulk-delete-form" method="POST" action="{{ route($routePrefix.'.registrations.bulk-destroy') }}" onsubmit="return confirm('Hapus permanen semua peserta yang dipilih? Data tiket, absensi, dan survei mereka juga akan dihapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" data-bulk-delete-button data-label="Hapus peserta terpilih" disabled class="rounded-full border border-red-500/30 px-4 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/10 disabled:cursor-not-allowed disabled:opacity-40">Hapus peserta terpilih (0)</button>
                        </form>
                        <p class="text-xs text-zinc-400">Pilih peserta pada halaman ini untuk menghapus beberapa sekaligus.</p>
                    </div>

                    @error('registration_ids')
                        <p class="w-full text-xs text-red-300">{{ $message }}</p>
                    @enderror
                    @error('registration_ids.0')
                        <p class="w-full text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="bg-white/5 text-zinc-400">
                        <tr>
                            <th class="px-5 py-3">
                                <input type="checkbox" data-bulk-select-all aria-label="Pilih semua peserta di halaman ini" class="accent-[#ef233c]">
                            </th>
                            <th class="px-5 py-3">Peserta</th>
                            <th class="px-4 py-3">Event</th>
                            <th class="px-4 py-3">Kode manual</th>
                            <th class="px-4 py-3">Masuk</th>
                            <th class="px-4 py-3">Pulang</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-zinc-300">
                        @forelse ($registrations as $registration)
                            @php
                                $editScope = 'registration-edit-'.$registration->id;
                                $isRowEditError = old('form_scope') === $editScope;
                            @endphp
                            <tr class="align-top">
                                <td class="px-5 py-3">
                                    <input type="checkbox" name="registration_ids[]" value="{{ $registration->id }}" form="bulk-delete-form" data-bulk-selection-item aria-label="Pilih {{ $registration->name }}" class="accent-[#ef233c]">
                                </td>
                                <td class="px-5 py-3">
                                    <span class="font-semibold text-white">{{ $registration->name }}</span>
                                    <br>{{ $registration->email }}
                                </td>
                                <td class="px-4 py-3">{{ $registration->event?->title ?? 'Event dihapus' }}</td>
                                <td class="px-4 py-3 font-mono text-white">{{ $registration->manual_code ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $registration->checked_in_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $registration->checked_out_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap items-start gap-2">
                                        <details @if ($isRowEditError) open @endif class="rounded-xl border border-white/10 bg-black/40">
                                            <summary class="cursor-pointer list-none px-3 py-2 text-xs font-semibold text-zinc-200 hover:text-white">Edit</summary>
                                            <form method="POST" action="{{ route($routePrefix.'.registrations.update', $registration) }}" class="grid min-w-[260px] gap-2.5 border-t border-white/10 p-3">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="form_scope" value="{{ $editScope }}">
                                                <label class="text-[11px] text-zinc-300">Event
                                                    <select name="event_id" required class="mt-1 w-full rounded-lg border border-white/10 bg-zinc-950 px-2.5 py-1.5 text-xs text-white">
                                                        @foreach ($events as $eventOption)
                                                            <option value="{{ $eventOption->id }}" @selected(($isRowEditError ? old('event_id') : $registration->event_id) == $eventOption->id)>
                                                                {{ $eventOption->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </label>
                                                <label class="text-[11px] text-zinc-300">Nama
                                                    <input name="name" value="{{ $isRowEditError ? old('name') : $registration->name }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs text-white">
                                                    @if ($isRowEditError)
                                                        @error('name') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                                    @endif
                                                </label>
                                                <label class="text-[11px] text-zinc-300">Email
                                                    <input type="email" name="email" value="{{ $isRowEditError ? old('email') : $registration->email }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs text-white">
                                                    @if ($isRowEditError)
                                                        @error('email') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                                    @endif
                                                </label>
                                                <label class="flex items-center gap-2 text-[11px] text-zinc-300">
                                                    <input type="checkbox" name="checked_in" value="1" @checked((bool) $registration->checked_in_at) class="accent-[#ef233c]">
                                                    Sudah absen masuk
                                                </label>
                                                <label class="flex items-center gap-2 text-[11px] text-zinc-300">
                                                    <input type="checkbox" name="checked_out" value="1" @checked((bool) $registration->checked_out_at) class="accent-[#ef233c]">
                                                    Sudah absen pulang
                                                </label>
                                                <button class="rounded-full border border-white/15 px-3 py-1.5 text-xs font-semibold text-white hover:border-[#ef233c]">Simpan perubahan</button>
                                            </form>
                                        </details>

                                        <form method="POST" action="{{ route($routePrefix.'.registrations.destroy', $registration) }}" onsubmit="return confirm('Hapus pendaftaran peserta ini secara permanen? Tiket, absensi, dan survei juga akan dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full border border-red-500/30 px-3 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/10">Hapus peserta</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-6 text-center text-zinc-500">Belum ada pendaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4">{{ $registrations->links() }}</div>
        </div>
    </div>
</section>
