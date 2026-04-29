@extends('user.layouts.app')
<link rel="stylesheet" href="{{ asset('css/user/collection.css') }}">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    </head>
@section('content')

<section class="trusted-strip">
    <div class="filter-bar">

    <form method="GET" action="{{ route('collection') }}">

        <!-- SEARCH -->
        <input type="text" name="search" placeholder="Search products..."
               value="{{ request('search') }}">

        <!-- CATEGORY -->
        <select name="category">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <!-- PRICE SORT -->
        <select name="price">
            <option value="">Sort by Price</option>
            <option value="low" {{ request('price')=='low'?'selected':'' }}>
                Low to High
            </option>
            <option value="high" {{ request('price')=='high'?'selected':'' }}>
                High to Low
            </option>
        </select>

        <button type="submit">Filter</button>

    </form>

</div>
    <div class="trusted-container">

        <p class="trusted-text">
            Trusted by 500+ Companies to Deliver Memorable Gifts
        </p>

        <div class="trusted-logos">
            <img src="{{ asset('images/user/icons/amazon.svg') }}" alt="">
            <img src="{{ asset('images/user/icons/google.svg') }}" alt="">
            <img src="{{ asset('images/user/icons/slack.svg') }}" alt="">
            <img src="{{ asset('images/user/icons/yahoo.svg') }}" alt="">
            <img src="{{ asset('images/user/icons/microsoft.svg') }}" alt="">
        </div>

    </div>
</section>


<section class="products-section">

    <div class="products-grid">

        @foreach($products as $product)
            <div class="product-card">

                <div class="product-image">
                    @if($product->images->count())
                        <img src="{{ asset($product->images->first()->image) }}" 
                             alt="{{ $product->name }}">
                    @else
                        <img src="{{ asset('images/no-image.png') }}">
                    @endif
                </div>

                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p class="price">₹{{ number_format($product->price, 2) }}</p>

                   <a href="{{ route('product.show', $product->id) }}" class="quick-btn">
    Quick View
</a>
                </div>

            </div>
        @endforeach

    </div>
   @if ($products->hasPages())
<div class="custom-pagination">

    {{-- Previous --}}
    @if ($products->onFirstPage())
        <span class="disabled">«</span>
    @else
        <a href="{{ $products->previousPageUrl() }}">«</a>
    @endif

    {{-- Page Numbers --}}
    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
        @if ($page == $products->currentPage())
            <span class="active">{{ $page }}</span>
        @else
            <a href="{{ $url }}">{{ $page }}</a>
        @endif
    @endforeach

    {{-- Next --}}
    @if ($products->hasMorePages())
        <a href="{{ $products->nextPageUrl() }}">»</a>
    @else
        <span class="disabled">»</span>
    @endif

</div>
@endif

</section>


@endsection