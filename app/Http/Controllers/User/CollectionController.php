<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class CollectionController extends Controller
{
    public function index()
    {
        $query = Product::whereHas('category', function($q) {
            $q->where('name', '!=', 'Gourmet');
        })->with('images');

        // 🔍 SEARCH
        if(request('search')){
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        // 📂 CATEGORY FILTER
        if(request('category')){
            $query->where('category_id', request('category'));
        }

        // 💰 PRICE SORT
        if(request('price') == 'low'){
            $query->orderBy('price', 'asc');
        }

        if(request('price') == 'high'){
            $query->orderBy('price', 'desc');
        }

        $products = $query->paginate(12)->withQueryString();

        // 👇 IMPORTANT (for dropdown)
        $categories = Category::where('name','!=','Gourmet')->get();

        return view('user.collection', compact('products','categories'));
    }
}