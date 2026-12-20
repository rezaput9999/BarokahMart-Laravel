<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan untuk admin
    public function index(Request $request)
    {
        $query = Order::with('user')->with('items')->latest();

        // Filter: hanya pengajuan pengembalian dana yang masih perlu diproses
        $filterRefund = $request->query('refund') === '1';
        if ($filterRefund) {
            $query->whereIn('refund_status', ['diminta', 'disetujui']);
        }

        $orders = $query->paginate(15)->withQueryString();

        // Menghitung ulang total berdasarkan detail barang (+ ongkir)
        foreach ($orders as $order) {
            $order->total = $order->items->sum(function ($item) {
                return $item->harga * $item->qty;
            }) + $order->ongkir;
        }

        $jumlahRefund = Order::whereIn('refund_status', ['diminta', 'disetujui'])->count();

        return view('admin.orders.index', compact('orders', 'filterRefund', 'jumlahRefund'));
    }

    // Memperbarui status pesanan
    public function update(Request $r, Order $order)
    {
        $data = $r->validate([
            'status' => ['required', Rule::in(Order::STATUS)],
        ]);

        DB::transaction(function () use ($order, $data) {

            // Mengunci pesanan agar tidak diproses bersamaan
            $pesanan = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusLama = $pesanan->status;
            $statusBaru = $data['status'];

            // Pesanan yang sudah dibatalkan tidak boleh diaktifkan kembali
            if (
                $statusLama === 'dibatalkan' &&
                $statusBaru !== 'dibatalkan'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.',
                ]);
            }

            // Jika pesanan baru dibatalkan, kembalikan stok barang
            if (
                $statusLama !== 'dibatalkan' &&
                $statusBaru === 'dibatalkan'
            ) {
                $items = $pesanan->items()->get();

                foreach ($items as $item) {

                    // Mengunci produk sebelum mengubah stok
                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'status' => "Produk {$item->nama} tidak ditemukan. Stok tidak dapat dikembalikan.",
                        ]);
                    }

                    // Mengembalikan stok sesuai jumlah pembelian
                    $product->increment('stok', $item->qty);
                }
            }

            // Memperbarui status pesanan
            $dataUpdate = ['status' => $statusBaru];

            // Catat waktu pembatalan
            if ($statusLama !== 'dibatalkan' && $statusBaru === 'dibatalkan') {
                $dataUpdate['dibatalkan_at'] = now();
            }

            $pesanan->update($dataUpdate);
        });

        return back()->with(
            'success',
            "Status {$order->kode} diperbarui."
        );
    }
    // Admin menandai pembayaran sudah diterima (tunai diterima / QRIS & transfer sudah masuk)
    public function markPaid(Order $order)
    {
        DB::transaction(function () use ($order) {
            $pesanan = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($pesanan->status === 'dibatalkan') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang dibatalkan tidak bisa ditandai lunas.',
                ]);
            }

            if ($pesanan->status_bayar !== 'belum_bayar') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini sudah ditandai lunas sebelumnya.',
                ]);
            }

            if (in_array($pesanan->metode_bayar, ['QRIS', 'Transfer Bank'], true) && !$pesanan->bukti_pembayaran) 
                {
                    throw ValidationException::withMessages([
                        'status' => 'Pelanggan belum mengunggah bukti pembayaran.',
                ]);
}

            $pesanan->update([
                'status_bayar' => 'lunas',
                'dibayar_at' => now(),
            ]);
        });

        return back()->with('success', "Pembayaran {$order->kode} ditandai lunas.");
    }

    // Admin memproses pengajuan pengembalian dana: setujui / tolak / selesai (sudah transfer)
    public function refund(Request $r, Order $order)
    {
        $data = $r->validate([
            'aksi' => ['required', Rule::in(['setujui', 'tolak', 'selesai'])],
            'refund_catatan_admin' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($order, $data) {
            $pesanan = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $aksi = $data['aksi'];
            $catatan = $data['refund_catatan_admin'] ?? null;

            if ($aksi === 'tolak') {
                if ($pesanan->refund_status !== 'diminta') {
                    throw ValidationException::withMessages([
                        'refund' => 'Hanya pengajuan yang masih menunggu yang bisa ditolak.',
                    ]);
                }
                if (!$catatan) {
                    throw ValidationException::withMessages([
                        'refund' => 'Isi alasan penolakan agar pembeli tahu sebabnya.',
                    ]);
                }

                $pesanan->update([
                    'refund_status' => 'ditolak',
                    'refund_catatan_admin' => $catatan,
                    'refund_diproses_at' => now(),
                ]);
                return;
            }

            if ($aksi === 'setujui') {
                if ($pesanan->refund_status !== 'diminta') {
                    throw ValidationException::withMessages([
                        'refund' => 'Hanya pengajuan yang masih menunggu yang bisa disetujui.',
                    ]);
                }

                // Pesanan yang belum dikirim otomatis dibatalkan dan stok dikembalikan
                if (in_array($pesanan->status, ['dibayar', 'diproses'], true)) {
                    foreach ($pesanan->items()->get() as $item) {
                        $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                        if (!$product) {
                            throw ValidationException::withMessages([
                                'refund' => "Produk {$item->nama} tidak ditemukan. Stok tidak dapat dikembalikan.",
                            ]);
                        }

                        $product->increment('stok', $item->qty);
                    }

                    $pesanan->status = 'dibatalkan';
                    $pesanan->dibatalkan_at = now();
                }

                $pesanan->refund_status = 'disetujui';
                $pesanan->refund_catatan_admin = $catatan;
                $pesanan->refund_diproses_at = now();
                $pesanan->save();
                return;
            }

            // aksi === 'selesai' : uang sudah ditransfer admin ke rekening pembeli
            if ($pesanan->refund_status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'refund' => 'Setujui pengajuan terlebih dahulu sebelum menandai dana dikembalikan.',
                ]);
            }

            // Pesanan yang sudah dikirim / selesai dibatalkan di sini supaya tidak dihitung
            // sebagai omzet. Stok TIDAK otomatis bertambah (barang fisik dicek admin dulu).
            if ($pesanan->status !== 'dibatalkan') {
                $pesanan->status = 'dibatalkan';
                $pesanan->dibatalkan_at = now();
            }

            $pesanan->refund_status = 'dikembalikan';
            $pesanan->status_bayar = 'dikembalikan';
            if ($catatan) {
                $pesanan->refund_catatan_admin = $catatan;
            }
            $pesanan->refund_diproses_at = now();
            $pesanan->save();
        });

        $pesan = [
            'setujui' => "Pengembalian dana {$order->kode} disetujui. Transfer ke rekening pembeli lalu tandai selesai.",
            'tolak' => "Pengembalian dana {$order->kode} ditolak.",
            'selesai' => "Pengembalian dana {$order->kode} ditandai sudah ditransfer.",
        ][$data['aksi']];

        return back()->with('success', $pesan);
    }

    public function paymentProof(Order $order)
    {
    // Pastikan bukti pembayaran tersedia
    abort_unless($order->bukti_pembayaran, 404);

    $disk = Storage::disk('local');

    abort_unless(
        $disk->exists($order->bukti_pembayaran),
        404
    );

    // Menampilkan file bukti pembayaran
    return response()->file(
        $disk->path($order->bukti_pembayaran)
    );
    }
    
    // Admin melihat foto bukti kerusakan barang
   public function damageProof(Order $order)
   {
    abort_unless($order->bukti_kerusakan, 404);

    $disk = Storage::disk('local');

    abort_unless(
        $disk->exists($order->bukti_kerusakan),
        404
    );

    return response()->file(
        $disk->path($order->bukti_kerusakan)
    );
    }
}
