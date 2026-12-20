@extends('layouts.admin')
@section('title', 'Kategori')
@section('content')
<h1 class="text-2xl font-extrabold mb-6">Kategori</h1>
<form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-3 mb-6">@csrf
    <label for="nama" class="sr-only">Nama kategori</label>
    <input id="nama" name="nama" placeholder="Nama kategori baru" class="rounded-lg border-gray-300" required>
    <button class="bg-green-700 text-white font-semibold rounded-lg px-5">Tambah</button>
</form>
<div class="bg-white border rounded-xl max-w-xl">
    @foreach ($categories as $c)
        <div class="flex justify-between items-center p-4 border-b last:border-0">
            <span class="font-semibold">{{ $c->nama }} <span class="text-sm text-gray-600">({{ $c->products_count }} produk)</span></span>
            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori beserta produknya?')">@csrf @method('DELETE')
                <button class="text-red-700 font-semibold">Hapus</button></form>
        </div>
    @endforeach
</div>
@endsection
