@extends('layouts.shop')
@section('title', 'Pesanan ' . $order->kode)
@section('content')
@php
    $warna = [
        'dibayar'    => 'bg-blue-100 text-blue-700',
        'diproses'   => 'bg-yellow-100 text-yellow-700',
        'dikirim'    => 'bg-purple-100 text-purple-700',
        'selesai'    => 'bg-green-100 text-green-700',
        'dibatalkan' => 'bg-red-100 text-red-700',
    ][$order->status] ?? 'bg-gray-100 text-gray-700';

    $warnaBayar = [
        'belum_bayar'  => 'bg-orange-100 text-orange-700',
        'lunas'        => 'bg-green-100 text-green-700',
        'dikembalikan' => 'bg-gray-200 text-gray-700',
    ][$order->status_bayar] ?? 'bg-gray-100 text-gray-700';
@endphp
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">Invoice {{ $order->kode }}</h1>
            <p class="text-sm text-gray-600 mb-4 flex flex-wrap items-center gap-2">
                <span>{{ $order->created_at->format('d M Y H:i') }}</span>
                <span>&middot;</span>
                <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $warna }}">{{ $order->status_label }}</span>
                <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $warnaBayar }}">{{ $order->status_bayar_label }}</span>
            </p>
        </div>
        <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="bg-green-700 text-white font-semibold rounded-lg px-4 py-2 text-sm">Cetak struk</a>
    </div>

    @if ($order->status === 'dibatalkan')
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-4 text-sm">
            Pesanan ini dibatalkan{{ $order->dibatalkan_at ? ' pada ' . $order->dibatalkan_at->format('d M Y H:i') : '' }}.
        </div>
    @endif

    @if ($order->menungguPembayaran())
        @include('partials.payment-info')
    @elseif ($order->status_bayar === 'belum_bayar' && $order->metode_bayar === 'Tunai' && $order->status !== 'dibatalkan')
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-4 text-sm">
            Pembayaran <strong>tunai</strong>: siapkan Rp {{ number_format($order->total, 0, ',', '.') }} saat barang diterima.
        </div>
    @endif

    @if ($order->menungguPembayaran())

<div class="bg-white border rounded-xl p-5 mb-4">

    <h2 class="font-bold text-lg mb-3">
        Upload Bukti Pembayaran
    </h2>

    @if ($order->bukti_pembayaran)

        <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-3">
            Bukti pembayaran berhasil diunggah.

            <p class="text-sm mt-1">
                Status: Menunggu verifikasi admin.
            </p>
        </div>

    @else

        <p class="text-sm text-gray-600 mb-3">
            Silakan upload bukti pembayaran setelah melakukan
            pembayaran QRIS atau Transfer Bank.
        </p>

    @endif

    <form
        action="{{ route('orders.payment-proof', $order) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-3"
    >

        @csrf

        <div>
            <label class="block font-semibold text-sm mb-2">
                Pilih Bukti Pembayaran
            </label>

            <input
                type="file"
                name="bukti_pembayaran"
                accept=".jpg,.jpeg,.png,.pdf"
                required
                class="w-full border rounded-lg p-2 text-sm"
            >

            <p class="text-xs text-gray-500 mt-1">
                Format JPG, PNG, atau PDF. Maksimal 5 MB.
            </p>

            @error('bukti_pembayaran')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <button
            type="submit"
            class="bg-green-700 hover:bg-green-800 text-white
                   font-semibold px-5 py-2 rounded-lg"
        >
            {{ $order->bukti_pembayaran
                ? 'Ganti Bukti Pembayaran'
                : 'Upload Bukti Pembayaran' }}
        </button>

    </form>

</div>

