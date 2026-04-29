<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        return view('user.checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->count() == 0) {
            return back()->with('error', 'Cart empty');
        }

        $total = 0;
        foreach ($cart->items as $item) {
            $total += $item->price * $item->quantity;
        }

        // ✅ Create Order FIRST (pending)
        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
        ]);

        // ✅ Save order items
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]);
        }

        // ✅ Create Razorpay Order
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $razorpayOrder = $api->order->create([
            'receipt' => 'order_' . $order->id,
            'amount' => $total * 100, // paisa
            'currency' => 'INR'
        ]);

        // Save razorpay order id
        $order->update([
            'payment_id' => $razorpayOrder['id']
        ]);

        return view('user.checkout.payment', [
            'order' => $order,
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $total,
            'key' => env('RAZORPAY_KEY')
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            // ✅ VERIFY SIGNATURE
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // ✅ FIND ORDER
            $order = Order::where('payment_id', $request->razorpay_order_id)->first();

            if (!$order) {
                return redirect()->route('home')->with('error', 'Order not found');
            }

            // ✅ SAVE PAYMENT
            Payment::create([
                'order_id' => $order->id,
                'payment_id' => $request->razorpay_payment_id,
                'status' => 'success',
                'amount' => $order->total
            ]);

            // ✅ UPDATE ORDER
            $order->update([
                'status' => 'completed'
            ]);

            // ✅ CLEAR CART
            Cart::where('user_id', Auth::id())->delete();

            return redirect()->route('user.orders')->with('success', 'Payment successful');

        } catch (\Exception $e) {
            return redirect()->route('checkout.index')->with('error', 'Payment failed');
        }
    }
}