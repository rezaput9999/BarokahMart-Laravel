@extends('layouts.shop')
@section('title', 'Checkout')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 grid md:grid-cols-2 gap-8"
     x-data="{
        metode: '{{ old('metode', 'Tunai') }}',
        kirim: '{{ old('metode_kirim', 'ambil') }}',
        subtotal: {{ (int) $subtotal }},
        ongkirAntar: {{ (int) $ongkirAntar }},
        get ongkir() { return this.kirim === 'antar' ? this.ongkirAntar : 0; },
        rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
     }">
    <div class="bg-white border rounded-xl p-6 self-start">
        <h2 class="font-extrabold text-lg mb-3">Ringkasan</h2>
        @foreach ($items as $i)
            <div class="flex justify-between text-sm py-1"><span>{{ $i->product->nama }} x{{ $i->qty }}</span><span>Rp {{ number_format($i->qty * $i->product->harga_akhir, 0, ',', '.') }}</span></div>
        @endforeach
        <hr class="my-3">
        <div class="flex justify-between text-sm"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
        <div class="flex justify-between text-sm"><span>Ongkir</span><span x-text="ongkir === 0 ? 'Rp 0 (Gratis)' : rp(ongkir)">Rp 0</span></div>
        <div class="flex justify-between font-extrabold mt-2"><span>Total</span><span x-text="rp(subtotal + ongkir)">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="bg-white border rounded-xl p-6 space-y-4">@csrf
        <div>
            <span class="font-semibold block mb-2">Pengambilan pesanan</span>
            <div class="space-y-2">
                <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer" :class="kirim === 'ambil' ? 'border-green-700 bg-green-50' : ''">
                    <input type="radio" name="metode_kirim" value="ambil" x-model="kirim" class="mt-1">
                    <span><span class="font-semibold block">Ambil di toko</span><span class="text-xs text-gray-600">Gratis, tanpa ongkir (Rp 0).</span></span>
                </label>
                <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer" :class="kirim === 'antar' ? 'border-green-700 bg-green-50' : ''">
                    <input type="radio" name="metode_kirim" value="antar" x-model="kirim" class="mt-1">
                    <span><span class="font-semibold block">Diantar karyawan</span><span class="text-xs text-gray-600">Ongkir Rp {{ number_format($ongkirAntar, 0, ',', '.') }}, ditambahkan ke total pesanan.</span></span>
                </label>
            </div>
            @error('metode_kirim')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>

        <div x-show="kirim === 'antar'" x-cloak>
            <label for="alamat" class="font-semibold block mb-1">Alamat pengiriman</label>
            <textarea id="alamat" name="alamat" rows="3" class="w-full rounded-lg border-gray-300" :required="kirim === 'antar'">{{ old('alamat', auth()->user()->address) }}</textarea>
            @error('alamat')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <span class="font-semibold block mb-2">Metode pembayaran</span>
            <div class="space-y-2">
                <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer" :class="metode === 'Tunai' ? 'border-green-700 bg-green-50' : ''">
                    <input type="radio" name="metode" value="Tunai" x-model="metode" class="mt-1">
                    <span><span class="font-semibold block">Tunai</span><span class="text-xs text-gray-600">Bayar langsung saat barang diterima / diambil.</span></span>
                </label>
                <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer" :class="metode === 'QRIS' ? 'border-green-700 bg-green-50' : ''">
                    <input type="radio" name="metode" value="QRIS" x-model="metode" class="mt-1">
                    <span><span class="font-semibold block">QRIS</span><span class="text-xs text-gray-600">Scan QR dengan e-wallet atau m-banking apa pun.</span></span>
                </label>
                <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer" :class="metode === 'Transfer Bank' ? 'border-green-700 bg-green-50' : ''">
                    <input type="radio" name="metode" value="Transfer Bank" x-model="metode" class="mt-1">
                    <span><span class="font-semibold block">Transfer Bank</span><span class="text-xs text-gray-600">Transfer ke rekening Barokah Mart.</span></span>
                </label>
            </div>
        </div>

        {{-- Petunjuk Tunai --}}
        <div x-show="metode === 'Tunai'" class="text-sm bg-stone-50 border rounded-lg p-3">
            Siapkan uang pas sebesar total pesanan. Pembayaran dicatat lunas oleh admin setelah uang diterima.
        </div>

        {{-- Petunjuk QRIS --}}
        <div x-show="metode === 'QRIS'" x-cloak class="text-sm bg-stone-50 border rounded-lg p-3 text-center">
            <img src="{{ asset($qris['gambar']) }}" alt="QRIS Barokah Mart" class="mx-auto w-56 max-w-full">
            <p class="font-semibold mt-2">{{ $qris['atas_nama'] }}</p>
            <p class="text-xs text-gray-600">Scan setelah pesanan dibuat. Nominal: <span x-text="rp(subtotal + ongkir)">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></p>
        </div>

        {{-- Pilih bank --}}
        <div x-show="metode === 'Transfer Bank'" x-cloak class="space-y-2">
            @forelse ($banks as $b)
                <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer text-sm">
                    <input type="radio" name="bank" value="{{ $b['bank'] }}" class="mt-1" @checked(old('bank') === $b['bank'])>
                    <span>
                        <span class="font-semibold block">{{ $b['bank'] }}</span>
                        <span class="block font-mono tracking-wide">{{ $b['no_rekening'] }}</span>
                        <span class="text-xs text-gray-600">a.n. {{ $b['atas_nama'] }}</span>
                    </span>
                </label>
            @empty
                <p class="text-sm text-red-700">Nomor rekening belum diatur oleh toko.</p>
            @endforelse
        </div>

        <button class="w-full bg-amber-400 font-semibold rounded-lg py-3">Buat pesanan</button>
        <p class="text-xs text-gray-600">Untuk QRIS &amp; transfer, pembayaran dikonfirmasi manual oleh admin setelah dana masuk.</p>
    </form>
</div>
@endsection
