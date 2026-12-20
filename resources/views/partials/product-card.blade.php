<div class="bg-white border rounded-xl p-4 flex flex-col">
    <a href="{{ route('products.show', $product) }}">
        <div class="relative h-32 rounded-lg bg-green-50 mb-3 overflow-hidden flex items-center justify-center text-sm text-green-800">
            @if ($product->diskon_aktif)
                <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold rounded px-2 py-0.5">
                    -{{ $product->diskon_persen }}%
                </span>
            @endif
            @if ($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}" class="h-full w-full object-cover">
            @else
                Foto produk
            @endif
        </div>
        <div class="font-semibold">{{ $product->nama }}</div>
    </a>
    @if ($product->diskon_aktif)
    <div class="text-xs text-gray-400 line-through">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
    <div class="text-sm font-bold text-red-600">Rp {{ number_format($product->harga_akhir, 0, ',', '.') }}</div>
    @else
        <div class="text-sm text-gray-600">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
    @endif
    @if ($product->stok > 0)
        <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-auto pt-3">@csrf
            <button class="w-full bg-green-700 text-white rounded-lg py-2 text-sm font-semibold">Tambah ke keranjang</button>
        </form>
    @else
        <div class="mt-auto pt-3 text-sm font-semibold text-red-700">Stok habis</div>
    @endif
</div>
