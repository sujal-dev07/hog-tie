<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quote; // model
use App\Models\Consultation; // model

class AdminQuoteController extends Controller
{
    public function index()
    {
        $quotes = Quote::latest()->get();
        $consultations = Consultation::latest()->get();

        return view('admin.quotes.index', compact('quotes', 'consultations'));
    }
}