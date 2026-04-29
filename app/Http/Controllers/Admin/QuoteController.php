<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quote;

class QuoteController extends Controller
{
    public function create()
    {
        return view('user.quote');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'company' => 'required',
            'email' => 'required|email',
        ]);

        Quote::create($request->all());

        return redirect()->back()->with('success', 'Quote Request Submitted Successfully!');
    }
}