<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;


class CartController extends Controller
{

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('user.cart', compact('cart'));
    }

public function add(Product $product)
{

    $cart = session()->get('cart', []);

    // get product image safely
    $image = null;

    if($product->images && $product->images->count()){
        $image = $product->images->first()->image;
    }

    if(isset($cart[$product->id])){

        $cart[$product->id]['quantity']++;

    } else {

        $cart[$product->id] = [
            "name" => $product->name,
            "price" => $product->price,
            "quantity" => 1,
            "image" => $image
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with('success','Product added to cart');
}

    public function increase($item)
    {

        $cart = session()->get('cart');
    
        $cart[$item]['quantity']++;

        session()->put('cart', $cart);

        return redirect()->back();

    }


    public function decrease($item)
    {

        $cart = session()->get('cart');

        if($cart[$item]['quantity'] > 1){
            $cart[$item]['quantity']--;
        }

        session()->put('cart', $cart);

        return redirect()->back();

    }


    public function remove($item)
    {

        $cart = session()->get('cart');

        unset($cart[$item]);

        session()->put('cart', $cart);

        return redirect()->back();
        

    }

    
}