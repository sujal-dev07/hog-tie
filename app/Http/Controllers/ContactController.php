<?php

namespace App\Http\Controllers

use App\Models\Contact;
use Illuminate\Http\Request;

public function store(Request $request)
{
    Contact::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Message sent successfully!');
}
