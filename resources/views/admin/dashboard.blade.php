@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- HEADER DASHBOARD --}}
<div class="mb-6">
    <h1 class="text-2xl font-extrabold">Dashboard Admin</h1>
    <p class="text-gray-500 text-sm mt-1">
        Ringkasan aktivitas Barokah Mart.
    </p>
</div>

{{-- FILTER PERIODE --}}
<div class="bg-white border rounded-xl p-5 mb-6">

    <div class="mb-4">
        <h2 class="text-lg font-bold">Ringkasan Keuangan</h2>
        <p class="text-sm text-gray-500 mt-1">
            Periode: <b>{{ $labelPeriode }}</b>
        </p>
    </div>

    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-3">

        <div>
            <label class="block text-xs text-gray-500 mb-1">Pilihan cepat</label>
            <select
                name="periode"
                onchange="this.form.dari.value=''; this.form.sampai.value=''; this.form.submit()"
                class="border rounded-lg px-4 py-2 bg-white shadow-sm focus:ring-2 focus:ring-green-500"
            >
                @if ($periode == 'custom')
                    <option value="custom" selected>Rentang tanggal</option>
                @endif

                <option value="today" {{ $periode == 'today' ? 'selected' : '' }}>Hari ini</option>
                <option value="month" {{ $periode == 'month' ? 'selected' : '' }}>Bulan ini</option>
                <option value="year" {{ $periode == 'year' ? 'selected' : '' }}>Tahun ini</option>
                <option value="all" {{ $periode == 'all' ? 'selected' : '' }}>Semua waktu</option>
            </select>
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1">Dari tanggal</label>
            <input
                type="date"
                name="dari"
                value="{{ $dariInput }}"
                class="border rounded-lg px-3 py-2 bg-white shadow-sm focus:ring-2 focus:ring-green-500"
            >
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1">Sampai tanggal</label>
            <input
                type="date"
                name="sampai"
                value="{{ $sampaiInput }}"
                class="border rounded-lg px-3 py-2 bg-white shadow-sm focus:ring-2 focus:ring-green-500"
            >
        </div>

        <button type="submit" class="bg-green-700 text-white font-semibold rounded-lg px-4 py-2">
            Terapkan
        </button>

        <a
            href="{{ route('admin.reports.pdf', array_filter(request()->only(['periode', 'dari', 'sampai']))) }}"
            class="border border-green-700 text-green-700 font-semibold rounded-lg px-4 py-2"
        >
            Export PDF
        </a>

    </form>

</div>

