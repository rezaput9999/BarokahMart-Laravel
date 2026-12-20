<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    public const STATUS = ['dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

    // Tampilan status pesanan ("dibayar" = pesanan baru masuk, belum tentu sudah lunas)
    public const STATUS_LABEL = [
        'dibayar'    => 'Pesanan masuk',
        'diproses'   => 'Diproses',
        'dikirim'    => 'Dikirim',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const METODE = ['Tunai', 'QRIS', 'Transfer Bank'];

    // Metode pengambilan: ambil sendiri di toko (gratis) atau diantar karyawan (kena ongkir)
    public const METODE_KIRIM = ['ambil', 'antar'];

    public const METODE_KIRIM_LABEL = [
        'ambil' => 'Ambil di toko',
        'antar' => 'Diantar karyawan',
    ];

    public const STATUS_BAYAR_LABEL = [
        'belum_bayar'  => 'Belum dibayar',
        'lunas'        => 'Lunas',
        'dikembalikan' => 'Dana dikembalikan',
    ];

    public const REFUND_LABEL = [
        'diminta'      => 'Menunggu persetujuan admin',
        'disetujui'    => 'Disetujui, menunggu transfer',
        'dikembalikan' => 'Selesai, dana sudah dikembalikan',
        'ditolak'      => 'Ditolak',
    ];

    protected $casts = [
        'dibatalkan_at'      => 'datetime',
        'dibayar_at'         => 'datetime',
        'refund_diminta_at'  => 'datetime',
        'refund_diproses_at' => 'datetime',

        'bukti_pembayaran_at' => 'datetime',
        'bukti_kerusakan_at' => 'datetime',
    ];

    

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBayarLabelAttribute(): string
    {
        return self::STATUS_BAYAR_LABEL[$this->status_bayar] ?? $this->status_bayar;
    }

    public function getMetodeKirimLabelAttribute(): ?string
    {
        return $this->metode_kirim
            ? (self::METODE_KIRIM_LABEL[$this->metode_kirim] ?? $this->metode_kirim)
            : null;
    }

    public function getRefundLabelAttribute(): ?string
    {
        return $this->refund_status
            ? (self::REFUND_LABEL[$this->refund_status] ?? $this->refund_status)
            : null;
    }

    public function sudahLunas(): bool
    {
        return $this->status_bayar === 'lunas';
    }

    // Pembeli boleh mengajukan pengembalian dana jika sudah lunas
    // dan belum ada pengajuan aktif (pengajuan yang ditolak boleh diajukan ulang).
    public function bisaAjukanRefund(): bool
    {
        return $this->sudahLunas()
            && in_array($this->refund_status, [null, 'ditolak'], true);
    }

    // Perlu instruksi pembayaran (QRIS / Transfer) yang belum dibayar
    public function menungguPembayaran(): bool
    {
        return $this->status_bayar === 'belum_bayar'
            && $this->status !== 'dibatalkan'
            && in_array($this->metode_bayar, ['QRIS', 'Transfer Bank'], true);
    }
}
