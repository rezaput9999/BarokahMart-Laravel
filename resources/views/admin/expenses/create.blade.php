
@extends('layouts.admin')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold">Tambah Pengeluaran</h1>
    <p class="text-gray-500 text-sm mt-1">
        Masukkan biaya operasional Barokah Mart.
    </p>
</div>

<div class="bg-white border rounded-xl p-6 max-w-2xl">

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.expenses.store') }}">
        @csrf

        <div class="space-y-4">

            <div>
                <label class="block font-semibold text-sm mb-1">
                    Nama Pengeluaran
                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Contoh: Pembelian plastik kemasan"
                       class="w-full rounded-lg border-gray-300"
                       required>
            </div>

            <div>
                <label class="block font-semibold text-sm mb-1">
                    Kategori
                </label>

                <select name="kategori"
                        class="w-full rounded-lg border-gray-300"
                        required>
                    <option value="">Pilih Kategori</option>

                    @foreach (['Listrik', 'Internet', 'Transportasi', 'Kemasan', 'Perlengkapan', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            @selected(old('kategori') === $kategori)>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-sm mb-1">
                    Jumlah Pengeluaran (Rp)
                </label>

                <input type="number"
                       name="jumlah"
                       value="{{ old('jumlah') }}"
                       min="1"
                       placeholder="Contoh: 50000"
                       class="w-full rounded-lg border-gray-300"
                       required>
            </div>

            <div>
                <label class="block font-semibold text-sm mb-1">
                    Tanggal Pengeluaran
                </label>

                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', date('Y-m-d')) }}"
                       class="w-full rounded-lg border-gray-300"
                       required>
            </div>

            <div>
                <label class="block font-semibold text-sm mb-1">
                    Keterangan (Opsional)
                </label>

                <textarea name="keterangan"
                          rows="3"
                          placeholder="Tambahkan keterangan jika diperlukan"
                          class="w-full rounded-lg border-gray-300">{{ old('keterangan') }}</textarea>
            </div>

        </div>

        <div class="flex gap-3 mt-6">
            <a href="{{ route('admin.expenses.index') }}"
               class="border rounded-lg px-4 py-2 font-semibold text-sm">
                Kembali
            </a>

            <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white rounded-lg px-4 py-2 font-semibold text-sm">
                Simpan Pengeluaran
            </button>
        </div>

    </form>
</div>
@endsection
