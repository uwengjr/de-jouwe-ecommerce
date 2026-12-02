<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        $order = null;
        $searched = false;

        if ($request->filled('order_code') || $request->filled('email')) {
            $validated = $request->validate([
                'order_code' => ['required', 'string', 'max:50'],
                'email' => ['required', 'email', 'max:150'],
            ]);

            $searched = true;
            $code = strtoupper(trim($validated['order_code']));
            $email = strtolower(trim($validated['email']));

            $order = Order::with(['customer', 'items.product.category'])
                ->where('order_code', $code)
                ->whereHas('customer', function ($query) use ($email) {
                    $query->whereRaw('LOWER(email) = ?', [$email]);
                })
                ->first();
        }

        return view('orders.track', compact('order', 'searched'));
    }
}