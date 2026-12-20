<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Barokah Mart</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 18px; margin: 0; color: #15803d; }
        h2 { font-size: 12px; margin: 18px 0 6px; border-bottom: 1px solid #15803d; padding-bottom: 3px; }
        .muted { color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f0f0; text-align: left; padding: 5px 6px; border: 1px solid #ccc; font-size: 9px; }
        td { padding: 4px 6px; border: 1px solid #ddd; }
        .r { text-align: right; }
        .c { text-align: center; }
        .total td { font-weight: bold; background: #f7f7f7; }
        .ringkasan td { padding: 6px 8px; font-size: 11px; }
        .neg { color: #b91c1c; }
        .pos { color: #15803d; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>

@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp

<table style="border: none; margin-bottom: 4px;">
    <tr>
        <td style="border: none; padding: 0;">
            <h1>Barokah Mart</h1>
            <div style="font-size: 13px; font-weight: bold; margin-top: 2px;">Laporan Keuangan</div>
        </td>
        <td style="border: none; padding: 0;" class="r muted">
            Periode: <b style="color:#222;">{{ $periodeLabel }}</b><br>
            Dicetak: {{ $dicetak }}
        </td>
    </tr>
</table>

<h2>Ringkasan</h2>
<table class="ringkasan">
    <tr>
        <td>Omzet</td>
        <td class="r">{{ $rp($omzet) }}</td>
    </tr>
    <tr>
        <td>Modal barang terjual</td>
        <td class="r">{{ $rp($modal) }}</td>
    </tr>
    <tr class="total">
        <td>Laba kotor</td>
        <td class="r">{{ $rp($labaKotor) }}</td>
    </tr>
    <tr>
        <td>Biaya operasional</td>
        <td class="r">{{ $rp($totalBiaya) }}</td>
    </tr>
    <tr class="total">
        <td>Laba bersih</td>
        <td class="r {{ $labaBersih < 0 ? 'neg' : 'pos' }}">{{ $rp($labaBersih) }}</td>
    </tr>
</table>
<p class="muted" style="margin: 6px 0 0;">
    Pesanan dihitung: {{ $jumlahPesanan }}.
    Pesanan dibatalkan pada periode ini: {{ $jumlahDibatalkan }} ({{ $rp($nilaiDibatalkan) }}), tidak dihitung dalam laporan.
</p>

<h2>Daftar pesanan</h2>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Status</th>
            <th class="r">Omzet</th>
            <th class="r">Modal</th>
            <th class="r">Laba</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($barisPesanan as $b)
            <tr>
                <td>{{ $b['kode'] }}</td>
                <td>{{ $b['tanggal'] }}</td>
                <td>{{ $b['pelanggan'] }}</td>
                <td>{{ $b['status'] }}</td>
                <td class="r">{{ number_format($b['omzet'], 0, ',', '.') }}</td>
                <td class="r">{{ number_format($b['modal'], 0, ',', '.') }}</td>
                <td class="r">{{ number_format($b['laba'], 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="c muted">Tidak ada pesanan pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if ($barisPesanan->count())
        <tfoot>
            <tr class="total">
                <td colspan="4" class="r">Total</td>
                <td class="r">{{ number_format($omzet, 0, ',', '.') }}</td>
                <td class="r">{{ number_format($modal, 0, ',', '.') }}</td>
                <td class="r">{{ number_format($labaKotor, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    @endif
</table>

<h2>Produk terjual</h2>
<table>
    <thead>
        <tr>
            <th>Produk</th>
            <th class="r">Jumlah</th>
            <th class="r">Omzet</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($produkTerjual as $p)
            <tr>
                <td>{{ $p['nama'] }}</td>
                <td class="r">{{ $p['qty'] }}</td>
                <td class="r">{{ number_format($p['omzet'], 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="c muted">Belum ada produk terjual pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Biaya operasional</h2>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th class="r">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($biaya as $e)
            <tr>
                <td>{{ \Carbon\Carbon::parse($e->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $e->nama }}</td>
                <td>{{ $e->kategori }}</td>
                <td class="r">{{ number_format($e->jumlah, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="c muted">Tidak ada biaya operasional pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if ($biaya->count())
        <tfoot>
            <tr class="total">
                <td colspan="3" class="r">Total</td>
                <td class="r">{{ number_format($totalBiaya, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    @endif
</table>

</body>
</html>