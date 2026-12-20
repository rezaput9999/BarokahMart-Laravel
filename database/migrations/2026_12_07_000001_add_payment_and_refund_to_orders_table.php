<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            // Status pembayaran: belum_bayar | lunas | dikembalikan
            $t->string('status_bayar')->default('belum_bayar');
            $t->timestamp('dibayar_at')->nullable();

            // Pengembalian dana: diminta | disetujui | dikembalikan | ditolak
            $t->string('refund_status')->nullable();
            $t->string('refund_bank')->nullable();
            $t->string('refund_no_rekening')->nullable();
            $t->string('refund_atas_nama')->nullable();
            $t->text('refund_alasan')->nullable();
            $t->text('refund_catatan_admin')->nullable();
            $t->timestamp('refund_diminta_at')->nullable();
            $t->timestamp('refund_diproses_at')->nullable();
        });

        // Pesanan lama (pembayaran simulasi) yang tidak dibatalkan dianggap lunas
        DB::table('orders')
            ->where('status', '!=', 'dibatalkan')
            ->update([
                'status_bayar' => 'lunas',
                'dibayar_at' => DB::raw('created_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn([
                'status_bayar', 'dibayar_at',
                'refund_status', 'refund_bank', 'refund_no_rekening',
                'refund_atas_nama', 'refund_alasan', 'refund_catatan_admin',
                'refund_diminta_at', 'refund_diproses_at',
            ]);
        });
    }
};
