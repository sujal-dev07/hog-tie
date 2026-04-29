@extends('user.layouts.app')
<link rel="stylesheet" href="{{ asset('css/user/buy_checkout.css') }}">

@section('content')

<section class="product-detail">

<div class="product-container">

{{-- LEFT SIDE IMAGES --}}
<div class="product-gallery">

<div class="main-image">
<img id="mainProductImage"
src="{{ asset($product->images->first()->image) }}">
</div>

<div class="thumbnail-images">

@foreach($product->images as $image)

<img src="{{ asset($image->image) }}"
onclick="changeImage(this)">

@endforeach

</div>

</div>


{{-- RIGHT SIDE PRODUCT INFO --}}
<div class="product-info">

<h1>{{ $product->name }}</h1>

<div class="stars">
★★★★★
</div>

<div class="price">
₹{{ $product->price }}
</div>

<p class="description">
{{ $product->description }}
</p>


{{-- QUANTITY --}}
<div class="quantity-box">

<label>Quantity</label>

<input type="number" value="1" min="1">

</div>


{{-- BUTTONS --}}
<div class="product-buttons">

<a href="{{ route('buy.now', $product->id) }}"
class="buy-btn">
Buy Now
</a>

<a href="{{ route('cart.add', $product->id) }}"
class="cart-btn">
Add to Cart
</a>

</div>

</div>

</div>

</section>

@endsection

<script>

function changeImage(element)
{
document.getElementById("mainProductImage").src = element.src;
}

</script>   