@extends('layouts.admin')
@section('title', 'Stok & Produk')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-extrabold">Stok &amp; Inventory</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-green-700 text-white font-semibold rounded-lg px-5 py-2.5">Tambah produk</a>
</div>
<div class="bg-white border rounded-xl overflow-x-auto">
<table class="w-full text-sm text-left">
    <thead class="text-gray-600"><tr><th class="p-3">Gambar</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($products as $p)
        <tr class="border-t">
            <td class="p-3">@if ($p->gambar)<img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" class="h-12 w-12 rounded-lg object-cover border">@else<div class="h-12 w-12 rounded-lg bg-green-50 border"></div>@endif</td><td class="font-semibold">{{ $p->nama }}</td>
            <td>{{ $p->category->nama }}</td>
            <td><input form="stok-{{ $p->id }}" type="number" min="0" name="harga" value="{{ $p->harga }}" class="w-28 rounded-lg border-gray-300 text-sm" aria-label="Harga {{ $p->nama }}"></td>
            <td><input form="stok-{{ $p->id }}" type="number" min="0" name="stok" value="{{ $p->stok }}" class="w-20 rounded-lg border-gray-300 text-sm" aria-label="Stok {{ $p->nama }}"></td>
            <td>
                @if ($p->stok == 0)<span class="px-2 py-1 rounded-full bg-red-100 text-red-900 text-xs font-semibold">Habis</span>
                @elseif ($p->stok <= 5)<span class="px-2 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-semibold">Stok menipis</span>
                @else<span class="px-2 py-1 rounded-full bg-green-100 text-green-900 text-xs font-semibold">Tersedia</span>@endif
            </td>
            <td class="space-x-2 py-2">
                <button form="stok-{{ $p->id }}" class="bg-green-700 text-white rounded-lg px-3 py-1.5 font-semibold">Simpan</button>
                <a href="{{ route('admin.products.edit', $p) }}" class="text-green-700 font-semibold">Edit</a>
                <button form="hapus-{{ $p->id }}" class="text-red-700 font-semibold" onclick="return confirm('Hapus produk ini?')">Hapus</button>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@foreach ($products as $p)
    <form id="stok-{{ $p->id }}" method="POST" action="{{ route('admin.products.stock', $p) }}">@csrf @method('PATCH')</form>
    <form id="hapus-{{ $p->id }}" method="POST" action="{{ route('admin.products.destroy', $p) }}">@csrf @method('DELETE')</form>
@endforeach
<div class="mt-4">{{ $products->links() }}</div>
@endsection