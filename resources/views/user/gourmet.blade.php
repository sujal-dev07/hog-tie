@extends('user.layouts.app')
<link rel="stylesheet" href="{{ asset('css/user/gr.css') }}">



@section('content')

<section class="gourmet-section">

    <div class="container">

        <!-- TOP IMAGE -->
        <div class="gourmet-image">
            <img src="{{ asset('images/user/gourmet/123.avif') }}" alt="Gourmet Foods">
        </div>

        <!-- TEXT CONTENT -->
        <div class="gourmet-content">

            <h2>Gourmet Foods</h2>

            <p>
                Thanks to the relationships formed over high culinary standards,
                Hog-tie produces and sources some of the finest foods from around the globe.
            </p>

        </div>

    </div>

</section>

<section class="products-section">
<div class="container">
<div class="product-grid">

@foreach($products as $product)

<div class="product-card">

    <div class="product-img">
        @if($product->images->count())
            <img src="{{ asset($product->images->first()->image) }}" alt="{{ $product->name }}">
        @else
            <img src="{{ asset('images/no-image.png') }}" alt="No Image">
        @endif
    </div>

    <div class="product-info">

        <h3>{{ $product->name }}</h3>

        <p class="price">
            ₹{{ number_format($product->price,2) }}
        </p>

        <a href="{{ route('product.show',$product->id) }}" class="view-btn">
            View Details
        </a>

    </div>

</div>

@endforeach

</div>
</section>


<section class="health-section">

    <div class="health-container">

        <h2>Improve Your Health &amp; Wellbeing</h2>

        <p>
            Treat yourself to a rich assortment of Hog-tie gourmet products – carefully
            curated and beautifully presented to deliver premium taste and quality.
            Add a touch of natural ingredients and flavorful condiments to your meals
            for a delightful culinary experience. Our selection enhances the flavor
            of your dishes and becomes a perfect addition to your dining table.
        </p>

        <p>
            Hog-tie honey and gourmet products are sourced with care to bring you
            natural goodness and exceptional taste. Start your day with a spoon of
            honey or enjoy it with toast and fresh fruits. Our premium selections
            are rich in nutrients and crafted to complement a healthy lifestyle.
        </p>

    </div>

</section>
@endsection
