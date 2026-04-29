@extends('admin.layouts.app')

<link rel="stylesheet" href="{{ asset('css/admin/product-form.css') }}">


@section('content')


<div class="product-form-wrap">

    {{-- Gold top bar + header --}}
    <div class="form-header">
        <span class="form-overline">Products</span>
        <h2>Add <em>Product</em></h2>
    </div>

    <form method="POST"
          action="{{ route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="product-form">

        @csrf

        {{-- Product Name --}}
        <div class="form-group">
            <label class="form-label" for="name">Product Name <span class="req">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="e.g. Artisan Gift Hamper"
                value="{{ old('name') }}"
            >
            @error('name')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Category --}}
        <div class="form-group">
            <label class="form-label" for="category_id">Category <span class="req">*</span></label>
            <select
                id="category_id"
                name="category_id"
                class="form-control @error('category_id') is-invalid @enderror"
            >
                <option value="" disabled selected>Select a category…</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Price & Stock side-by-side --}}
        <div class="form-row">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label" for="price">Price (₹) <span class="req">*</span></label>
                <input
                    type="text"
                    id="price"
                    name="price"
                    class="form-control @error('price') is-invalid @enderror"
                    placeholder="0.00"
                    value="{{ old('price') }}"
                >
                @error('price')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom:0">
                <label class="form-label" for="stock">Stock <span class="req">*</span></label>
                <input
                    type="text"
                    id="stock"
                    name="stock"
                    class="form-control @error('stock') is-invalid @enderror"
                    placeholder="0"
                    value="{{ old('stock') }}"
                >
                @error('stock')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Description --}}
        <div class="form-group">
            <label class="form-label" for="description">Description</label>
            <textarea
                id="description"
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Describe the product…"
                rows="4"
            >{{ old('description') }}</textarea>
            @error('description')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-divider"></div>

        {{-- Images --}}
        <div class="form-group">
            <label class="form-label">Product Images</label>
            <div class="file-upload-zone">
                <div class="file-upload-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                </div>
                <p class="file-upload-text">Click or drag images here</p>
                <p class="file-upload-hint">PNG, JPG, WEBP — multiple allowed</p>
                <input type="file" name="images[]" multiple accept="image/*">
            </div>
            @error('images.*')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <button type="submit" class="submit-btn">Save Product</button>
            <a href="{{ route('admin.products.index') }}" class="cancel-link">Cancel</a>
        </div>

    </form>
</div>
@endsection
