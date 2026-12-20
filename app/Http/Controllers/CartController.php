<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cartItems()->with('product')->get();
        $total = $items->sum(fn ($i) => $i->qty * $i->product->harga_akhir);
        return view('cart.index', compact('items', 'total'));
    }

    public function store(Request $r, Product $product)
    {
        $r->validate(['qty' => 'nullable|integer|min:1']);
        $item = auth()->user()->cartItems()->firstOrNew(['product_id' => $product->id]);
        $item->qty = min(($item->qty ?? 0) + (int) ($r->qty ?? 1), $product->stok);
        if ($item->qty < 1) {
            return back()->with('error', 'Stok produk habis.');
        }
        $item->save();
        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $r, CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $r->validate(['qty' => 'required|integer|min:1']);
        $item->update(['qty' => min((int) $r->qty, $item->product->stok)]);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $item->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
