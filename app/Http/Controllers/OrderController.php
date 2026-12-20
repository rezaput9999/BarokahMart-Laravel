<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->withCount('items')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items');

        return view('orders.show', [
            'order' => $order,
            'banks' => config('payment.banks', []),
            'qris' => config('payment.qris'),
        ]);
    }

    // Cetak struk (PDF ukuran kertas thermal 80 mm). Pemilik pesanan atau admin.
    public function receipt(Order $order)
    {
        $user = auth()->user();
        abort_unless($order->user_id === $user->id || $user->role === 'admin', 403);

        $order->load(['items', 'user']);

        // Tinggi kertas menyesuaikan jumlah barang (satuan point, 1 mm = 2.835 pt)
        $tinggi = 430 + ($order->items->count() * 38);

        return Pdf::loadView('orders.receipt', [
                'order' => $order,
                'toko' => config('payment.toko'),
            ])
            ->setPaper([0, 0, 226.77, $tinggi])
            ->stream('struk-' . $order->kode . '.pdf');
    }

    // Pelanggan membatalkan pesanannya sendiri (hanya selama status masih "dibayar" / pesanan masuk)
    public function cancel(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        DB::transaction(function () use ($order) {

            // Kunci pesanan supaya tidak diproses bersamaan dengan admin
            $pesanan = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status !== 'dibayar') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini sudah diproses atau dibatalkan, jadi tidak bisa dibatalkan lagi.',
                ]);
            }

            // Kembalikan stok barang
            foreach ($pesanan->items()->get() as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'status' => "Produk {$item->nama} tidak ditemukan. Hubungi admin untuk membatalkan pesanan ini.",
                    ]);
                }

                $product->increment('stok', $item->qty);
            }

            $pesanan->update([
                'status' => 'dibatalkan',
                'dibatalkan_at' => now(),
            ]);
        });

        $order->refresh();

        $pesan = "Pesanan {$order->kode} berhasil dibatalkan.";
        if ($order->sudahLunas()) {
            $pesan .= ' Karena sudah dibayar, Anda bisa mengajukan pengembalian dana di halaman ini.';
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', $pesan);
    }

    // Pembeli mengajukan pengembalian dana + mengisi nomor rekening tujuan
   
// Pembeli mengajukan pengembalian dana + mengunggah bukti kerusakan
public function refund(Request $request, Order $order)
{
    abort_unless($order->user_id === auth()->id(), 403);

    // Validasi data pengajuan refund
    $data = $request->validate([
        'refund_bank' => 'required|string|max:50',

        'refund_no_rekening' => [
            'required',
            'string',
            'min:5',
            'max:30',
            'regex:/^[0-9 \-]+$/',
        ],

        'refund_atas_nama' => 'required|string|max:100',
        'refund_alasan' => 'required|string|max:500',

        'bukti_kerusakan' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ], [
        'refund_bank.required' => 'Nama bank / e-wallet tujuan wajib diisi.',
        'refund_no_rekening.required' => 'Nomor rekening wajib diisi.',
        'refund_no_rekening.regex' => 'Nomor rekening hanya boleh berisi angka.',
        'refund_no_rekening.min' => 'Nomor rekening minimal 5 digit.',
        'refund_atas_nama.required' => 'Nama pemilik rekening wajib diisi.',
        'refund_alasan.required' => 'Alasan pengembalian wajib diisi.',

        'bukti_kerusakan.required' => 'Foto bukti kerusakan wajib diunggah.',
        'bukti_kerusakan.image' => 'File bukti harus berupa gambar.',
        'bukti_kerusakan.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
        'bukti_kerusakan.max' => 'Ukuran foto maksimal 5 MB.',
    ]);

    // Ambil file agar tidak ikut disimpan sebagai kolom biasa
    $file = $data['bukti_kerusakan'];
    unset($data['bukti_kerusakan']);

    DB::transaction(function () use ($order, $data, $file) {

        // Kunci pesanan agar tidak diproses bersamaan
        $pesanan = Order::whereKey($order->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Periksa apakah pesanan bisa diajukan refund
        if (!$pesanan->bisaAjukanRefund()) {
            throw ValidationException::withMessages([
                'refund' => 'Pengembalian dana hanya bisa diajukan untuk pesanan yang sudah dibayar dan belum pernah diajukan.',
            ]);
        }

        // Simpan foto kerusakan secara privat
        $path = $file->store('bukti-kerusakan', 'local');

        // Simpan data refund dan lokasi foto
        $pesanan->update($data + [
            'bukti_kerusakan' => $path,
            'bukti_kerusakan_at' => now(),
            'refund_status' => 'diminta',
            'refund_diminta_at' => now(),
            'refund_diproses_at' => null,
            'refund_catatan_admin' => null,
        ]);
    });

    return redirect()
        ->route('orders.show', $order)
        ->with(
            'success',
            'Pengajuan pengembalian dana dan bukti kerusakan berhasil dikirim. Admin akan memeriksa pengajuan Anda.'
        );
}

    public function uploadPaymentProof(Request $request, Order $order)
    {
    // Memastikan pesanan milik pelanggan yang login
    abort_unless($order->user_id === auth()->id(), 403);

    // Hanya QRIS dan Transfer Bank yang belum lunas
    if (!$order->menungguPembayaran()) {
        return back()->withErrors([
            'bukti_pembayaran' => 'Pesanan tidak dapat menerima bukti pembayaran.'
        ]);
    }

    // Validasi file
    $data = $request->validate([
        'bukti_pembayaran' => [
            'required',
            'file',
            'mimes:jpg,jpeg,png,pdf',
            'max:5120'
        ],
    ], [
        'bukti_pembayaran.required' => 'Silakan pilih bukti pembayaran.',
        'bukti_pembayaran.mimes' => 'Format harus JPG, PNG, atau PDF.',
        'bukti_pembayaran.max' => 'Ukuran file maksimal 5 MB.',
    ]);

    // Simpan bukti secara privat
    $path = $data['bukti_pembayaran']->store(
        'bukti-pembayaran',
        'local'
    );

    // Hapus bukti lama jika pelanggan mengganti file
    if ($order->bukti_pembayaran) {
        Storage::disk('local')->delete(
            $order->bukti_pembayaran
        );
    }

    // Simpan lokasi file ke database
    $order->update([
        'bukti_pembayaran' => $path,
        'bukti_pembayaran_at' => now(),
    ]);

    return redirect()
        ->route('orders.show', $order)
        ->with(
            'success',
            'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.'
        );
   }
}
