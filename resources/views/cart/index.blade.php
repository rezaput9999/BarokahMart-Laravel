@extends('layouts.shop')
@section('title', 'Keranjang')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-extrabold mb-6">Keranjang belanja</h1>
    @forelse ($items as $item)
        <div class="bg-white border rounded-xl p-4 mb-3 flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[160px]">
                <div class="font-semibold">{{ $item->product->nama }}</div>
                <div class="text-sm text-gray-600">Rp {{ number_format($item->product->harga_akhir, 0, ',', '.') }}</div>
            </div>

            {{-- Tombol jumlah: minus / jumlah / plus --}}
            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                {{-- Kurangi --}}
                <form method="POST" action="{{ route('cart.update', $item) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="qty" value="{{ max(1, $item->qty - 1) }}">
                    <button type="submit"
                            aria-label="Kurangi jumlah"
                            class="w-9 h-9 text-lg font-bold text-green-700 hover:bg-green-50 disabled:text-gray-300 disabled:hover:bg-transparent disabled:cursor-not-allowed"
                            {{ $item->qty <= 1 ? 'disabled' : '' }}>−</button>
                </form>

                <span class="w-10 text-center font-semibold select-none" aria-label="Jumlah">{{ $item->qty }}</span>

                {{-- Tambah --}}
                <form method="POST" action="{{ route('cart.update', $item) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="qty" value="{{ min($item->product->stok, $item->qty + 1) }}">
                    <button type="submit"
                            aria-label="Tambah jumlah"
                            class="w-9 h-9 text-lg font-bold text-green-700 hover:bg-green-50 disabled:text-gray-300 disabled:hover:bg-transparent disabled:cursor-not-allowed"
                            {{ $item->qty >= $item->product->stok ? 'disabled' : '' }}>+</button>
                </form>
            </div>

            <div class="font-semibold w-32 text-right">Rp {{ number_format($item->qty * $item->product->harga_akhir, 0, ',', '.') }}</div>
            <form method="POST" action="{{ route('cart.destroy', $item) }}">@csrf @method('DELETE')
                <button class="text-red-700 font-semibold">Hapus</button>
            </form>
        </div>
    @empty
        <p>Keranjang masih kosong. <a class="text-green-700 font-semibold" href="{{ route('products.index') }}">Mulai belanja</a></p>
    @endforelse
    @if ($items->isNotEmpty())
        <div class="bg-white border rounded-xl p-5 mt-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="text-sm text-gray-500">Total belanja</div>
                <div class="text-2xl font-extrabold text-green-700">Rp {{ number_format($total, 0, ',', '.') }}</div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="border border-green-700 text-green-700 font-semibold rounded-lg px-6 py-3">Lanjut belanja</a>
                <a href="{{ route('checkout.show') }}" class="bg-amber-400 font-semibold rounded-lg px-6 py-3">Checkout</a>
            </div>
        </div>
    @endif
</div>
@endsection