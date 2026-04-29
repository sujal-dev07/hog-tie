<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;

class BuyController extends Controller
{

      
    // Show Buy Page
public function index($id)
{
    $product = Product::findOrFail($id);

    $amount = $product->price;

    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    $order = $api->order->create([
        'receipt' => 'order_' . rand(1000,9999),
        'amount' => $amount * 100,
        'currency' => 'INR'
    ]);

    return view('user.buy-now', [
        'product' => $product,
        'amount' => $amount,
        'order_id' => $order['id'],
        'razorpay_key' => env('RAZORPAY_KEY')
    ]);
}
    // Store Order
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity'   => 'required|numeric|min:1',
        ]);

        // Make sure user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $product = Product::findOrFail($request->product_id);

        // 1️⃣ Create Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total'   => 0, // temporary
            'status'  => 'Pending'
        ]);

        // 2️⃣ Create Order Item
        $order->items()->create([
            'product_id' => $product->id,
            'quantity'   => $request->quantity,
            'price'      => $product->price
        ]);

        // 3️⃣ Update Total
        $totalAmount = $product->price * $request->quantity;

        $order->update([
            'total' => $totalAmount
        ]);

        return redirect()->back()->with('success', 'Order Placed Successfully!');
    }
}