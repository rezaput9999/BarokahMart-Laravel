@extends('layouts.shop')
@section('title', $product->nama)
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 grid md:grid-cols-2 gap-8">
    <div class="h-72 rounded-2xl bg-green-50 overflow-hidden flex items-center justify-center text-green-800">
        @if ($product->gambar)<img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}" class="h-full w-full object-cover">@else Foto produk @endif
    </div>
    <div>
        <div class="text-sm text-gray-600">{{ $product->category->nama }}</div>
        <h1 class="text-3xl font-extrabold">{{ $product->nama }}</h1>
        @if ($product->diskon_aktif)
    <div class="my-3">
        <span class="text-gray-400 line-through">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
        <span class="ml-2 bg-red-600 text-white text-xs font-bold rounded px-2 py-0.5">-{{ $product->diskon_persen }}%</span>
        <div class="text-2xl font-bold text-red-600">Rp {{ number_format($product->harga_akhir, 0, ',', '.') }}</div>
        @if ($product->diskon_selesai)
            <div class="text-xs text-gray-500 mt-1">Promo sampai {{ $product->diskon_selesai->translatedFormat('d F Y, H:i') }}</div>
        @endif
    </div>
        @else
            <div class="text-2xl font-bold text-green-700 my-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
        @endif
        <p class="mb-4">{{ $product->deskripsi }}</p>
        <p class="text-sm mb-4">Stok: {{ $product->stok }}</p>
        @if ($product->stok > 0)
            <form method="POST" action="{{ route('cart.store', $product) }}" class="flex gap-3">@csrf
                <input type="number" name="qty" value="1" min="1" max="{{ $product->stok }}" class="w-24 rounded-lg border-gray-300" aria-label="Jumlah">
                <button class="bg-green-700 text-white font-semibold rounded-lg px-5 py-2">Tambah ke keranjang</button>
            </form>
        @else
            <p class="font-semibold text-red-700">Stok habis</p>
        @endif
    </div>
</div>
@if ($related->isNotEmpty())
<div class="max-w-6xl mx-auto px-4 pb-8"><h2 class="text-xl font-extrabold mb-4">Produk serupa</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">@foreach ($related as $product) @include('partials.product-card') @endforeach</div></div>
@endif
@endsection
