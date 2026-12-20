<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'jumlah',
        'tanggal',
        'keterangan',
    ];
}