<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'images'])->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $filename = time() . rand(1,1000) . '.' . $file->getClientOriginalExtension();

                $file->move(public_path('images/products'), $filename);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => 'images/products/' . $filename,
                ]);
            }
        }

        return redirect()->route('admin.products.index');
    }
       
    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images');

        return view('admin.products.edit', compact('product', 'categories'));
    }

  public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'category_id' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
    ]);

    $product->update([
        'name' => $request->name,
        'category_id' => $request->category_id,
        'price' => $request->price,
        'stock' => $request->stock,
        'description' => $request->description,
    ]);

    if ($request->hasFile('images')) {

        foreach ($request->file('images') as $file) {

            $filename = time() . rand(1,1000) . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/products'), $filename);

            $product->images()->create([
                'image' => 'images/products/' . $filename,
            ]);
        }
    }

    return redirect()->route('admin.products.index');
}
    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {

            if (file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }

            $image->delete();
        }

        $product->delete();

        return redirect()->route('admin.products.index');
    }

public function gourmetFood()
{
    $products = Product::whereHas('category', function($q){
        $q->where('name','Gourmet');
    })->with('images')->get();

    return view('user.gourmet', compact('products'));
}
}

