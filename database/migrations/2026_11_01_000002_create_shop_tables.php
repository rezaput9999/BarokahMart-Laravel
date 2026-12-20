<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('slug')->unique();
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('nama');
            $t->string('slug')->unique();
            $t->text('deskripsi')->nullable();
            $t->unsignedInteger('harga');
            $t->unsignedInteger('stok')->default(0);
            $t->string('gambar')->nullable();
            $t->timestamps();
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('qty')->default(1);
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('kode')->unique();
            $t->unsignedInteger('total');
            $t->unsignedInteger('ongkir')->default(0);
            $t->string('metode_bayar');
            $t->string('channel');
            $t->string('status')->default('dibayar');
            $t->text('alamat');
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('nama');
            $t->unsignedInteger('harga');
            $t->unsignedInteger('qty');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['order_items', 'orders', 'cart_items', 'products', 'categories'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
