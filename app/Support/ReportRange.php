<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Menentukan rentang tanggal laporan dari request.
 * Dipakai bersama oleh Dashboard dan Export PDF supaya angkanya selalu sama.
 *
 * Prioritas:
 *  1. ?dari=YYYY-MM-DD&sampai=YYYY-MM-DD  -> rentang tanggal sendiri ("custom")
 *  2. ?periode=today|month|year|all       -> pilihan cepat
 */
class ReportRange
{
    private const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function __construct(
        public string $periode,
        public ?Carbon $mulai,
        public ?Carbon $akhir,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $dari = self::parseTanggal($request->query('dari'));
        $sampai = self::parseTanggal($request->query('sampai'));

        if ($dari || $sampai) {
            // Jika hanya satu tanggal diisi, anggap laporan untuk hari itu saja
            $dari = $dari ?? $sampai;
            $sampai = $sampai ?? $dari;

            // Jika terbalik, tukar otomatis
            if ($dari->gt($sampai)) {
                [$dari, $sampai] = [$sampai, $dari];
            }

            return new self('custom', $dari->copy()->startOfDay(), $sampai->copy()->endOfDay());
        }

        $periode = $request->query('periode', 'all');

        if (!in_array($periode, ['today', 'month', 'year', 'all'], true)) {
            $periode = 'all';
        }

        return match ($periode) {
            'today' => new self('today', Carbon::today(), Carbon::today()->endOfDay()),
            'month' => new self('month', Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()),
            'year'  => new self('year', Carbon::now()->startOfYear(), Carbon::now()->endOfYear()),
            default => new self('all', null, null),
        };
    }

    private static function parseTanggal($nilai): ?Carbon
    {
        if (!is_string($nilai) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return null;
        }

        try {
            $tanggal = Carbon::createFromFormat('Y-m-d', $nilai);
        } catch (\Throwable $e) {
            return null;
        }

        // Tolak tanggal yang tidak ada, misalnya 2026-02-31
        if (!$tanggal || $tanggal->format('Y-m-d') !== $nilai) {
            return null;
        }

        return $tanggal->startOfDay();
    }

    public function semuaWaktu(): bool
    {
        return $this->periode === 'all';
    }

    public function jumlahHari(): ?int
    {
        if (!$this->mulai) {
            return null;
        }

        return (int) abs($this->mulai->copy()->startOfDay()->diffInDays($this->akhir->copy()->startOfDay())) + 1;
    }

    public static function tgl(Carbon $d): string
    {
        return $d->day . ' ' . self::BULAN[$d->month - 1] . ' ' . $d->year;
    }

    public function label(): string
    {
        return match ($this->periode) {
            'today' => 'Hari ini (' . self::tgl($this->mulai) . ')',
            'month' => 'Bulan ini (' . self::tgl($this->mulai) . ' - ' . self::tgl($this->akhir) . ')',
            'year'  => 'Tahun ini (' . $this->mulai->year . ')',
            'custom' => $this->mulai->isSameDay($this->akhir)
                ? self::tgl($this->mulai)
                : self::tgl($this->mulai) . ' - ' . self::tgl($this->akhir),
            default => 'Semua waktu',
        };
    }

    public function slug(): string
    {
        return match ($this->periode) {
            'today' => 'hari-ini-' . $this->mulai->format('Ymd'),
            'month' => 'bulan-' . $this->mulai->format('Y-m'),
            'year'  => 'tahun-' . $this->mulai->year,
            'custom' => $this->mulai->format('Ymd') . '-' . $this->akhir->format('Ymd'),
            default => 'semua-waktu',
        };
    }

    /** Nilai untuk input <input type="date"> di dashboard */
    public function dariInput(): string
    {
        return $this->periode === 'custom' ? $this->mulai->toDateString() : '';
    }

    public function sampaiInput(): string
    {
        return $this->periode === 'custom' ? $this->akhir->toDateString() : '';
    }
}