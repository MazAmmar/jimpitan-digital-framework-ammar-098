@extends('layouts.app')
@section('title', 'Rumah')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
    <h1 class="text-2xl font-bold">Data rumah</h1>
    <a href="{{ route('admin.qr') }}" class="text-sm bg-zinc-800 text-white rounded-md px-3 py-1.5">Cetak semua QR</a>
</div>

<form method="POST" action="{{ route('admin.rumah.store') }}" class="bg-white rounded-md p-4 mb-6 grid sm:grid-cols-6 gap-3 items-end">
    @csrf
    <label class="text-sm">RT
        <input type="number" name="rt" value="{{ old('rt', 1) }}" min="1" max="99" required class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="text-sm">No. urut rumah
        <input type="number" name="urut" value="{{ old('urut') }}" min="1" max="999" required class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="text-sm sm:col-span-2">Nama kepala rumah
        <input name="nama" value="{{ old('nama') }}" required placeholder="Pak Budi" class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="text-sm">Alamat
        <input name="alamat" value="{{ old('alamat') }}" class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="text-sm">No. HP
        <input name="no_hp" value="{{ old('no_hp') }}" class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <button class="sm:col-span-6 bg-teal-800 hover:bg-teal-900 text-white rounded-md py-2 font-medium">Tambah rumah dan buat akun login</button>
</form>

<div class="bg-white rounded-md overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-zinc-50 text-left text-zinc-500">
            <tr><th class="px-4 py-2">Kode</th><th class="px-4 py-2">Nama</th><th class="px-4 py-2">Alamat</th>
                <th class="px-4 py-2 text-right">Kredit</th><th class="px-4 py-2">Status</th><th></th></tr>
        </thead>
        <tbody class="divide-y">
        @forelse ($rumah as $r)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $r->kode }}</td>
                <td class="px-4 py-2">{{ $r->nama }}</td>
                <td class="px-4 py-2">{{ $r->alamat }}</td>
                <td class="px-4 py-2 text-right font-medium {{ $r->kredit < 0 ? 'text-red-700' : '' }}">{{ $r->kredit }}</td>
                <td class="px-4 py-2">{{ $r->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="px-4 py-2 text-right"><a href="{{ route('admin.rumah.show', $r) }}" class="text-teal-800 hover:underline">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-zinc-500">Belum ada rumah.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
