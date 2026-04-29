<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    // 1️⃣ SHOW ALL COUPONS
    public function index()
    {
        $coupons = Coupon::all();
        return view('admin.coupons.index', compact('coupons'));
    }

    // 2️⃣ SHOW CREATE FORM
    public function create()
    {
        return view('admin.coupons.create');
    }

    // 3️⃣ SAVE COUPON
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'discount' => 'required|numeric|min:1|max:100',
        ]);

        Coupon::create([
            'code' => strtoupper($request->code),
            'discount' => $request->discount,
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon added successfully');
    }
}
