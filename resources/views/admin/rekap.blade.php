@extends('layouts.app')
@section('title', 'Rekap')
@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp
<div class="flex flex-wrap items-end justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold">Rekap harian</h1>
    <form method="GET" class="flex items-center gap-2">
        <input type="month" name="bulan" value="{{ $bulan }}" class="border rounded-md px-2 py-1.5 bg-white">
        <button class="bg-zinc-800 text-white rounded-md px-3 py-1.5 text-sm">Tampilkan</button>
    </form>
</div>
<p class="text-sm text-zinc-600 mb-3">Kredit admin dihitung per hari ronda. Setiap hari mulai dari nol, riwayatnya tetap tersimpan utuh.</p>

<div class="bg-white rounded-md overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-zinc-50 text-left text-zinc-500">
            <tr><th class="px-4 py-2">Tanggal rekap</th><th class="px-4 py-2 text-right">Rumah dipindai</th>
                <th class="px-4 py-2 text-right">Kredit admin</th><th class="px-4 py-2 text-right">Top-up</th>
                <th class="px-4 py-2 text-right">Biaya admin</th></tr>
        </thead>
        <tbody class="divide-y">
        @forelse ($rekap as $r)
            <tr class="hover:bg-zinc-50">
                <td class="px-4 py-2"><a href="{{ route('admin.rekap.hari', $r->tanggal_rekap) }}" class="text-teal-800 hover:underline">{{ \App\Support\Waktu::tanggal($r->tanggal_rekap) }}</a></td>
                <td class="px-4 py-2 text-right">{{ $r->jml_scan }}</td>
                <td class="px-4 py-2 text-right font-medium">{{ $r->kredit_admin }}</td>
                <td class="px-4 py-2 text-right">{{ $r->jml_topup }}</td>
                <td class="px-4 py-2 text-right">{{ $rp($r->biaya_admin) }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-zinc-500">Belum ada transaksi pada bulan ini.</td></tr>
        @endforelse
        </tbody>
        @if ($rekap->isNotEmpty())
            <tfoot class="bg-zinc-50 font-semibold">
                <tr><td class="px-4 py-2">Total bulan ini</td><td class="px-4 py-2 text-right">{{ $rekap->sum('jml_scan') }}</td>
                    <td class="px-4 py-2 text-right">{{ $rekap->sum('kredit_admin') }}</td><td class="px-4 py-2 text-right">{{ $rekap->sum('jml_topup') }}</td>
                    <td class="px-4 py-2 text-right">{{ $rp($rekap->sum('biaya_admin')) }}</td></tr>
            </tfoot>
        @endif
    </table>
</div>
@endsection
