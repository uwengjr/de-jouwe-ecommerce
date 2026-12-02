<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang belanja masih kosong. Pilih produk terlebih dahulu.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $cart) {
                // Validasi stok terbaru sebelum menyimpan transaksi
                foreach ($cart as $item) {
                    $product = Product::lockForUpdate()->find($item['product_id']);
                    if (!$product || $product->stock < $item['quantity']) {
                        throw new \Exception("Stok untuk {$item['name']} tidak mencukupi.");
                    }
                }

                // 1. Simpan atau perbarui data pelanggan berdasarkan email
                $customer = Customer::updateOrCreate(
                    ['email' => $validated['email']],
                    [
                        'name' => $validated['name'],
                        'phone' => $validated['phone'],
                        'city' => $validated['city'],
                        'address' => $validated['address'],
                    ]
                );

                $totalPrice = collect($cart)->sum(function ($item) {
                    return $item['price'] * $item['quantity'];
                });

                // 2. Buat record pesanan utama
                $order = Order::create([
                    'order_code' => 'DJ-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                    'customer_id' => $customer->id,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                // 3. Simpan item pesanan & kurangi stok produk
                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'size' => $item['size'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);

                    Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('checkout.success', $order->order_code);
    }

    public function success(string $orderCode)
    {
        $order = Order::with(['customer', 'items.product'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}