@endif

    <div class="bg-white border rounded-xl p-6">
        @foreach ($order->items as $i)
            <div class="flex justify-between py-1"><span>{{ $i->nama }} x{{ $i->qty }}</span><span>Rp {{ number_format($i->harga * $i->qty, 0, ',', '.') }}</span></div>
        @endforeach
        <hr class="my-3">
        <div class="flex justify-between"><span>Ongkir</span><span>Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span></div>
        <div class="flex justify-between font-extrabold"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
        <p class="text-sm mt-4">Pembayaran: {{ $order->metode_bayar }}{{ $order->channel !== $order->metode_bayar ? ' (' . $order->channel . ')' : '' }}</p>
        @if ($order->metode_kirim_label)
            <p class="text-sm">Pengambilan: {{ $order->metode_kirim_label }}</p>
        @endif
        @if ($order->metode_kirim !== 'ambil')
            <p class="text-sm">Alamat: {{ $order->alamat }}</p>
        @endif
    </div>

    {{-- PENGEMBALIAN DANA --}}
    @if ($order->refund_status)
        @php
            $warnaRefund = [
                'diminta'      => 'bg-yellow-50 border-yellow-200 text-yellow-900',
                'disetujui'    => 'bg-blue-50 border-blue-200 text-blue-900',
                'dikembalikan' => 'bg-green-50 border-green-200 text-green-900',
                'ditolak'      => 'bg-red-50 border-red-200 text-red-900',
            ][$order->refund_status] ?? 'bg-gray-50 border-gray-200';
        @endphp
        <div class="border rounded-xl p-5 mt-4 text-sm {{ $warnaRefund }}">
            <div class="font-extrabold mb-1">Pengembalian dana: {{ $order->refund_label }}</div>
            <div>Rekening tujuan: {{ $order->refund_bank }} &middot; <span class="font-mono">{{ $order->refund_no_rekening }}</span> a.n. {{ $order->refund_atas_nama }}</div>
            <div>Alasan: {{ $order->refund_alasan }}</div>
            @if ($order->refund_catatan_admin)
                <div class="mt-1">Catatan admin: {{ $order->refund_catatan_admin }}</div>
            @endif
        </div>
    @endif

    @if ($order->bisaAjukanRefund())
        <details class="bg-white border rounded-xl p-5 mt-4" @if ($errors->has('refund_bank') || $errors->has('refund_no_rekening') || $errors->has('refund_atas_nama') || $errors->has('refund_alasan')) open @endif>
            <form method="POST" action="{{ route('orders.refund', $order) }}"enctype="multipart/form-data" class="space-y-3 mt-4"> @csrf
            <form method="POST" action="{{ route('orders.refund', $order) }}" class="space-y-3 mt-4">@csrf
                <p class="text-sm text-gray-600">Isi rekening tujuan. Admin akan mengirim kembali uang sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>.</p>
                <div>
                    <label for="refund_bank" class="text-sm font-semibold block mb-1">Bank / e-wallet</label>
                    <input id="refund_bank" name="refund_bank" value="{{ old('refund_bank') }}" placeholder="Contoh: BCA" class="w-full rounded-lg border-gray-300" required>
                    @error('refund_bank')<p class="text-xs text-red-700 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="refund_no_rekening" class="text-sm font-semibold block mb-1">Nomor rekening</label>
                    <input id="refund_no_rekening" name="refund_no_rekening" value="{{ old('refund_no_rekening') }}" inputmode="numeric" class="w-full rounded-lg border-gray-300" required>
                    @error('refund_no_rekening')<p class="text-xs text-red-700 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="refund_atas_nama" class="text-sm font-semibold block mb-1">Atas nama</label>
                    <input id="refund_atas_nama" name="refund_atas_nama" value="{{ old('refund_atas_nama', auth()->user()->name) }}" class="w-full rounded-lg border-gray-300" required>
                    @error('refund_atas_nama')<p class="text-xs text-red-700 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="refund_alasan" class="text-sm font-semibold block mb-1">Alasan pengembalian</label>
                    <textarea id="refund_alasan" name="refund_alasan" rows="3" class="w-full rounded-lg border-gray-300" required>{{ old('refund_alasan') }}</textarea>
                    @error('refund_alasan')<p class="text-xs text-red-700 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                   <label for="bukti_kerusakan" class="text-sm font-semibold block mb-1"> Foto Bukti Kerusakan Barang</label>
                   <input
                   type="file"
                   id="bukti_kerusakan"
                   name="bukti_kerusakan"
                   accept=".jpg,.jpeg,.png,.webp"
                   class="w-full rounded-lg border-gray-300 text-sm"
                   required
                   >
                   <p class="text-xs text-gray-500 mt-1">
                    Upload foto barang yang rusak. Format JPG, PNG, atau WEBP. Maksimal 5 MB.
                </p>
                
                @error('bukti_kerusakan')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
</div>
                <button class="bg-green-700 text-white font-semibold rounded-lg px-5 py-2">Kirim pengajuan</button>
            </form>
        </details>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 mt-6">
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-green-700">&larr; Kembali ke riwayat pesanan</a>

        @if ($order->status === 'dibayar')
            <form method="POST" action="{{ route('orders.cancel', $order) }}"
                  onsubmit="return confirm('Batalkan pesanan {{ $order->kode }}? Pesanan yang sudah dibatalkan tidak bisa diaktifkan lagi.')">
                @csrf @method('PATCH')
                <button type="submit" class="border border-red-600 text-red-700 hover:bg-red-50 font-semibold rounded-lg px-5 py-2">
                    Batalkan pesanan
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
