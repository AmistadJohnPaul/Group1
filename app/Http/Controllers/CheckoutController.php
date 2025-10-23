<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index()
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->with('tshirt')->get();

        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Your cart is empty!');
        }

        // ✅ Calculate total
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item->tshirt->price * $item->quantity;
        }

        return view('checkout.index', compact('cartItems', 'totalAmount'));
    }

    /**
     * Process checkout and create the order.
     */
    public function processCheckout(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->with('tshirt')->get();

        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Your cart is empty!');
        }

        // ✅ Calculate total amount
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item->tshirt->price * $item->quantity;
        }

        // ✅ Create order record
        $order = new Order();
        $order->user_id = $user->id;
        $order->total_amount = $totalAmount; // ✅ Use your actual DB column name
        $order->status = 'Pending'; // Default status
        $order->save();

        // ✅ Add items to order_items table
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'tshirt_id' => $item->tshirt->id,

                'quantity' => $item->quantity,
                'price' => $item->tshirt->price,
            ]);
        }

        // ✅ Clear the user's cart
        Cart::where('user_id', $user->id)->delete();

        return redirect()->route('order.history')
                         ->with('success', 'Checkout successful! Your order is pending approval.');
    }
}