{{-- KARTU STATISTIK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    {{-- Omzet --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Omzet</p>
        <h2 class="text-2xl font-extrabold text-green-700 mt-2">
            Rp {{ number_format($pendapatanKotor, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Modal --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Modal Barang Terjual</p>
        <h2 class="text-2xl font-extrabold mt-2">
            Rp {{ number_format($totalModal, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Laba Kotor --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Laba Kotor</p>
        <h2 class="text-2xl font-extrabold text-green-700 mt-2">
            Rp {{ number_format($labaKotor, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Biaya Operasional --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Biaya Operasional</p>
        <h2 class="text-2xl font-extrabold text-red-600 mt-2">
            Rp {{ number_format($totalBiayaOperasional, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Laba Bersih --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Laba Bersih</p>
        <h2 class="text-2xl font-extrabold {{ $labaBersih < 0 ? 'text-red-600' : 'text-green-700' }} mt-2">
            Rp {{ number_format($labaBersih, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Total Pesanan --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Total Pesanan (Semua Waktu)</p>
        <h2 class="text-2xl font-extrabold mt-2">
            {{ $jumlahPesanan }} Pesanan
        </h2>
    </div>

    {{-- Pesanan Dibatalkan --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Pesanan Dibatalkan (Semua Waktu)</p>
        <h2 class="text-2xl font-extrabold text-red-600 mt-2">
            {{ $jumlahDibatalkan }} Pesanan
        </h2>
        <p class="text-xs text-gray-500 mt-1">
            Nilai: Rp {{ number_format($nilaiDibatalkan, 0, ',', '.') }}
        </p>
    </div>

    {{-- Produk --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Jumlah Produk</p>
        <h2 class="text-2xl font-extrabold mt-2">
            {{ $jumlahProduk }} Produk
        </h2>
    </div>

    {{-- Pelanggan --}}
    <div class="bg-white border rounded-xl p-5">
        <p class="text-sm text-gray-500">Jumlah Pelanggan</p>
        <h2 class="text-2xl font-extrabold mt-2">
            {{ $jumlahPelanggan }} Pelanggan
        </h2>
    </div>

</div>

{{-- GRAFIK --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

    {{-- Grafik Modal dan Laba Kotor --}}
    <div class="bg-white border rounded-xl p-5">
        <h2 class="text-lg font-bold mb-4">
            Perbandingan Modal dan Laba Kotor
        </h2>

        <div class="max-w-sm mx-auto">
            <canvas id="grafikModalLaba"></canvas>
        </div>
    </div>

    {{-- Grafik Penjualan Mengikuti Periode --}}
    <div class="bg-white border rounded-xl p-5">
        <h2 class="text-lg font-bold mb-4">
            {{ $judulGrafik }}
        </h2>

        <canvas id="grafikPenjualanHarian"></canvas>
    </div>

</div>

{{-- STOK MENIPIS --}}
<div class="bg-white border rounded-xl p-5 mb-6">

    <h2 class="text-lg font-bold mb-4">
        Stok Menipis / Habis
    </h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-gray-600 bg-gray-50">
                <tr>
                    <th class="p-3">Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($stokMenipis as $product)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">
                            {{ $product->nama }}
                        </td>

                        <td>
                            {{ $product->category->nama ?? '-' }}
                        </td>

                        <td>
                            <span class="{{ $product->stok == 0 ? 'text-red-600' : 'text-amber-600' }} font-semibold">
                                {{ $product->stok }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-4 text-center text-gray-500">
                            Tidak ada produk dengan stok menipis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- PESANAN TERBARU --}}
<div class="bg-white border rounded-xl p-5">

    <h2 class="text-lg font-bold mb-4">
        Pesanan Terbaru
    </h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-gray-600 bg-gray-50">
                <tr>
                    <th class="p-3">Kode</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pesananTerbaru as $order)
                    @php
                        $warna = [
                            'dibayar'    => 'bg-blue-100 text-blue-700',
                            'diproses'   => 'bg-yellow-100 text-yellow-700',
                            'dikirim'    => 'bg-purple-100 text-purple-700',
                            'selesai'    => 'bg-green-100 text-green-700',
                            'dibatalkan' => 'bg-red-100 text-red-700',
                        ][$order->status] ?? 'bg-gray-100 text-gray-700';
                    @endphp

                    <tr class="border-t {{ $order->status === 'dibatalkan' ? 'bg-red-50' : '' }}">
                        <td class="p-3 font-semibold">
                            {{ $order->kode }}
                        </td>

                        <td>
                            {{ $order->user->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $order->created_at->format('d M Y H:i') }}

                            @if ($order->dibatalkan_at)
                                <div class="text-xs text-red-500">
                                    Dibatalkan {{ $order->dibatalkan_at->format('d M Y H:i') }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $warna }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    // Grafik Modal dan Laba Kotor
    const ctxModalLaba = document.getElementById('grafikModalLaba');

    new Chart(ctxModalLaba, {
        type: 'doughnut',
        data: {
            labels: ['Modal Barang Terjual', 'Laba Kotor'],
            datasets: [{
                data: [
                    {{ $totalModal }},
                    {{ max(0, $labaKotor) }}
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Grafik Omzet dan Modal Mengikuti Periode
    const ctxPenjualan = document.getElementById('grafikPenjualanHarian');

    new Chart(ctxPenjualan, {
        type: 'line',
        data: {
            labels: @json($labelGrafik),
            datasets: [
                {
                    label: 'Omzet',
                    data: @json($dataOmzetHarian),
                    tension: 0.3
                },
                {
                    label: 'Modal',
                    data: @json($dataModalHarian),
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

</script>

@endsection