@extends('layouts.app')

@section('title', 'Login Pengelola')

@section('content')
    <section class="relative z-10 mx-auto max-w-md px-4 py-16">
        <div class="rounded-3xl border border-white/10 bg-zinc-950 p-7 sm:p-9">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#ef233c]">Akses pengelola</p>
            <h1 class="mt-2 font-manrope text-2xl font-bold text-white">Login Admin &amp; Panitia</h1>
            <p class="mt-2 text-xs leading-relaxed text-zinc-400">Admin masuk menggunakan email, sedangkan panitia masuk menggunakan username yang dibuat oleh admin tanpa perlu akun Gmail.</p>
            <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm text-zinc-300">Email atau Username</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Email admin atau username panitia" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white outline-none focus:border-[#ef233c]" />
                    @error('email') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm text-zinc-300">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white outline-none focus:border-[#ef233c]" />
                </div>
                <label class="flex items-center gap-2 text-xs text-zinc-400">
                    <input type="checkbox" name="remember" value="1" class="accent-[#ef233c]" />
                    Ingat saya
                </label>
                <button type="submit" class="w-full rounded-full bg-[#ef233c] px-6 py-3 text-sm font-bold text-white transition hover:bg-red-600">Masuk</button>
            </form>
        </div>
    </section>
@endsection
