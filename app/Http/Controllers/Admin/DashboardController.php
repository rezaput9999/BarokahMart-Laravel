<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Expense;
use App\Support\ReportRange;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. RENTANG TANGGAL (pilihan cepat atau tanggal sendiri)
        $range = ReportRange::fromRequest($request);
        $periode = $range->periode;

        $tanggalMulai = $range->mulai;
        $tanggalAkhir = $range->akhir;

        // 2. MENGAMBIL PESANAN YANG TIDAK DIBATALKAN
        $pesananValid = Order::where('status', '!=', 'dibatalkan');

        if (!$range->semuaWaktu()) {
            $pesananValid->whereBetween('created_at', [
                $tanggalMulai,
                $tanggalAkhir
            ]);
        }

        $idPesananValid = $pesananValid->pluck('id');

        // 3. MENGHITUNG OMZET
        $omzet = OrderItem::whereIn('order_id', $idPesananValid)
            ->selectRaw('SUM(harga * qty) as total')
            ->value('total') ?? 0;

        // 4. MENGHITUNG MODAL BARANG TERJUAL
        $totalModal = OrderItem::whereIn('order_id', $idPesananValid)
            ->selectRaw('SUM(harga_beli * qty) as total')
            ->value('total') ?? 0;

        // 5. MENGHITUNG LABA KOTOR
        $labaKotor = $omzet - $totalModal;

        // 6. MENGHITUNG BIAYA OPERASIONAL
        $biayaQuery = Expense::query();

        if (!$range->semuaWaktu()) {
            $biayaQuery->whereBetween('tanggal', [
                $tanggalMulai->toDateString(),
                $tanggalAkhir->toDateString()
            ]);
        }

        $totalBiayaOperasional = $biayaQuery->sum('jumlah');

        // 7. MENGHITUNG LABA BERSIH
        $labaBersih = $labaKotor - $totalBiayaOperasional;

        // 8. MENYIAPKAN DATA GRAFIK
        $labelGrafik = [];
        $dataOmzetHarian = [];
        $dataModalHarian = [];

        // Grafik harian untuk hari ini, bulan ini, dan rentang tanggal sampai 62 hari.
        // Selebihnya grafik bulanan.
        $grafikHarian = in_array($periode, ['today', 'month'])
            || ($periode == 'custom' && $range->jumlahHari() <= 62);

        if ($grafikHarian) {

            $awalGrafik = $tanggalMulai->copy()->startOfDay();
            $akhirGrafik = $tanggalAkhir->copy();

            $dataGrafik = OrderItem::join(
                    'orders',
                    'order_items.order_id',
                    '=',
                    'orders.id'
                )
                ->where('orders.status', '!=', 'dibatalkan')
                ->whereBetween('orders.created_at', [
                    $awalGrafik,
                    $akhirGrafik
                ])
                ->selectRaw('DATE(orders.created_at) as tanggal')
                ->selectRaw('SUM(order_items.harga * order_items.qty) as omzet')
                ->selectRaw('SUM(order_items.harga_beli * order_items.qty) as modal')
                ->groupBy('tanggal')
                ->get()
                ->keyBy('tanggal');

            // Mengisi tanggal yang tidak memiliki transaksi dengan nilai 0
            for (
                $tanggal = $awalGrafik->copy();
                $tanggal->lte($akhirGrafik);
                $tanggal->addDay()
            ) {
                $key = $tanggal->format('Y-m-d');

                if ($periode == 'today') {
                    $labelGrafik[] = 'Hari ini';
                } elseif ($periode == 'month') {
                    $labelGrafik[] = $tanggal->format('d');
                } else {
                    $labelGrafik[] = $tanggal->format('d/m');
                }

                $dataOmzetHarian[] = (float) ($dataGrafik[$key]->omzet ?? 0);
                $dataModalHarian[] = (float) ($dataGrafik[$key]->modal ?? 0);
            }

        } else {

            // Grafik berdasarkan bulan
            $queryGrafik = OrderItem::join(
                    'orders',
                    'order_items.order_id',
                    '=',
                    'orders.id'
                )
                ->where('orders.status', '!=', 'dibatalkan');

            if ($periode == 'year' || $periode == 'custom') {

                $awalGrafik = $tanggalMulai->copy()->startOfMonth();
                $akhirGrafik = $tanggalAkhir->copy();

                $queryGrafik->whereBetween('orders.created_at', [
                    $tanggalMulai,
                    $tanggalAkhir
                ]);

            } else {

                // Semua waktu dimulai dari transaksi pertama
                $transaksiPertama = Order::where('status', '!=', 'dibatalkan')
                    ->min('created_at');

                $awalGrafik = $transaksiPertama
                    ? Carbon::parse($transaksiPertama)->startOfMonth()
                    : Carbon::now()->startOfMonth();

                $akhirGrafik = Carbon::now()->endOfMonth();
            }

            $dataGrafik = $queryGrafik
                ->selectRaw("DATE_FORMAT(orders.created_at, '%Y-%m') as tanggal")
                ->selectRaw('SUM(order_items.harga * order_items.qty) as omzet')
                ->selectRaw('SUM(order_items.harga_beli * order_items.qty) as modal')
                ->groupBy('tanggal')
                ->get()
                ->keyBy('tanggal');

            // Mengisi bulan yang tidak memiliki transaksi dengan nilai 0
            $tanggal = $awalGrafik->copy()->startOfMonth();

            while ($tanggal->lte($akhirGrafik)) {
                $key = $tanggal->format('Y-m');

                $labelGrafik[] = $tanggal->translatedFormat('M Y');

                $dataOmzetHarian[] = (float) ($dataGrafik[$key]->omzet ?? 0);
                $dataModalHarian[] = (float) ($dataGrafik[$key]->modal ?? 0);

                $tanggal->addMonth();
            }
        }

        // 9. JUDUL GRAFIK SESUAI PERIODE
        $judulGrafik = [
            'today' => 'Penjualan Hari Ini',
            'month' => 'Penjualan Harian Bulan Ini',
            'year' => 'Penjualan Bulanan Tahun Ini',
            'all' => 'Penjualan Bulanan Semua Waktu',
            'custom' => $grafikHarian
                ? 'Penjualan Harian pada Rentang Tanggal'
                : 'Penjualan Bulanan pada Rentang Tanggal',
        ][$periode];

        // 10. MENGIRIM DATA KE DASHBOARD
        return view('admin.dashboard', [

            'periode' => $periode,
            'labelPeriode' => $range->label(),
            'dariInput' => $range->dariInput(),
            'sampaiInput' => $range->sampaiInput(),

            // Data keuangan
            'pendapatanKotor' => $omzet,
            'totalModal' => $totalModal,
            'labaKotor' => $labaKotor,
            'totalBiayaOperasional' => $totalBiayaOperasional,
            'labaBersih' => $labaBersih,

            // Statistik keseluruhan
            'jumlahPesanan' => Order::where('status', '!=', 'dibatalkan')->count(),
            'jumlahDibatalkan' => Order::where('status', 'dibatalkan')->count(),
            'nilaiDibatalkan' => Order::where('status', 'dibatalkan')->sum('total'),
            'jumlahProduk' => Product::count(),
            'jumlahPelanggan' => User::where('role', 'pelanggan')->count(),

            // Data grafik
            'judulGrafik' => $judulGrafik,
            'labelGrafik' => $labelGrafik,
            'dataOmzetHarian' => $dataOmzetHarian,
            'dataModalHarian' => $dataModalHarian,

            // Stok menipis
            'stokMenipis' => Product::where('stok', '<=', 5)
                ->orderBy('stok')
                ->take(8)
                ->get(),

            // Pesanan terbaru
            // Diurutkan berdasarkan perubahan terakhir (termasuk pembatalan)
            'pesananTerbaru' => Order::with('user')
                ->latest('updated_at')
                ->take(5)
                ->get(),
        ]);
    }
}