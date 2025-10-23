<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Show the checkout page with the user's cart items.
     */
   public function checkout()
{
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login')->with('error', 'Please log in to continue.');
    }

    // Fetch cart items for the logged-in user
    $cartItems = $user->cartItems()->with('tshirt')->get();

    // If cart is empty, redirect back to cart page
    if ($cartItems->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
    }

    // Calculate total amount
    $totalAmount = $cartItems->sum(fn($item) => $item->tshirt->price * $item->quantity);

    // Return checkout view
    return view('user.checkout', compact('cartItems', 'totalAmount'));
}
    /**
     * Process checkout: convert cart items to orders.
     */
    public function process(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $cartItems = Cart::where('user_id', $user->id)->with('tshirt')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $totalAmount = 0;

        foreach ($cartItems as $item) {
            $subtotal = $item->tshirt->price * $item->quantity;
            $totalAmount += $subtotal;

            Order::create([
                'user_id' => $user->id,
                'tshirt_id' => $item->tshirt_id,
                'quantity' => $item->quantity,
                'total_price' => $subtotal,
                'status' => 'Paid',
            ]);
        }

        // Clear the cart
        Cart::where('user_id', $user->id)->delete();

        return redirect()->route('orders.history')->with('success', 'Order placed successfully!');
    }

    /**
     * Show all orders for the logged-in user (Order History).
     */
    public function history()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('tshirt')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.history', compact('orders'));
    }

    
    /**
     * API version (optional) — return orders as JSON.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $orders = Order::where('user_id', $user->id)
            ->with('tshirt')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['orders' => $orders], 200);
    }
}
