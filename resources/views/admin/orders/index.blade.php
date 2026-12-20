
@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
@if (session('success'))
    <div class="bg-green-100 text-green-900 rounded-lg px-4 py-3 mb-4">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-100 text-red-900 rounded-lg px-4 py-3 mb-4">
        {{ $errors->first() }}
    </div>
@endif

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-extrabold">Kelola pesanan</h1>

    <div class="flex gap-2 text-sm font-semibold">
        <a href="{{ route('admin.orders.index') }}"
           class="rounded-lg px-3 py-1.5 border {{ !$filterRefund ? 'bg-green-700 text-white border-green-700' : 'bg-white' }}">
            Semua
        </a>

        <a href="{{ route('admin.orders.index', ['refund' => 1]) }}"
           class="rounded-lg px-3 py-1.5 border {{ $filterRefund ? 'bg-green-700 text-white border-green-700' : 'bg-white' }}">
            Pengembalian dana

            @if ($jumlahRefund > 0)
                <span class="ml-1 bg-red-600 text-white rounded-full px-2 text-xs">
                    {{ $jumlahRefund }}
                </span>
            @endif
        </a>
    </div>
</div>

<div class="bg-white border rounded-xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-600">
            <tr>
                <th class="p-3">Kode</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Struk</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($orders as $o)
            <tr class="border-t align-top">
                <td class="p-3 font-semibold">
                    {{ $o->kode }}
                    @if ($o->metode_kirim_label)
                        <div class="text-xs font-semibold {{ $o->metode_kirim === 'antar' ? 'text-purple-700' : 'text-gray-600' }}">
                            {{ $o->metode_kirim_label }}
                        </div>
                    @endif
                    @if ($o->metode_kirim === 'antar')
                        <div class="text-xs font-normal text-gray-600">{{ $o->alamat }}</div>
                    @endif
                </td>

                <td class="py-3">
                    {{ $o->user->name }}
                </td>

                <td class="py-3">
                    Rp {{ number_format($o->total, 0, ',', '.') }}
                </td>

                <td class="py-3">
                    <div>
                        {{ $o->metode_bayar }}{{ $o->channel !== $o->metode_bayar ? ' (' . $o->channel . ')' : '' }}
                    </div>

                    <div class="text-xs font-semibold {{ $o->status_bayar === 'lunas' ? 'text-green-700' : ($o->status_bayar === 'belum_bayar' ? 'text-orange-600' : 'text-gray-600') }}">
                        {{ $o->status_bayar_label }}
                    </div>

                    {{-- Bukti pembayaran QRIS / Transfer Bank --}}
                    @if ($o->bukti_pembayaran)
                        <a href="{{ route('admin.orders.payment-proof', $o) }}"
                           target="_blank"
                           class="block text-xs text-blue-700 underline font-semibold mt-2">
                            Lihat Bukti Pembayaran
                        </a>
                    @elseif (in_array($o->metode_bayar, ['QRIS', 'Transfer Bank'], true) && $o->status_bayar === 'belum_bayar')
                        <span class="block text-xs text-gray-500 mt-2">
                            Belum ada bukti pembayaran
                        </span>
                    @endif

                    {{-- Tombol konfirmasi pembayaran --}}
                    @if (
                        $o->status_bayar === 'belum_bayar'
                        && $o->status !== 'dibatalkan'
                        && (
                            $o->metode_bayar === 'Tunai'
                            || $o->bukti_pembayaran
                        )
                    )
                        <form method="POST"
                              action="{{ route('admin.orders.paid', $o) }}"
                              class="mt-2"
                              onsubmit="return confirm('Tandai {{ $o->kode }} sudah dibayar (lunas)?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="text-xs bg-green-700 hover:bg-green-800 text-white rounded px-2 py-1 font-semibold">
                                Tandai lunas
                            </button>
                        </form>
                    @endif
                </td>

                <td class="py-3">
                    {{ $o->created_at->format('d M Y H:i') }}
                </td>

                <td class="py-3">
                    <form method="POST"
                          action="{{ route('admin.orders.update', $o) }}"
                          class="flex gap-2">
                        @csrf
                        @method('PATCH')

                        <select name="status"
                                class="rounded-lg border-gray-300 text-sm"
                                aria-label="Status {{ $o->kode }}">
                            @foreach (\App\Models\Order::STATUS as $s)
                                <option value="{{ $s }}" @selected($o->status === $s)>
                                    {{ \App\Models\Order::STATUS_LABEL[$s] }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="bg-green-700 text-white rounded-lg px-3 font-semibold">
                            Simpan
                        </button>
                    </form>
                </td>

                <td class="py-3 pr-3">
                    <a href="{{ route('orders.receipt', $o) }}"
                       target="_blank"
                       class="text-green-700 font-semibold underline">
                        Cetak
                    </a>
                </td>
            </tr>

            {{-- Informasi pengembalian dana --}}
            @if ($o->refund_status)
                <tr class="bg-amber-50">
                    <td colspan="7" class="p-3">
                        <div class="font-semibold">
                            Pengembalian dana &mdash; {{ $o->refund_label }}
                        </div>

                        <div class="text-sm mt-1">
                            {{ ['dikembalikan' => 'Sudah dikirim', 'ditolak' => 'Nominal diajukan'][$o->refund_status] ?? 'Kirim' }}

                            <strong>
                                Rp {{ number_format($o->total, 0, ',', '.') }}
                            </strong>

                            ke <strong>{{ $o->refund_bank }}</strong>
                            &middot;

                            <span class="font-mono font-bold">
                                {{ $o->refund_no_rekening }}
                            </span>

                            a.n. <strong>{{ $o->refund_atas_nama }}</strong>
                        </div>

                        <div class="text-sm text-gray-700">
                            Alasan: {{ $o->refund_alasan }}
                        </div>
                        {{-- Bukti kerusakan barang --}}
@if ($o->bukti_kerusakan)
    <div class="mt-3">
        <p class="text-sm font-semibold mb-1">
            Bukti Kerusakan Barang:
        </p>

        <a
            href="{{ route('admin.orders.damage-proof', $o) }}"
            target="_blank"
            class="inline-block text-blue-700 underline text-sm font-semibold"
        >
            Lihat Foto Bukti Kerusakan
        </a>

        @if ($o->bukti_kerusakan_at)
            <p class="text-xs text-gray-500 mt-1">
                Diunggah:
                {{ $o->bukti_kerusakan_at->format('d M Y H:i') }}
            </p>
        @endif
    </div>
@else
    <p class="text-xs text-gray-500 mt-2">
        Belum ada bukti kerusakan.
    </p>
@endif

                        @if ($o->refund_catatan_admin)
                            <div class="text-sm text-gray-700">
                                Catatan admin: {{ $o->refund_catatan_admin }}
                            </div>
                        @endif

                        @if (in_array($o->refund_status, ['diminta', 'disetujui']))
                            <form method="POST"
                                  action="{{ route('admin.orders.refund', $o) }}"
                                  class="flex flex-wrap items-center gap-2 mt-2">
                                @csrf
                                @method('PATCH')

                                <input name="refund_catatan_admin"
                                       placeholder="Catatan (wajib jika menolak)"
                                       class="rounded-lg border-gray-300 text-sm flex-1 min-w-[200px]">

                                @if ($o->refund_status === 'diminta')
                                    <button name="aksi"
                                            value="setujui"
                                            class="bg-green-700 text-white rounded-lg px-3 py-1.5 font-semibold text-sm">
                                        Setujui
                                    </button>

                                    <button name="aksi"
                                            value="tolak"
                                            class="border border-red-600 text-red-700 rounded-lg px-3 py-1.5 font-semibold text-sm">
                                        Tolak
                                    </button>
                                @else
                                    <button name="aksi"
                                            value="selesai"
                                            onclick="return confirm('Pastikan uang sudah ditransfer ke rekening pembeli. Lanjutkan?')"
                                            class="bg-green-700 text-white rounded-lg px-3 py-1.5 font-semibold text-sm">
                                        Sudah ditransfer (selesaikan)
                                    </button>
                                @endif
                            </form>
                        @endif
                    </td>
                </tr>
            @endif

        @empty
            <tr>
                <td colspan="7" class="p-6 text-center text-gray-500">
                    Tidak ada pesanan.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
