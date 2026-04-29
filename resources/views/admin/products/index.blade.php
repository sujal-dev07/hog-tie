@extends('admin.layouts.app')

<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">


@section('content')
<div class="admin-container">

    <div class="admin-header">

        <a href="{{ route('admin.products.create') }}" class="add-btn">
            + Add Product
        </a>
    </div>

    <div class="table-wrapper">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>
                        @foreach($product->images as $image)
                            <img src="{{ asset($image->image) }}" class="product-thumb">
                        @endforeach
                    </td>

                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>₹{{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>

                    <td class="action-buttons">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="edit-btn">
                            Edit
                        </a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection