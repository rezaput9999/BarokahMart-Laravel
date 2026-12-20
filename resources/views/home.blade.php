@extends('layouts.shop')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 space-y-10">
    <section class="bg-green-700 text-white rounded-2xl p-10">
        <h1 class="text-3xl font-extrabold max-w-xl">Kebutuhan pokok, diantar ke rumah.</h1>
        <p class="mt-3 max-w-lg">Belanja sembako lengkap dari Barokah Mart tanpa perlu datang ke toko.</p>
        <a href="{{ route('products.index') }}" class="inline-block mt-5 bg-amber-400 text-gray-900 font-semibold rounded-lg px-5 py-2.5">Belanja sekarang</a>
    </section>
    <section>
        <h2 class="text-xl font-extrabold mb-4">Belanja per kategori</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
            @foreach ($categories as $c)
                <a href="{{ route('products.index', ['kategori' => $c->slug]) }}" class="bg-white border rounded-xl p-4 text-center font-semibold">{{ $c->nama }}</a>
            @endforeach
        </div>
    </section>
    <section>
        <h2 class="text-xl font-extrabold mb-4">Produk terlaris</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($products as $product) @include('partials.product-card') @endforeach
        </div>
    </section>
    <section id="tentang" class="bg-white border rounded-2xl p-8">
        <h2 class="text-2xl font-extrabold mb-3">Tentang Kami</h2>
        <p class="mb-4">Barokah Mart adalah usaha di bidang penjualan sembako, seperti beras, minyak goreng, telur, dan berbagai kebutuhan pokok lainnya.</p>
        <ul class="list-disc ml-5 space-y-1 font-semibold"><li>Pelayanan cepat</li><li>Pengelolaan stok yang baik</li><li>Belanja tanpa perlu datang ke toko</li></ul>
    </section>
</div>
@endsection
