{{-- Petunjuk pembayaran untuk pesanan yang belum dibayar. Butuh: $order, $banks, $qris --}}
<div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-4">
    <h2 class="font-extrabold mb-1">Selesaikan pembayaran</h2>
    <p class="text-sm mb-3">Total yang harus dibayar: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>. Admin akan menandai pesanan lunas setelah dana kami terima.</p>

    @if ($order->metode_bayar === 'QRIS')
        <div class="text-center bg-white border rounded-lg p-4">
            <img src="{{ asset($qris['gambar']) }}" alt="QRIS Barokah Mart" class="mx-auto w-60 max-w-full">
            <p class="font-semibold mt-2">{{ $qris['atas_nama'] }}</p>
            <p class="text-xs text-gray-600">Scan dengan e-wallet / m-banking, lalu masukkan nominal sesuai total.</p>
        </div>
    @elseif ($order->metode_bayar === 'Transfer Bank')
        @php $rek = collect($banks)->firstWhere('bank', $order->channel); @endphp
        @if ($rek)
            <div class="bg-white border rounded-lg p-4 text-sm">
                <div class="text-gray-600">Transfer ke {{ $rek['bank'] }}</div>
                <div class="text-2xl font-mono font-bold tracking-wide">{{ $rek['no_rekening'] }}</div>
                <div>a.n. {{ $rek['atas_nama'] }}</div>
            </div>
        @else
            <p class="text-sm text-red-700">Rekening {{ $order->channel }} tidak ditemukan. Hubungi admin.</p>
        @endif
    @endif
</div>
