<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TShirt;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // ✅ Create a new order (Checkout)
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.t_shirt_id' => 'required|exists:t_shirts,id',
            'items.*.quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        // 🧍 Get the logged-in user
        $user = Auth::user();

        // 💾 Create order
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $request->total_price,
            'status' => 'pending', // initial order status
        ]);

        // 💾 Create order items
        foreach ($request->items as $item) {
            $tshirt = TShirt::find($item['t_shirt_id']);
            if ($tshirt) {
                OrderItem::create([
                    'order_id' => $order->id,
                    't_shirt_id' => $tshirt->id,
                    'quantity' => $item['quantity'],
                    'price' => $tshirt->price,
                ]);

                // 🧮 Decrease stock after order
                $tshirt->decrement('stock', $item['quantity']);
            }
        }

        return response()->json([
            'message' => 'Order placed successfully!',
            'order' => $order->load('items'),
        ], 201);
    }

    // ✅ Get all orders (Admin view)
    public function index()
    {
        $orders = Order::with(['user', 'items.tShirt'])->get();
        return response()->json($orders);
    }

    // ✅ Get orders for the logged-in user
    public function userOrders()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->with('items.tShirt')
            ->get();

        return response()->json($orders);
    }

    // ✅ Update order status (Admin only)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json([
            'message' => 'Order status updated successfully!',
            'order' => $order
        ]);
    }

    // ✅ Delete an order (optional)
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully.']);
    }
}
