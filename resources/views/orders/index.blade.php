@extends('layouts.shop')
@section('title', 'Riwayat Pesanan')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-extrabold mb-6">Riwayat pesanan</h1>
    @forelse ($orders as $o)
        <div class="bg-white border rounded-xl p-4 mb-3">
            <div class="flex flex-wrap justify-between gap-2">
                <a href="{{ route('orders.show', $o) }}" class="block">
                    <div class="font-semibold">{{ $o->kode }}</div>
                    <div class="text-sm text-gray-600">{{ $o->created_at->format('d M Y H:i') }} &middot; {{ $o->items_count }} produk</div>
                    <div class="text-xs text-gray-600 mt-1">{{ $o->metode_bayar }}{{ $o->channel !== $o->metode_bayar ? ' (' . $o->channel . ')' : '' }} &middot; {{ $o->status_bayar_label }}</div>
                </a>
                <div class="text-right">
                    <div class="font-semibold">Rp {{ number_format($o->total, 0, ',', '.') }}</div>
                    <div class="text-sm">{{ $o->status_label }}</div>
                    @if ($o->refund_status)
                        <div class="text-xs text-amber-700">Refund: {{ $o->refund_label }}</div>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mt-3 pt-3 border-t text-sm font-semibold">
                <a href="{{ route('orders.show', $o) }}" class="border rounded-lg px-3 py-1.5 hover:bg-stone-50">Detail</a>
                <a href="{{ route('orders.receipt', $o) }}" target="_blank" class="bg-green-700 text-white rounded-lg px-3 py-1.5">Cetak struk</a>
            </div>
        </div>
    @empty
        <p>Pesanan tidak ada.</p>
    @endforelse
    {{ $orders->links() }}
</div>
@endsection
