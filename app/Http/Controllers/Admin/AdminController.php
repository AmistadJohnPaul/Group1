<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\TShirt;
use App\Models\Payment;

class AdminController extends Controller
{
    /**
     * ✅ Display Admin Dashboard Statistics
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalSales = Payment::where('status', 'paid')->sum('amount');
        $topProducts = TShirt::orderBy('stock', 'asc')->take(5)->get();

        return response()->json([
            'total_users' => $totalUsers,
            'total_orders' => $totalOrders,
            'total_sales' => $totalSales,
            'top_products' => $topProducts,
        ]);
    }

    /**
     * ✅ Get All Users (Admin View)
     */
    public function users()
    {
        $users = User::select('id', 'name', 'email', 'role', 'created_at')->get();
        return response()->json($users);
    }

    /**
     * ✅ Get All Orders (Admin View)
     */
    public function orders()
    {
        $orders = Order::with(['user', 'items.tshirt', 'payment'])->get();
        return response()->json($orders);
    }

    /**
     * ✅ Get All Payments (Admin View)
     */
    public function payments()
    {
        $payments = Payment::with(['order.user'])->get();
        return response()->json($payments);
    }

    /**
     * ✅ Manage T-Shirts (View All, Add, Edit, Delete)
     */
    public function tshirts()
    {
        $tshirts = TShirt::all();
        return response()->json($tshirts);
    }

    /**
     * ✅ Add New T-Shirt (Admin Only)
     */
    public function storeTShirt(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'size' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|string',
        ]);

        $tshirt = TShirt::create($request->all());

        return response()->json([
            'message' => 'T-shirt added successfully.',
            'tshirt' => $tshirt
        ], 201);
    }

    /**
     * ✅ Update T-Shirt (Admin Only)
     */
    public function updateTShirt(Request $request, $id)
    {
        $tshirt = TShirt::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'size' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'image_url' => 'nullable|string',
        ]);

        $tshirt->update($request->all());

        return response()->json([
            'message' => 'T-shirt updated successfully.',
            'tshirt' => $tshirt
        ]);
    }

    /**
     * ✅ Delete T-Shirt (Admin Only)
     */
    public function deleteTShirt($id)
    {
        $tshirt = TShirt::findOrFail($id);
        $tshirt->delete();

        return response()->json(['message' => 'T-shirt deleted successfully.']);
    }
}
