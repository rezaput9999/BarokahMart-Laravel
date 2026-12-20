<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'categories' => Category::orderBy('nama')->get(),
            'products' => Product::withSum('orderItems as terjual', 'qty')
                ->orderByDesc('terjual')->latest()->take(8)->get(),
        ]);
    }

    public function products(Request $r)
    {
        $sekarang = now()->format('Y-m-d H:i:s');

        // Sama dengan logika getHargaAkhirAttribute() di model, tapi versi SQL
        $hargaAkhirSql = "CASE
            WHEN diskon_persen IS NOT NULL AND diskon_persen > 0
                AND (diskon_mulai IS NULL OR diskon_mulai <= ?)
                AND (diskon_selesai IS NULL OR diskon_selesai >= ?)
            THEN ROUND(harga * (100 - diskon_persen) / 100.0)
            ELSE harga
        END";

        $products = Product::with('category')
            ->when($r->q, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->when($r->kategori, fn ($q, $v) => $q->whereHas('category', fn ($c) => $c->where('slug', $v)))
            ->when($r->sort === 'termurah', fn ($q) => $q->orderByRaw("($hargaAkhirSql) ASC", [$sekarang, $sekarang]))
            ->when($r->sort === 'termahal', fn ($q) => $q->orderByRaw("($hargaAkhirSql) DESC", [$sekarang, $sekarang]))
            ->when($r->sort === 'nama', fn ($q) => $q->orderBy('nama'))
            ->when(!in_array($r->sort, ['termurah', 'termahal', 'nama']), fn ($q) => $q->latest())
            ->paginate(12)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('nama')->get(),
        ]);
    }

    public function show(Product $product)
    {
        $related = Product::where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();
        return view('products.show', compact('product', 'related'));
    }
}
