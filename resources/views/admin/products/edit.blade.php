
@extends('admin.layouts.app')




@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f5efe6; /* light beige */
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }

    .container {
        width: 100%;
        max-width: 700px;
    }

    .card {
        background: #fffaf3; /* soft beige */
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(101, 67, 33, 0.15);
    }

    h2, h3 {
        color: #5a3e2b; /* dark brown */
        text-align: center;
        margin-bottom: 20px;
    }

    input, select, textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #d6c3a3;
        border-radius: 8px;
        background: #fff;
        outline: none;
        transition: 0.3s;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #8b5e3c;
        box-shadow: 0 0 6px rgba(139,94,60,0.3);
    }

    textarea {
        min-height: 100px;
        resize: vertical;
    }

    label {
        font-weight: 600;
        color: #6b4f3a;
    }

    button {
        width: 100%;
        background: #8b5e3c; /* brown */
        color: #fff;
        border: none;
        padding: 14px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #6f472d;
    }

    hr {
        margin: 30px 0;
        border: none;
        border-top: 1px solid #d6c3a3;
    }

    .image-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: center;
    }

    .image-preview img {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #d6c3a3;
        transition: 0.3s;
    }

    .image-preview img:hover {
        transform: scale(1.08);
        box-shadow: 0 5px 15px rgba(101, 67, 33, 0.3);
    }
</style>

<div class="container">
    <div class="card">

        <h2>Edit Product</h2>

        <form method="POST" 
              action="{{ route('admin.products.update',$product->id) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $product->name }}" placeholder="Product Name"><br><br>

            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @if($product->category_id == $category->id) selected @endif>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select><br><br>

            <input type="text" name="price" value="{{ $product->price }}" placeholder="Price"><br><br>
            <input type="text" name="stock" value="{{ $product->stock }}" placeholder="Stock"><br><br>

            <textarea name="description" placeholder="Description">{{ $product->description }}</textarea><br><br>

            <label>Add More Images</label><br>
            <input type="file" name="images[]" multiple><br><br>

            <button type="submit">Update Product</button>
        </form>

        <hr>

        <h3>Existing Images</h3>

        <div class="image-preview">
            @foreach($product->images as $image)
                <img src="{{ asset($image->image) }}">
            @endforeach
        </div>

    </div>
</div>
@endsection