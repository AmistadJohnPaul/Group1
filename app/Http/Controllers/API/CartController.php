<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;    
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Tshirt;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('tshirt')->get();
        return view('user.cart', compact('cartItems'));
    }

    public function add($id)
    {
        $tshirt = Tshirt::findOrFail($id);

        $cartItem = Cart::firstOrCreate(
            ['user_id' => Auth::id(), 'tshirt_id' => $id],
            ['quantity' => 1]
        );

        if (!$cartItem->wasRecentlyCreated) {
            $cartItem->increment('quantity');
        }

        return redirect('/cart')->with('success', 'T-shirt added to cart!');
    }

    public function remove($id)
    {
        Cart::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Item removed from cart.');
    }

    public function checkout(Request $request)
    {
        // Simple checkout simulation
        $amount = $request->input('amount');

        // Clear user’s cart after “payment”
        Cart::where('user_id', Auth::id())->delete();

        return redirect('/tshirts')->with('success', 'Payment successful! Thank you for your purchase.');
    }
}
