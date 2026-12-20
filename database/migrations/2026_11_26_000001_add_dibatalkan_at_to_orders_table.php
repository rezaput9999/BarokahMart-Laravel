<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddDibatalkanAtToOrdersTable extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Waktu pesanan dibatalkan oleh admin
            $table->timestamp('dibatalkan_at')->nullable()->after('status');
        });

        // Isi data lama: pesanan yang sudah berstatus dibatalkan
        DB::table('orders')
            ->where('status', 'dibatalkan')
            ->update(['dibatalkan_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('dibatalkan_at');
        });
    }
}