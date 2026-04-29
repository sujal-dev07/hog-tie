<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Consultation;
class ConsultationController extends Controller
{
   public function store(Request $request)
{
    Consultation::create($request->all());

    return back()->with('success', 'Consultation request submitted successfully!');
}
    
}
