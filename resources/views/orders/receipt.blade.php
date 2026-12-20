<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->kode }}</title>
    <style>
        @page { margin: 12px 10px; }
        body { font-family: DejaVu Sans Mono, monospace; font-size: 8px; color: #000; margin: 0; }
        .c { text-align: center; }
        .r { text-align: right; }
        .b { font-weight: bold; }
        .nama { font-size: 12px; font-weight: bold; }
        .garis { border-top: 1px dashed #000; margin: 6px 0; height: 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        .stempel { text-align: center; font-weight: bold; font-size: 11px; border: 1px solid #000; padding: 3px; margin-top: 6px; }
    </style>
</head>
<body>
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $subtotal = $order->items->sum(fn ($i) => $i->harga * $i->qty);
@endphp

<div class="c">
    <div class="nama">{{ $toko['nama'] }}</div>
    <div>{{ $toko['alamat'] }}</div>
    <div>Telp: {{ $toko['telp'] }}</div>
</div>

<div class="garis"></div>

<table>
    <tr><td>No. Pesanan</td><td class="r">{{ $order->kode }}</td></tr>
    <tr><td>Tanggal</td><td class="r">{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
    <tr><td>Pelanggan</td><td class="r">{{ $order->user->name ?? '-' }}</td></tr>
    <tr><td>Dicetak</td><td class="r">{{ now()->format('d/m/Y H:i') }}</td></tr>
</table>

<div class="garis"></div>

<table>
    @foreach ($order->items as $i)
        <tr><td colspan="2" class="b">{{ $i->nama }}</td></tr>
        <tr>
            <td>{{ $i->qty }} x {{ number_format($i->harga, 0, ',', '.') }}</td>
            <td class="r">{{ number_format($i->harga * $i->qty, 0, ',', '.') }}</td>
        </tr>
    @endforeach
</table>

<div class="garis"></div>

<table>
    <tr><td>Subtotal</td><td class="r">{{ $rp($subtotal) }}</td></tr>
    <tr><td>Ongkir</td><td class="r">{{ $rp($order->ongkir) }}</td></tr>
    <tr class="b"><td>TOTAL</td><td class="r">{{ $rp($subtotal + $order->ongkir) }}</td></tr>
</table>

<div class="garis"></div>

<table>
    <tr><td>Metode</td><td class="r">{{ $order->metode_bayar }}{{ $order->channel !== $order->metode_bayar ? ' - ' . $order->channel : '' }}</td></tr>
    <tr><td>Status bayar</td><td class="r">{{ $order->status_bayar_label }}</td></tr>
    @if ($order->dibayar_at)
        <tr><td>Dibayar</td><td class="r">{{ $order->dibayar_at->format('d/m/Y H:i') }}</td></tr>
    @endif
    <tr><td>Status</td><td class="r">{{ $order->status_label }}</td></tr>
</table>

@if ($order->metode_kirim === 'ambil')
    <div class="garis"></div>
    <div>Pengambilan: Ambil di toko</div>
@elseif ($order->alamat)
    <div class="garis"></div>
    <div>Kirim ke:</div>
    <div>{{ $order->alamat }}</div>
@endif

<div class="stempel">
    @if ($order->status_bayar === 'lunas')
        LUNAS
    @elseif ($order->status_bayar === 'dikembalikan')
        DANA DIKEMBALIKAN
    @else
        BELUM DIBAYAR
    @endif
</div>

<div class="garis"></div>
<div class="c">Terima kasih sudah berbelanja<br>di {{ $toko['nama'] }}</div>
</body>
</html>
