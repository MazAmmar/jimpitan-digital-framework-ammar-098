@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div>
        <h1 class="font-bold">Profil akun</h1>
        <p class="text-zinc-600 mt-1">Perbarui nama, username, atau kata sandi akun yang sedang digunakan.</p>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="bg-white rounded-xl p-5 md:p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block font-semibold mb-1">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
            @error('name')<p class="text-red-700 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="username" class="block font-semibold mb-1">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" autocomplete="username" required>
            <p class="text-zinc-500 text-sm mt-1">Minimal 3 karakter: huruf, angka, titik, garis bawah, atau tanda hubung. Username digunakan untuk login.</p>
            @error('username')<p class="text-red-700 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="border-t border-zinc-200 pt-5 space-y-4">
            <div>
                <h2 class="font-bold">Ubah kata sandi</h2>
                <p class="text-zinc-600 text-sm">Kosongkan kata sandi baru jika tidak ingin mengubahnya.</p>
            </div>
            <div>
                <label for="password" class="block font-semibold mb-1">Kata sandi baru</label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password">
                @error('password')<p class="text-red-700 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block font-semibold mb-1">Konfirmasi kata sandi baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
            </div>
        </div>

        <div class="border-t border-zinc-200 pt-5">
            <label for="current_password" class="block font-semibold mb-1">Kata sandi saat ini <span class="text-red-700">*</span></label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
            <p class="text-zinc-500 text-sm mt-1">Diperlukan untuk memastikan perubahan dilakukan oleh pemilik akun.</p>
            @error('current_password')<p class="text-red-700 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
            <a href="{{ url()->previous() }}" aria-label="Kembali ke halaman sebelumnya"
               class="inline-flex min-h-14 items-center justify-center gap-3 rounded-xl border-2 border-teal-800 bg-white px-5 py-3 text-base font-bold text-teal-900 shadow-sm transition-colors hover:bg-teal-50 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-teal-200 active:scale-[0.98]">
                <svg viewBox="0 0 24 24" class="h-6 w-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5m7 7-7-7 7-7" />
                </svg>
                <span>Kembali</span>
            </a>
            <button type="submit" class="senior-primary-button sm:w-auto">Simpan perubahan</button>
        </div>
    </form>

    <section class="bg-white rounded-xl p-5">
        <h2 class="font-bold">Informasi akun</h2>
        <dl class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div><dt class="text-zinc-500">Peran akun</dt><dd class="font-semibold">{{ ucfirst($user->role) }}</dd></div>
            <div><dt class="text-zinc-500">Akun dibuat</dt><dd class="font-semibold">{{ $user->created_at?->format('d-m-Y') ?? '-' }}</dd></div>
        </dl>
        <p class="text-zinc-500 text-sm mt-3">Peran dan keterkaitan akun rumah dikelola administrator, bukan melalui halaman profil ini.</p>
    </section>
</div>
@endsection
