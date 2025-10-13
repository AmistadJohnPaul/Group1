<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;

class OrderAdminController extends Controller
{
    /**
     * ✅ Display all orders for admin (with optional filters)
     */
    public function index(Request $request)
    {
        $query = Order::with('user', 'tshirt');

        // Filter by order status (Pending, Paid, Shipped, Delivered, Cancelled)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by specific user ID
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Sort by latest or oldest
        if ($request->has('sort') && $request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $orders = $query->get();

        return response()->json($orders);
    }

    /**
     * ✅ Show details of a single order (with user and t-shirt info)
     */
    public function show($id)
    {
        $order = Order::with('user', 'tshirt')->find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json($order);
    }

    /**
     * ✅ Update an order status (Admin only)
     * Example statuses: Pending, Paid, Shipped, Delivered, Cancelled
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $request->validate([
            'status' => 'required|string|in:Pending,Paid,Shipped,Delivered,Cancelled',
        ]);

        $order->status = $request->status;
        $order->save();

        return response()->json([
            'message' => 'Order status updated successfully!',
            'order' => $order
        ]);
    }

    /**
     * ✅ Delete an order (Admin only)
     */
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->delete();

        return response()->json(['message' => 'Order deleted successfully.']);
    }

    /**
     * ✅ Get order statistics for dashboard (Admin overview)
     */
    public function stats()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $paidOrders = Order::where('status', 'Paid')->count();
        $shippedOrders = Order::where('status', 'Shipped')->count();
        $deliveredOrders = Order::where('status', 'Delivered')->count();
        $cancelledOrders = Order::where('status', 'Cancelled')->count();
        $totalRevenue = Order::where('status', 'Paid')->sum('total_amount');

        return response()->json([
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'paid_orders' => $paidOrders,
            'shipped_orders' => $shippedOrders,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_revenue' => $totalRevenue
        ]);
    }
}
