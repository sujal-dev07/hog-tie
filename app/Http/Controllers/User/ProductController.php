<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with('images')->findOrFail($id);

        return view('user.products.show', compact('product'));
    }

  public function home()
{
    $products = \App\Models\Product::whereHas('category', function($q){
        $q->where('name', '!=', 'Gourmet');
    })->with('images')
      ->take(8)
      ->get();

    return view('user.home', compact('products'));
}


    
}