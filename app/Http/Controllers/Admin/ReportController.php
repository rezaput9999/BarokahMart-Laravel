<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use App\Support\ReportRange;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function pdf(Request $request)
    {
        $range = ReportRange::fromRequest($request);

        // Pesanan yang tidak dibatalkan (definisi sama dengan dashboard)
        $pesanan = Order::with(['user', 'items'])
            ->where('status', '!=', 'dibatalkan')
            ->when(!$range->semuaWaktu(), fn ($q) => $q->whereBetween('created_at', [$range->mulai, $range->akhir]))
            ->orderBy('created_at')
            ->get();

        $barisPesanan = $pesanan->map(function ($order) {
            $omzet = $order->items->sum(fn ($i) => $i->harga * $i->qty);
            $modal = $order->items->sum(fn ($i) => ($i->harga_beli ?? 0) * $i->qty);

            return [
                'kode' => $order->kode,
                'tanggal' => $order->created_at->format('d/m/Y H:i'),
                'pelanggan' => $order->user->name ?? '-',
                'status' => ucfirst($order->status),
                'omzet' => $omzet,
                'modal' => $modal,
                'laba' => $omzet - $modal,
            ];
        });

        // Rincian produk terjual
        $produkTerjual = $pesanan->flatMap(fn ($o) => $o->items)
            ->groupBy('nama')
            ->map(fn ($items, $nama) => [
                'nama' => $nama,
                'qty' => $items->sum('qty'),
                'omzet' => $items->sum(fn ($i) => $i->harga * $i->qty),
            ])
            ->sortByDesc('omzet')
            ->values();

        // Biaya operasional
        $biaya = Expense::query()
            ->when(!$range->semuaWaktu(), fn ($q) => $q->whereBetween('tanggal', [
                $range->mulai->toDateString(),
                $range->akhir->toDateString(),
            ]))
            ->orderBy('tanggal')
            ->get();

        // Pesanan dibatalkan pada periode ini (tidak masuk perhitungan keuangan)
        $dibatalkanQuery = Order::where('status', 'dibatalkan')
            ->when(!$range->semuaWaktu(), fn ($q) => $q->whereBetween('created_at', [$range->mulai, $range->akhir]));

        $omzet = $barisPesanan->sum('omzet');
        $modal = $barisPesanan->sum('modal');
        $totalBiaya = $biaya->sum('jumlah');

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'periodeLabel' => $range->label(),
            'dicetak' => Carbon::now()->format('d/m/Y H:i'),
            'omzet' => $omzet,
            'modal' => $modal,
            'labaKotor' => $omzet - $modal,
            'totalBiaya' => $totalBiaya,
            'labaBersih' => $omzet - $modal - $totalBiaya,
            'jumlahPesanan' => $barisPesanan->count(),
            'jumlahDibatalkan' => (clone $dibatalkanQuery)->count(),
            'nilaiDibatalkan' => (clone $dibatalkanQuery)->sum('total'),
            'barisPesanan' => $barisPesanan,
            'produkTerjual' => $produkTerjual,
            'biaya' => $biaya,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-barokah-mart-' . $range->slug() . '.pdf');
    }
}