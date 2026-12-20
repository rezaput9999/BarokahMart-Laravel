<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'diskon_mulai'   => 'datetime',
        'diskon_selesai' => 'datetime',
    ];

    public function getRouteKeyName(): string { return 'slug'; }
    public function category() { return $this->belongsTo(Category::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    // Apakah diskon sedang berlaku sekarang?
    public function getDiskonAktifAttribute(): bool
    {
        if (!$this->diskon_persen) {
            return false;
        }

        $now = now();

        if ($this->diskon_mulai && $now->lt($this->diskon_mulai)) {
            return false;
        }

        if ($this->diskon_selesai && $now->gt($this->diskon_selesai)) {
            return false;
        }

        return true;
    }

    // Harga yang harus dibayar pembeli
    public function getHargaAkhirAttribute(): int
    {
        if (!$this->diskon_aktif) {
            return $this->harga;
        }

        return (int) round($this->harga * (100 - $this->diskon_persen) / 100);
    }
}