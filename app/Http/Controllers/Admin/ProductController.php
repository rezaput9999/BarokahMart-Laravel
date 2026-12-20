<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'harga_beli' => 'required|integer|min:1',
            'harga' => 'required|integer|min:1|gte:harga_beli',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_gambar' => 'nullable|boolean',
            'diskon_persen'  => 'nullable|integer|min:1|max:90',
            'diskon_mulai'   => 'nullable|date',
            'diskon_selesai' => 'nullable|date',
        ];
    }

    private function messages(): array
    {
        return [
            'harga_beli.min' => 'Harga beli harus diisi dan minimal Rp 1.',
            'harga.gte' => 'Harga jual tidak boleh lebih rendah dari harga beli.',
        ];
    }

    private function cekDiskon(array $data): void
    {
        // Tanggal selesai harus setelah tanggal mulai
        if (!empty($data['diskon_mulai']) && !empty($data['diskon_selesai'])
            && strtotime($data['diskon_selesai']) <= strtotime($data['diskon_mulai'])) {
            throw ValidationException::withMessages([
                'diskon_selesai' => 'Waktu berakhir harus setelah waktu mulai.',
            ]);
        }

        // Harga akhir tidak boleh di bawah harga beli (rugi)
        if (!empty($data['diskon_persen'])) {
            $hargaAkhir = (int) round($data['harga'] * (100 - $data['diskon_persen']) / 100);

            if ($hargaAkhir < $data['harga_beli']) {
                throw ValidationException::withMessages([
                    'diskon_persen' => 'Diskon terlalu besar. Harga akhir Rp '
                        . number_format($hargaAkhir, 0, ',', '.')
                        . ' di bawah harga beli Rp '
                        . number_format($data['harga_beli'], 0, ',', '.') . '.',
                ]);
            }
        }
    }

    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::with('category')->orderBy('nama')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.products.create', ['categories' => Category::orderBy('nama')->get()]);
    }

    public function store(Request $r)
    {
        $data = collect($r->validate($this->rules(), $this->messages()))->except('hapus_gambar')->all();
        $this->cekDiskon($data);
        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('products', 'public');
        }
        $data['slug'] = Str::slug($data['nama']) . '-' . Str::lower(Str::random(4));
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product, 'categories' => Category::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $r, Product $product)
    {
        $data = collect($r->validate($this->rules(), $this->messages()))->except('hapus_gambar')->all();
        $this->cekDiskon($data);
        if ($r->hasFile('gambar')) {
            if ($product->gambar) Storage::disk('public')->delete($product->gambar);
            $data['gambar'] = $r->file('gambar')->store('products', 'public');
        } elseif ($r->boolean('hapus_gambar') && $product->gambar) {
            Storage::disk('public')->delete($product->gambar);
            $data['gambar'] = null;
        }
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function updateStock(Request $r, Product $product)
    {
        $data = $r->validate([
            'stok'  => 'required|integer|min:0',
            'harga' => 'required|integer|min:' . max(1, $product->harga_beli),
        ], [
            'harga.min' => 'Harga jual tidak boleh lebih rendah dari harga beli (Rp ' . number_format($product->harga_beli, 0, ',', '.') . ').',
        ]);

        // Cek juga harga setelah diskon yang sedang aktif
        if ($product->diskon_persen) {
            $hargaAkhir = (int) round($data['harga'] * (100 - $product->diskon_persen) / 100);

            if ($hargaAkhir < $product->harga_beli) {
                return back()->withErrors([
                    'harga' => 'Harga setelah diskon ' . $product->diskon_persen . '% (Rp '
                        . number_format($hargaAkhir, 0, ',', '.')
                        . ') jadi di bawah harga beli. Kurangi diskon dulu.',
                ]);
            }
        }

        $product->update($data);
        return back()->with('success', "Stok & harga {$product->nama} disimpan.");
    }

    public function destroy(Product $product)
    {
        // Produk yang sudah pernah terjual tidak boleh dihapus,
        // supaya riwayat pesanan tetap utuh dan stok bisa dikembalikan saat pembatalan
        if ($product->orderItems()->exists()) {
            return back()->withErrors([
                'hapus' => "Produk {$product->nama} sudah pernah terjual dan tidak bisa dihapus. Ubah stoknya menjadi 0 saja.",
            ]);
        }

        if ($product->gambar) Storage::disk('public')->delete($product->gambar);
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }
}