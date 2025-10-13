<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;

class PaymentController extends Controller
{
    // ✅ Store a payment (simulate payment processing)
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:Cash on Delivery,Credit Card,Debit Card,Gcash,PayPal',
        ]);

        $order = Order::findOrFail($request->order_id);

        // 🧮 Prevent double payment
        if ($order->status === 'completed') {
            return response()->json(['message' => 'Order already paid.'], 400);
        }

        // 💾 Create payment record
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'paid',
        ]);

        // 🧾 Update order status
        $order->status = 'completed';
        $order->save();

        return response()->json([
            'message' => 'Payment successful!',
            'payment' => $payment,
        ], 201);
    }

    // ✅ Get all payments (Admin)
    public function index()
    {
        $payments = Payment::with('order.user')->get();
        return response()->json($payments);
    }

    // ✅ Get payment details for a specific order
    public function show($order_id)
    {
        $payment = Payment::where('order_id', $order_id)
            ->with('order')
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        return response()->json($payment);
    }

    // ✅ Update payment status (Admin only)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:paid,pending,failed,refunded',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->status = $request->status;
        $payment->save();

        return response()->json([
            'message' => 'Payment status updated successfully.',
            'payment' => $payment,
        ]);
    }
}
