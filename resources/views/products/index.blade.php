@extends('layouts.shop')
@section('title', 'Produk - Barokah Mart')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    <div class="flex flex-wrap gap-2 mb-5">
        <a href="{{ route('products.index') }}" class="px-3 py-1.5 rounded-full border text-sm font-semibold {{ request('kategori') ? 'bg-white' : 'bg-green-700 text-white' }}">Semua</a>
        @foreach ($categories as $c)
            <a href="{{ route('products.index', ['kategori' => $c->slug]) }}"
               class="px-3 py-1.5 rounded-full border text-sm font-semibold {{ request('kategori') === $c->slug ? 'bg-green-700 text-white' : 'bg-white' }}">{{ $c->nama }}</a>
        @endforeach
    </div>
    <form method="GET" class="flex flex-wrap items-center gap-3 mb-4">
        <input type="hidden" name="q" value="{{ request('q') }}"><input type="hidden" name="kategori" value="{{ request('kategori') }}">
        <label for="sort" class="text-sm font-semibold">Urutkan</label>
        <select id="sort" name="sort" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm">
            @foreach (['' => 'Terbaru', 'termurah' => 'Harga terendah', 'termahal' => 'Harga tertinggi', 'nama' => 'Nama A-Z'] as $v => $l)<option value="{{ $v }}" @selected(request('sort') === $v || (!request('sort') && $v === ''))>{{ $l }}</option>@endforeach
        </select>
        <span class="text-sm text-gray-600">{{ $products->total() }} produk</span>
    </form>
    @if (request('q'))<p class="mb-3 text-sm">Hasil untuk "{{ request('q') }}"</p>@endif
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        @forelse ($products as $product) @include('partials.product-card')
        @empty <p class="col-span-full">Barang tidak tersedia.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
</div>
@endsection
