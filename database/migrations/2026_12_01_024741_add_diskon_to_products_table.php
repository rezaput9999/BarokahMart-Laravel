<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->unsignedTinyInteger('diskon_persen')->nullable()->after('harga');
            $t->dateTime('diskon_mulai')->nullable()->after('diskon_persen');
            $t->dateTime('diskon_selesai')->nullable()->after('diskon_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->dropColumn(['diskon_persen', 'diskon_mulai', 'diskon_selesai']);
        });
    }
};