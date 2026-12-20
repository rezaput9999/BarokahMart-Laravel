<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // ambil = ambil di toko (ongkir Rp0), antar = diantar karyawan.
            // Nullable supaya pesanan lama (sebelum fitur ini) tidak berubah.
            $table->string('metode_kirim')->nullable()->after('ongkir');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('metode_kirim');
        });
    }
};
