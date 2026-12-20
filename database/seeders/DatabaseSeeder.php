<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@barokahmart.test'], [
            'name' => 'Admin Barokah', 'password' => Hash::make('password'),
            'phone' => '080000000000', 'address' => 'Alamat toko', 'role' => 'admin',
        ]);

        // DATA CONTOH untuk development. Ganti harga/stok lewat panel admin.
        $data = [
            'Beras' => [['Beras 5 kg', 68000, 50]],
            'Minyak Goreng' => [['Minyak Goreng 2 L', 38000, 40]],
            'Telur' => [['Telur Ayam 1 kg', 29000, 60]],
            'Gula' => [['Gula Pasir 1 kg', 17000, 80]],
            'Tepung' => [['Tepung Terigu 1 kg', 13000, 70]],
            'Mi Instan' => [['Mi Instan (dus)', 110000, 20]],
        ];
        foreach ($data as $kat => $produk) {
            $c = Category::firstOrCreate(['slug' => Str::slug($kat)], ['nama' => $kat]);
            foreach ($produk as [$nama, $harga, $stok]) {
                Product::firstOrCreate(['slug' => Str::slug($nama)], [
                    'category_id' => $c->id, 'nama' => $nama, 'harga' => $harga, 'stok' => $stok,
                    'deskripsi' => 'Produk sembako berkualitas dari Barokah Mart.',
                ]);
            }
        }
    }
}
