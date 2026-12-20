<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('nama')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate(['nama' => 'required|string|max:100']);
        $slug = Str::slug($data['nama']);
        abort_if(Category::where('slug', $slug)->exists(), 422, 'Kategori sudah ada.');
        Category::create(['nama' => $data['nama'], 'slug' => $slug]);
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroy(Category $category)
    {
        // Kategori yang produknya sudah pernah terjual tidak boleh dihapus,
        // karena produknya ikut terhapus (cascade) dan pesanan lama
        // tidak bisa dibatalkan lagi (stok tidak bisa dikembalikan)
        $adaYangTerjual = $category->products()
            ->whereHas('orderItems')
            ->exists();

        if ($adaYangTerjual) {
            return back()->withErrors([
                'hapus' => "Kategori {$category->nama} tidak bisa dihapus karena ada produk di dalamnya yang sudah pernah terjual.",
            ]);
        }

        $category->delete(); // produk di dalamnya ikut terhapus (cascade)
        return back()->with('success', 'Kategori dihapus.');
    }
}