<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * 🔹 Display the authenticated user's order history.
     */
    public function history()
    {
        $user = Auth::user();

        // ✅ Get all orders of the logged-in user, with their related order items and T-shirts
        $orders = Order::where('user_id', $user->id)
            ->with(['items.tShirt'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.history', compact('orders'));
    }

    /**
     * 🔹 Show details for a single order (optional).
     */
    public function show($id)
    {
        $user = Auth::user();

        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['items.tShirt'])
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
