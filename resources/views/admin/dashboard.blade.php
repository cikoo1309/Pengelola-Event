@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <section data-admin-dashboard class="relative z-10 mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Panel pengelola</p>
                <h1 class="mt-1 font-manrope text-2xl font-bold text-white">Dashboard Admin</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    data-admin-collapse-all
                    data-cta-enhanced="true"
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-300 transition hover:border-[#ef233c]/50 hover:text-white"
                >
                    Minimize semua
                </button>
                <button
                    type="button"
                    data-admin-expand-all
                    data-cta-enhanced="true"
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-300 transition hover:border-[#ef233c]/50 hover:text-white"
                >
                    Buka semua
                </button>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-zinc-300">{{ auth()->user()->name }}</span>
            </div>
        </div>

        @if (session('scannerLink'))
            <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-100">
                <p class="font-semibold">{{ session('status') }}</p>
                <a href="{{ session('scannerLink') }}" class="mt-2 block break-all font-mono text-xs underline">{{ session('scannerLink') }}</a>
                <p class="mt-2 text-xs text-emerald-100/70">Simpan link ini dengan aman. Token tidak ditampilkan lagi; buat link baru untuk mencabut link lama.</p>
            </div>
        @endif

        @if (session('email_error'))
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                {{ session('email_error') }}
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-zinc-950 p-5">
                <p class="text-xs text-zinc-400">Total pendaftar</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ $totalRegistrations }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-zinc-950 p-5">
                <p class="text-xs text-zinc-400">Peserta sudah masuk</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ $totalCheckIns }}</p>
            </div>
        </div>

        <section
            data-admin-section="manage-admins"
            data-force-open="{{ old('form_scope') === 'manage-admins' || ($errors->hasAny(['email', 'password']) && ! old('form_scope')) ? 'true' : 'false' }}"
            class="rounded-3xl border border-white/10 bg-zinc-950 p-5 sm:p-7"
        >
            <div class="admin-section-header flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-manrope text-lg font-bold text-white">Kelola akun admin</h2>
                        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">{{ $admins->count() }} akun</span>
                    </div>
                    <p class="mt-1 text-sm text-zinc-400">Tambah admin lain atau perbarui nama, email, dan password mereka.</p>
                </div>
                <button
                    type="button"
                    data-admin-section-toggle
                    data-cta-enhanced="true"
                    aria-expanded="true"
                    aria-controls="section-body-manage-admins"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
                >
                    <span data-toggle-label>Minimize</span>
                    <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
            </div>

            <div id="section-body-manage-admins" data-admin-section-body class="admin-section-body">
                <div class="admin-section-inner">
                    <div class="space-y-5 pt-5">
                        <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-4 rounded-2xl border border-white/10 bg-black/40 p-4 md:grid-cols-2">
                            @csrf
                            <input type="hidden" name="form_scope" value="manage-admins">
                            <label class="text-xs text-zinc-300">Nama admin
                                <input name="name" value="{{ old('form_scope') === 'manage-admins' ? old('name') : '' }}" required maxlength="255" autocomplete="name" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @if (old('form_scope') === 'manage-admins' || ! old('form_scope'))
                                    @error('name') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                @endif
                            </label>
                            <label class="text-xs text-zinc-300">Email admin
                                <input type="email" name="email" value="{{ old('form_scope') === 'manage-admins' ? old('email') : '' }}" required maxlength="255" autocomplete="email" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @if (old('form_scope') === 'manage-admins' || ! old('form_scope'))
                                    @error('email') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                @endif
                            </label>
                            <label class="text-xs text-zinc-300">Password (minimal 12 karakter)
                                <input type="password" name="password" required minlength="12" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @if (old('form_scope') === 'manage-admins' || ! old('form_scope'))
                                    @error('password') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                @endif
                            </label>
                            <label class="text-xs text-zinc-300">Konfirmasi password
                                <input type="password" name="password_confirmation" required minlength="12" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                            </label>
                            <button class="rounded-full bg-[#ef233c] px-5 py-3 text-sm font-bold text-white transition hover:bg-red-600 md:col-span-2">Tambah admin</button>
                        </form>

                        <div class="grid gap-4 lg:grid-cols-2">
                            @forelse ($admins as $admin)
                                <article class="space-y-4 rounded-2xl border border-white/10 p-4">
                                    <form method="POST" action="{{ route('admin.users.update', $admin) }}" class="grid gap-3 sm:grid-cols-2">
                                        @csrf
                                        @method('PUT')
                                        <label class="text-xs text-zinc-300">Nama
                                            <input name="name" value="{{ $admin->name }}" required maxlength="255" autocomplete="name" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <label class="text-xs text-zinc-300">Email
                                            <input type="email" name="email" value="{{ $admin->email }}" required maxlength="255" autocomplete="email" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <label class="text-xs text-zinc-300">Password baru (opsional)
                                            <input type="password" name="password" minlength="12" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <label class="text-xs text-zinc-300">Konfirmasi password baru
                                            <input type="password" name="password_confirmation" minlength="12" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <button class="rounded-full border border-white/15 px-4 py-2.5 text-xs font-semibold text-white transition hover:border-[#ef233c] sm:col-span-2">Simpan perubahan</button>
                                    </form>

                                    @if ($admin->is(auth()->user()))
                                        <p class="text-xs text-zinc-500">Akun yang sedang digunakan tidak dapat dihapus.</p>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.destroy', $admin) }}" onsubmit="return confirm('Hapus akun admin {{ $admin->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full border border-red-500/30 px-4 py-2.5 text-xs font-semibold text-red-200 transition hover:bg-red-500/10">Hapus admin</button>
                                        </form>
                                    @endif
                                </article>
                            @empty
                                <p class="text-sm text-zinc-400">Belum ada akun admin.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section
            data-admin-section="manage-panitia"
            data-force-open="{{ old('form_scope') === 'manage-panitia' || $errors->has('username') ? 'true' : 'false' }}"
            class="rounded-3xl border border-white/10 bg-zinc-950 p-5 sm:p-7"
        >
            <div class="admin-section-header flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-manrope text-lg font-bold text-white">Kelola akun panitia</h2>
                        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">{{ $panitiaUsers->count() }} akun</span>
                    </div>
                    <p class="mt-1 text-sm text-zinc-400">Buat akun panitia dengan username dan password tanpa perlu Gmail. Panitia memiliki akses QR scanner serta CRUD daftar peserta.</p>
                </div>
                <button
                    type="button"
                    data-admin-section-toggle
                    data-cta-enhanced="true"
                    aria-expanded="true"
                    aria-controls="section-body-manage-panitia"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
                >
                    <span data-toggle-label>Minimize</span>
                    <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
            </div>

            <div id="section-body-manage-panitia" data-admin-section-body class="admin-section-body">
                <div class="admin-section-inner">
                    <div class="space-y-5 pt-5">
                        <form method="POST" action="{{ route('admin.panitia.store') }}" class="grid gap-4 rounded-2xl border border-white/10 bg-black/40 p-4 md:grid-cols-2">
                            @csrf
                            <input type="hidden" name="form_scope" value="manage-panitia">
                            <label class="text-xs text-zinc-300">Nama panitia
                                <input name="name" value="{{ old('form_scope') === 'manage-panitia' ? old('name') : '' }}" required maxlength="255" autocomplete="name" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @if (old('form_scope') === 'manage-panitia')
                                    @error('name') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                @endif
                            </label>
                            <label class="text-xs text-zinc-300">Username panitia (tanpa spasi)
                                <input name="username" value="{{ old('form_scope') === 'manage-panitia' ? old('username') : '' }}" required maxlength="60" autocomplete="off" placeholder="mis. panitia_01" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @error('username') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                            </label>
                            <label class="text-xs text-zinc-300">Password (minimal 8 karakter)
                                <input type="password" name="password" required minlength="8" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @if (old('form_scope') === 'manage-panitia')
                                    @error('password') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                @endif
                            </label>
                            <label class="text-xs text-zinc-300">Konfirmasi password
                                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                            </label>
                            <button class="rounded-full bg-[#ef233c] px-5 py-3 text-sm font-bold text-white transition hover:bg-red-600 md:col-span-2">Tambah panitia</button>
                        </form>

                        <div class="grid gap-4 lg:grid-cols-2">
                            @forelse ($panitiaUsers as $panitia)
                                <article class="space-y-4 rounded-2xl border border-white/10 p-4">
                                    <form method="POST" action="{{ route('admin.panitia.update', $panitia) }}" class="grid gap-3 sm:grid-cols-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="form_scope" value="manage-panitia">
                                        <label class="text-xs text-zinc-300">Nama
                                            <input name="name" value="{{ $panitia->name }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <label class="text-xs text-zinc-300">Username
                                            <input name="username" value="{{ $panitia->username }}" required maxlength="60" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <label class="text-xs text-zinc-300">Password baru (opsional)
                                            <input type="password" name="password" minlength="8" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <label class="text-xs text-zinc-300">Konfirmasi password baru
                                            <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                        <button class="rounded-full border border-white/15 px-4 py-2.5 text-xs font-semibold text-white transition hover:border-[#ef233c] sm:col-span-2">Simpan perubahan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.panitia.destroy', $panitia) }}" onsubmit="return confirm('Hapus akun panitia {{ $panitia->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-full border border-red-500/30 px-4 py-2.5 text-xs font-semibold text-red-200 transition hover:bg-red-500/10">Hapus panitia</button>
                                    </form>
                                </article>
                            @empty
                                <p class="text-sm text-zinc-400">Belum ada akun panitia.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section
            data-admin-section="create-event"
            data-force-open="{{ $errors->hasAny(['title', 'starts_at', 'venue', 'description', 'image']) ? 'true' : 'false' }}"
            class="rounded-3xl border border-white/10 bg-zinc-950 p-5 sm:p-7"
        >
            <div class="admin-section-header flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="font-manrope text-lg font-bold text-white">Tambah event</h2>
                    <p class="mt-1 text-sm text-zinc-400">Buat jadwal seminar atau acara baru beserta status pembukaan pendaftaran.</p>
                </div>
                <button
                    type="button"
                    data-admin-section-toggle
                    data-cta-enhanced="true"
                    aria-expanded="true"
                    aria-controls="section-body-create-event"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
                >
                    <span data-toggle-label>Minimize</span>
                    <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
            </div>

            <div id="section-body-create-event" data-admin-section-body class="admin-section-body">
                <div class="admin-section-inner">
                    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="grid gap-4 pt-5 md:grid-cols-2">
                        @csrf
                        <label class="text-xs text-zinc-300">Nama event
                            <input name="title" value="{{ old('title') }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                            @error('title') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        </label>
                        <label class="text-xs text-zinc-300">Tanggal dan waktu
                            <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                            @error('starts_at') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        </label>
                        <label class="text-xs text-zinc-300">Lokasi
                            <input name="venue" value="{{ old('venue') }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                            @error('venue') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        </label>
                        <label class="text-xs text-zinc-300">Deskripsi
                            <textarea name="description" rows="2" maxlength="5000" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">{{ old('description') }}</textarea>
                            @error('description') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        </label>
                        <label class="text-xs text-zinc-300 md:col-span-2">Foto event (opsional, JPG/PNG/WEBP, maks. 5 MB)
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-[#ef233c] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                            @error('image') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                        </label>
                        <label class="flex items-center gap-2 text-xs text-zinc-300 md:col-span-2">
                            <input type="checkbox" name="registration_open" value="1" checked class="accent-[#ef233c]">
                            Buka pendaftaran
                        </label>
                        <button class="rounded-full bg-[#ef233c] px-5 py-3 text-sm font-bold text-white transition hover:bg-red-600 md:col-span-2">Simpan event</button>
                    </form>
                </div>
            </div>
        </section>

        <section
            data-admin-section="manage-events"
            data-bulk-selection-group="events"
            data-force-open="{{ session('scannerLink') || $errors->hasAny(['image', 'event_ids']) || $errors->has('event_ids.*') ? 'true' : 'false' }}"
            class="rounded-3xl border border-white/10 bg-zinc-950 p-5 sm:p-7"
        >
            <div class="admin-section-header flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-manrope text-lg font-bold text-white">Kelola event dan link scanner</h2>
                        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">{{ $events->count() }} event</span>
                    </div>
                    <p class="mt-1 text-sm text-zinc-400">Perbarui detail acara, aktifkan scanner, atau buat link scanner baru.</p>
                </div>
                <button
                    type="button"
                    data-admin-section-toggle
                    data-cta-enhanced="true"
                    aria-expanded="true"
                    aria-controls="section-body-manage-events"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
                >
                    <span data-toggle-label>Minimize</span>
                    <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
            </div>

            <div id="section-body-manage-events" data-admin-section-body class="admin-section-body">
                <div class="admin-section-inner">
                    <div class="space-y-4 pt-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/10 bg-black/40 p-4">
                            <label class="flex items-center gap-2 text-xs text-zinc-300">
                                <input type="checkbox" data-bulk-select-all aria-label="Pilih semua event" class="accent-[#ef233c]">
                                Pilih semua event
                            </label>
                            <form id="bulk-event-delete-form" method="POST" action="{{ route('admin.events.bulk-destroy') }}" class="flex flex-wrap items-center gap-3" onsubmit="return confirm('Hapus semua event yang dipilih dari daftar aktif? Testimoni tetap disimpan. Data peserta hanya ikut dihapus jika opsi dicentang.')">
                                @csrf
                                @method('DELETE')
                                <label class="flex items-center gap-2 text-xs text-zinc-300">
                                    <input type="checkbox" name="delete_registrations" value="1" class="accent-[#ef233c]">
                                    Hapus juga pendaftar event terpilih
                                </label>
                                <button type="submit" data-bulk-delete-button data-label="Hapus event terpilih" disabled class="rounded-full border border-red-500/30 px-4 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/10 disabled:cursor-not-allowed disabled:opacity-40">Hapus event terpilih (0)</button>
                            </form>
                            @error('event_ids')
                                <p class="w-full text-xs text-red-300">{{ $message }}</p>
                            @enderror
                            @foreach ($errors->get('event_ids.*') as $message)
                                <p class="w-full text-xs text-red-300">{{ $message }}</p>
                            @endforeach
                        </div>
                        @forelse ($events as $event)
                            <article class="rounded-2xl border border-white/10 bg-black/40 p-5 sm:p-6">
                                <label class="mb-4 flex items-center gap-2 text-xs text-zinc-300">
                                    <input type="checkbox" name="event_ids[]" value="{{ $event->id }}" form="bulk-event-delete-form" data-bulk-selection-item aria-label="Pilih event {{ $event->title }}" class="accent-[#ef233c]">
                                    Pilih event ini
                                </label>
                                <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                                    @csrf
                                    @method('PUT')
                                    <label class="text-xs text-zinc-300">Nama event
                                        <input name="title" value="{{ $event->title }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                    </label>
                                    <label class="text-xs text-zinc-300">Tanggal dan waktu
                                        <input type="datetime-local" name="starts_at" value="{{ $event->starts_at->format('Y-m-d\TH:i') }}" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                    </label>
                                    <label class="text-xs text-zinc-300">Lokasi
                                        <input name="venue" value="{{ $event->venue }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                    </label>
                                    <label class="text-xs text-zinc-300">Deskripsi
                                        <textarea name="description" rows="2" maxlength="5000" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">{{ $event->description }}</textarea>
                                    </label>
                                    <div class="space-y-2 md:col-span-2">
                                        @if ($event->image_path)
                                            <img src="{{ Storage::disk('public')->url($event->image_path) }}" alt="Foto {{ $event->title }}" class="h-24 w-40 rounded-xl border border-white/10 object-cover">
                                        @endif
                                        <label class="block text-xs text-zinc-300">Ganti foto event (JPG/PNG/WEBP, maks. 5 MB)
                                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-[#ef233c] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                                            @error('image') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                                        </label>
                                        @if ($event->image_path)
                                            <label class="flex items-center gap-2 text-xs text-zinc-300">
                                                <input type="checkbox" name="remove_image" value="1" class="accent-[#ef233c]">
                                                Hapus foto saat menyimpan
                                            </label>
                                        @endif
                                    </div>
                                    <label class="flex items-center gap-2 text-xs text-zinc-300 md:col-span-2">
                                        <input type="checkbox" name="registration_open" value="1" @checked($event->registration_open) class="accent-[#ef233c]">
                                        Pendaftaran dibuka
                                    </label>
                                    <div class="flex flex-wrap items-center justify-between gap-3 md:col-span-2">
                                        <p class="text-xs text-zinc-400">{{ $event->registrations_count }} peserta · {{ $event->checked_in_count }} sudah masuk</p>
                                        <button class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white hover:border-[#ef233c]">Simpan perubahan</button>
                                    </div>
                                </form>
                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-4">
                                    <form method="POST" action="{{ route('admin.events.scanner', $event) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="scanner_enabled" value="0">
                                        <input type="checkbox" name="scanner_enabled" value="1" @checked($event->scanner_enabled) onchange="this.form.submit()" class="accent-[#ef233c]">
                                        <span class="text-xs text-zinc-300">Scanner {{ $event->scanner_enabled ? 'aktif' : 'nonaktif' }}</span>
                                    </form>
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.events.scanner-link', $event) }}">
                                            @csrf
                                            <button class="rounded-full border border-[#ef233c]/50 px-4 py-2 text-xs font-semibold text-red-200 hover:bg-[#ef233c]/10">
                                                Buat / cabut link scanner
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="flex flex-wrap items-center gap-2" onsubmit="return confirm('Hapus event dari daftar aktif? Testimoni tetap disimpan. Data peserta hanya ikut dihapus jika opsi di bawah dicentang.')">
                                            @csrf
                                            @method('DELETE')
                                            <label class="flex items-center gap-2 px-2 py-2 text-xs text-zinc-300">
                                                <input type="checkbox" name="delete_registrations" value="1" class="accent-[#ef233c]">
                                                Hapus juga semua data peserta
                                            </label>
                                            <button class="rounded-full border border-red-500/30 px-4 py-2 text-xs text-red-200 hover:bg-red-500/10">Hapus event</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="rounded-2xl border border-white/10 bg-black/40 p-6 text-sm text-zinc-400">Belum ada event.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section
            data-admin-section="manage-testimonials"
            data-bulk-selection-group="testimonials"
            data-force-open="{{ $errors->hasAny(['name', 'quote', 'testimonial_ids']) || $errors->has('testimonial_ids.*') ? 'true' : 'false' }}"
            class="rounded-3xl border border-white/10 bg-zinc-950 p-5 sm:p-7"
        >
            <div class="admin-section-header flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-manrope text-lg font-bold text-white">Kelola testimoni website</h2>
                        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">{{ $testimonials->count() }} testimoni</span>
                    </div>
                    <p class="mt-1 text-sm text-zinc-400">Bagikan pendapat positif pengguna tentang manfaat website untuk mencari informasi seminar dan mendaftar.</p>
                </div>
                <button
                    type="button"
                    data-admin-section-toggle
                    data-cta-enhanced="true"
                    aria-expanded="true"
                    aria-controls="section-body-manage-testimonials"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 transition hover:border-[#ef233c]/60 hover:bg-white/10 hover:text-white"
                >
                    <span data-toggle-label>Minimize</span>
                    <svg class="admin-section-chevron h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
            </div>

            <div id="section-body-manage-testimonials" data-admin-section-body class="admin-section-body">
                <div class="admin-section-inner">
                    <div class="space-y-5 pt-5">
                        <form method="POST" action="{{ route('admin.testimonials.store') }}" class="grid gap-4 rounded-2xl border border-white/10 bg-black/40 p-4 md:grid-cols-2">
                            @csrf
                            <label class="text-xs text-zinc-300">Nama pengguna
                                <input name="name" value="{{ old('name') }}" required maxlength="120" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                @error('name') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                            </label>
                            <label class="text-xs text-zinc-300 md:col-span-2">Hal positif dari website
                                <textarea name="quote" rows="3" maxlength="1500" placeholder="Contoh: Berkat website ini, saya mudah mengetahui info seminar AI terbaru." required class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">{{ old('quote') }}</textarea>
                                @error('quote') <span class="mt-1 block text-red-300">{{ $message }}</span> @enderror
                            </label>
                            <button class="rounded-full bg-[#ef233c] px-5 py-3 text-sm font-bold text-white transition hover:bg-red-600 md:col-span-2">Tambah testimoni</button>
                        </form>

                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/10 bg-black/40 p-4">
                            <label class="flex items-center gap-2 text-xs text-zinc-300">
                                <input type="checkbox" data-bulk-select-all aria-label="Pilih semua testimoni" class="accent-[#ef233c]">
                                Pilih semua testimoni
                            </label>
                            <form id="bulk-testimonial-delete-form" method="POST" action="{{ route('admin.testimonials.bulk-destroy') }}" onsubmit="return confirm('Hapus permanen semua testimoni yang dipilih?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" data-bulk-delete-button data-label="Hapus testimoni terpilih" disabled class="rounded-full border border-red-500/30 px-4 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/10 disabled:cursor-not-allowed disabled:opacity-40">Hapus testimoni terpilih (0)</button>
                            </form>
                            @error('testimonial_ids')
                                <p class="w-full text-xs text-red-300">{{ $message }}</p>
                            @enderror
                            @foreach ($errors->get('testimonial_ids.*') as $message)
                                <p class="w-full text-xs text-red-300">{{ $message }}</p>
                            @endforeach
                        </div>

                        <div class="grid gap-4 lg:grid-cols-2">
                            @forelse ($testimonials as $testimonial)
                                <article class="space-y-4 rounded-2xl border border-white/10 p-4">
                                    <label class="flex items-center gap-2 text-xs text-zinc-300">
                                        <input type="checkbox" name="testimonial_ids[]" value="{{ $testimonial->id }}" form="bulk-testimonial-delete-form" data-bulk-selection-item aria-label="Pilih testimoni dari {{ $testimonial->name }}" class="accent-[#ef233c]">
                                        Pilih testimoni ini
                                    </label>
                                    @if ($testimonial->is_demo)
                                        <span class="inline-flex rounded-full border border-amber-400/30 bg-amber-400/10 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-amber-200">Contoh demo</span>
                                    @endif
                                    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" class="grid gap-3">
                                        @csrf
                                        @method('PUT')
                                            <label class="text-xs text-zinc-300">Nama pengguna
                                            <input name="name" value="{{ $testimonial->name }}" required maxlength="120" class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">
                                        </label>
                                            <label class="text-xs text-zinc-300">Hal positif dari website
                                            <textarea name="quote" rows="3" maxlength="1500" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white">{{ $testimonial->quote }}</textarea>
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-zinc-300">
                                            <input type="checkbox" name="is_demo" value="1" @checked($testimonial->is_demo) class="accent-[#ef233c]">
                                            Tandai sebagai contoh demo
                                        </label>
                                        <button class="rounded-full border border-white/15 px-4 py-2.5 text-xs font-semibold text-white transition hover:border-[#ef233c]">Simpan perubahan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-full border border-red-500/30 px-4 py-2.5 text-xs font-semibold text-red-200 transition hover:bg-red-500/10">Hapus testimoni</button>
                                    </form>
                                </article>
                            @empty
                                <p class="text-sm text-zinc-400">Belum ada testimoni. Tambahkan kutipan peserta yang sudah mendapat persetujuan untuk ditampilkan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.qr-scanner', ['events' => $events])

        @include('partials.participant-crud', [
            'routePrefix' => 'admin',
            'events' => $events,
            'registrations' => $registrations,
            'participantSearch' => $participantSearch,
            'participantEventId' => $participantEventId,
        ])
    </section>
@endsection
