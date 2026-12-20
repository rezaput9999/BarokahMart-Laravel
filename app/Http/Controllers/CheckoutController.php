<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function show()
    {
        $items = auth()->user()
            ->cartItems()
            ->with('product')
            ->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = $items->sum(function ($item) {
            return $item->qty * $item->product->harga_akhir;
        });

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'ongkirAntar' => (int) config('payment.ongkir_antar', 0),
            'banks' => config('payment.banks', []),
            'qris' => config('payment.qris'),
        ]);
    }

    // Memproses checkout
    public function store(Request $request)
    {
        $namaBank = collect(config('payment.banks', []))->pluck('bank')->all();

        $data = $request->validate([
            'metode_kirim' => ['required', Rule::in(Order::METODE_KIRIM)],
            'metode' => ['required', Rule::in(Order::METODE)],
            'bank' => ['nullable', 'required_if:metode,Transfer Bank', Rule::in($namaBank)],
            'alamat' => ['nullable', 'required_if:metode_kirim,antar', 'string', 'max:500'],
        ], [
            'metode_kirim.required' => 'Pilih cara pengambilan pesanan.',
            'metode_kirim.in' => 'Cara pengambilan tidak valid.',
            'metode.required' => 'Pilih metode pembayaran.',
            'metode.in' => 'Metode pembayaran tidak valid.',
            'bank.required_if' => 'Pilih bank tujuan transfer.',
            'bank.in' => 'Bank tujuan transfer tidak valid.',
            'alamat.required_if' => 'Alamat pengiriman wajib diisi.',
        ]);

        $metode = $data['metode'];
        $channel = $metode === 'Transfer Bank' ? $data['bank'] : $metode;

        // Ambil di toko = gratis, diantar karyawan = ongkir tetap dari config
        $metodeKirim = $data['metode_kirim'];
        $ongkir = $metodeKirim === 'antar' ? (int) config('payment.ongkir_antar', 0) : 0;
        $alamat = $metodeKirim === 'antar' ? $data['alamat'] : 'Ambil di toko';

        $user = auth()->user();

        $order = DB::transaction(function () use ($data, $metode, $channel, $user, $metodeKirim, $ongkir, $alamat) {

            $items = $user->cartItems()
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang masih kosong.',
                ]);
            }

            $lockedProducts = [];
            $total = 0;

            // Memeriksa stok dan menghitung total
            foreach ($items as $item) {

                $product = Product::lockForUpdate()
                    ->find($item->product_id);

                if (!$product || $product->stok < $item->qty) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$item->product->nama} tidak mencukupi.",
                    ]);
                }

                if ($item->qty < 1 || $product->harga < 0) {
                    throw ValidationException::withMessages([
                        'cart' => 'Data barang atau jumlah pembelian tidak valid.',
                    ]);
                }

                $lockedProducts[$item->id] = $product;

                $total += $product->harga_akhir * $item->qty;
            }

            // Membuat pesanan dengan total Rupiah penuh
            $order = Order::create([
                'user_id' => $user->id,
                'kode' => 'BM' . now()->format('ymd') . strtoupper(Str::random(5)),
                'total' => $total + $ongkir,
                'ongkir' => $ongkir,
                'metode_kirim' => $metodeKirim,
                'metode_bayar' => $metode,
                'channel' => $channel,
                'status' => 'dibayar',
                'status_bayar' => 'belum_bayar',
                'alamat' => $alamat,
            ]);

            // Menyimpan detail pesanan dan mengurangi stok
            foreach ($items as $item) {

                $product = $lockedProducts[$item->id];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'nama' => $product->nama,
                    'harga' => $product->harga_akhir,
                    'harga_beli' => $product->harga_beli,
                    'qty' => $item->qty,
                ]);

                $product->decrement('stok', $item->qty);
            }

            // Mengosongkan keranjang
            $user->cartItems()->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', $metode === 'Tunai'
                ? 'Pesanan berhasil dibuat. Bayar tunai saat barang ' . ($metodeKirim === 'antar' ? 'diterima.' : 'diambil di toko.')
                : 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran sesuai petunjuk di bawah.');
    }
}
