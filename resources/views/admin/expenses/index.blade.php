
@extends('layouts.admin')

@section('title', 'Biaya Operasional')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold">Biaya Operasional</h1>
        <p class="text-gray-500 text-sm mt-1">
            Kelola pengeluaran operasional Barokah Mart.
        </p>
    </div>

    <a href="{{ route('admin.expenses.create') }}"
       class="bg-green-700 hover:bg-green-800 text-white rounded-lg px-4 py-2 font-semibold text-sm">
        + Tambah Pengeluaran
    </a>
</div>

@if (session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Total Pengeluaran</p>
        <h2 class="text-2xl font-extrabold text-red-600 mt-2">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </h2>
    </div>

    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Jumlah Data Pengeluaran</p>
        <h2 class="text-2xl font-extrabold mt-2">
            {{ $expenses->total() }} Data
        </h2>
    </div>
</div>

<div class="bg-white border rounded-xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-600 bg-gray-50">
            <tr>
                <th class="p-3">Nama Pengeluaran</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($expenses as $expense)
                <tr class="border-t">
                    <td class="p-3 font-semibold">
                        {{ $expense->nama }}
                    </td>

                    <td>{{ $expense->kategori }}</td>

                    <td class="font-semibold text-red-600">
                        Rp {{ number_format($expense->jumlah, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($expense->tanggal)->format('d M Y') }}
                    </td>

                    <td>{{ $expense->keterangan ?? '-' }}</td>

                    <td class="p-3">
                        <form method="POST"
                              action="{{ route('admin.expenses.destroy', $expense) }}"
                              onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white rounded-lg px-3 py-2 text-xs font-semibold">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        Belum ada data biaya operasional.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $expenses->links() }}
</div>
@endsection
