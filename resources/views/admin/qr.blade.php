@extends('layouts.app')
@section('title', 'Cetak QR')
@section('content')
<div class="flex items-center justify-between mb-4 print:hidden">
    <h1 class="text-2xl font-bold">QR semua rumah</h1>
    <button type="button" onclick="window.print()" class="bg-zinc-800 text-white rounded-md px-4 py-2 text-sm">Cetak</button>
</div>
<p class="text-sm text-zinc-600 mb-4 print:hidden">Tempel stiker QR di tempat yang mudah dijangkau petugas ronda. Isi QR adalah kode acak, bukan nomor rumah.</p>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
    @foreach ($rumah as $r)
        <div class="bg-white border rounded-md p-3 text-center break-inside-avoid">
            <div class="qr-kotak inline-block" data-token="{{ $r->qr_token }}"></div>
            <div class="font-bold mt-1">{{ $r->kode }}</div>
            <div class="text-sm text-zinc-600">{{ $r->nama }}</div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.querySelectorAll('.qr-kotak').forEach(function (k) {
        new QRCode(k, { text: 'JMP:' + k.dataset.token, width: 130, height: 130, correctLevel: QRCode.CorrectLevel.M });
    });
</script>
@endpush
