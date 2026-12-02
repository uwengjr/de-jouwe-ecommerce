<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $availableSizes = $product->size_list;

        $validated = $request->validate([
            'size' => ['required', 'string', 'in:' . implode(',', $availableSizes)],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $cart = session()->get('cart', []);
        $cartKey = $product->id . '_' . $validated['size'];

        // Hitung total kuantitas produk ini di keranjang (lintas ukuran)
        $existingProductQty = collect($cart)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if (($existingProductQty + $validated['quantity']) > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi. Sisa stok tersedia: {$product->stock} pcs.");
        }

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $validated['quantity'];
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'category' => $product->category->name,
                'size' => $validated['size'],
                'price' => $product->price,
                'quantity' => $validated['quantity'],
                'image_url' => $product->image_url,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "{$product->name} (Ukuran {$validated['size']}) berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, string $key)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$key])) {
            return redirect()->route('cart.index')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = Product::find($cart[$key]['product_id']);
        if (!$product) {
            unset($cart[$key]);
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('error', 'Produk sudah tidak tersedia.');
        }

        $otherSizesQty = collect($cart)
            ->except($key)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if (($otherSizesQty + $validated['quantity']) > $product->stock) {
            return redirect()->route('cart.index')->with('error', "Jumlah melebihi stok tersedia ({$product->stock} pcs).");
        }

        $cart[$key]['quantity'] = $validated['quantity'];
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Jumlah item keranjang berhasil diperbarui.');
    }

    public function remove(string $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}