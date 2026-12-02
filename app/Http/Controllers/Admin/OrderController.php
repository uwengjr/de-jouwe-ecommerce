<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($custQuery) use ($search) {
                      $custQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::with('category')->where('stock', '>', 0)->orderBy('name')->get();

        return view('admin.orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'product_id' => ['required', 'exists:products,id'],
            'size' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:pending,paid,shipped,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                if ($validated['status'] !== 'cancelled' && $product->stock < $validated['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi (tersisa {$product->stock} pcs).");
                }

                $totalPrice = $product->price * $validated['quantity'];

                $order = Order::create([
                    'order_code' => 'DJ-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                    'customer_id' => $validated['customer_id'],
                    'total_price' => $totalPrice,
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'size' => strtoupper($validated['size']),
                    'quantity' => $validated['quantity'],
                    'price' => $product->price,
                ]);

                if ($validated['status'] !== 'cancelled') {
                    $product->decrement('stock', $validated['quantity']);
                }
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan manual baru berhasil dicatat.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.product.category']);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['customer', 'items.product']);

        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,shipped,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($validated, $order) {
                $oldStatus = $order->status;
                $newStatus = $validated['status'];

                // Kembalikan stok jika pesanan dibatalkan
                if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                    foreach ($order->items as $item) {
                        Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    }
                }

                // Kurangi stok kembali jika pembatalan diaktifkan ulang
                if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                    foreach ($order->items as $item) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if (!$product || $product->stock < $item->quantity) {
                            throw new \Exception("Stok produk {$item->product->name} tidak cukup untuk mengaktifkan ulang pesanan.");
                        }
                        $product->decrement('stock', $item->quantity);
                    }
                }

                $order->update([
                    'status' => $newStatus,
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Status pesanan {$order->order_code} berhasil diperbarui.");
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            if ($order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->delete();
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Data pesanan berhasil dihapus dan stok produk telah disesuaikan.');
    }
}