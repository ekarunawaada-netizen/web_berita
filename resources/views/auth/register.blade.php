@extends('layouts.app')
@section('title', 'Daftar — BeritaAI')
@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-20">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 font-extrabold text-xl mb-6">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-xl">⚡</div>
                <span class="text-white">BeritaAI</span>
            </a>
            <h1 class="text-2xl font-black text-white">Buat Akun Baru</h1>
            <p class="text-slate-400 text-sm mt-1">Bergabung bersama BeritaAI</p>
        </div>

        <div class="bg-white/[0.04] border border-white/[0.08] rounded-2xl p-8">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-lg text-white placeholder:text-slate-500 text-sm outline-none focus:border-blue-500/60 @error('name') border-red-500/50 @enderror"
                           placeholder="Nama Anda" />
                    @error('name') <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-lg text-white placeholder:text-slate-500 text-sm outline-none focus:border-blue-500/60 @error('email') border-red-500/50 @enderror"
                           placeholder="email@contoh.com" />
                    @error('email') <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-xs font-semibold text-slate-400 mb-2">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-lg text-white placeholder:text-slate-500 text-sm outline-none focus:border-blue-500/60"
                           placeholder="Minimal 8 karakter" />
                    @error('password') <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-400 mb-2">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-lg text-white placeholder:text-slate-500 text-sm outline-none focus:border-blue-500/60"
                           placeholder="Ulangi password" />
                </div>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold hover:-translate-y-px transition-all shadow-[0_0_20px_rgba(59,130,246,0.3)]">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-sm text-slate-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-400 hover:underline font-medium">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
