@extends('user.layouts.app')
<link rel="stylesheet" href="{{ asset('css/user/buy_checkout.css') }}">
@section('content')

<section class="cart-section">

<div class="cart-container">

<h2 class="cart-title">Your Cart</h2>

@if($cart && count($cart) > 0)

@php $grandTotal = 0; @endphp

@foreach($cart as $id => $item)

@php
$total = $item['price'] * $item['quantity'];
$grandTotal += $total;
@endphp

<div class="cart-item">

<div class="cart-product">
<img src="{{ asset($item['image'] ?? 'images/no-image.png') }}" class="cart-img">

<div class="cart-info">
<h4>{{ $item['name'] }}</h4>
<p class="cart-price">₹{{ $item['price'] }}</p>
</div>

</div>

<div class="cart-qty">

<a href="{{ route('cart.decrease',$id) }}" class="qty-btn">-</a>

<span>{{ $item['quantity'] }}</span>

<a href="{{ route('cart.increase',$id) }}" class="qty-btn">+</a>

</div>

<div class="cart-total">

₹{{ $total }}

</div>

<div>

<a href="{{ route('cart.remove',$id) }}" class="remove-btn">
Remove
</a>

</div>

</div>

@endforeach

<div class="cart-summary">

<h3>Total: ₹{{ $grandTotal }}</h3>

<button type="button" id="pay-btn" class="gold-btn">
                    Proceed to Payment
                </button>


</div>

@else

<p>Your cart is empty</p>

@endif

</div>

</section>


<!-- RAZORPAY SCRIPT -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

@php
$total = 0;

foreach($cart as $item){
    $total += $item['price'] * $item['quantity'];
}
@endphp



<script>
document.getElementById('pay-btn').onclick = function(e){

    var options = {

        key: "{{ env('RAZORPAY_KEY') }}",

        amount: "{{ $total * 100 }}", // paise

        currency: "INR",

        name: "Hog-Tie",

        description: "Order Payment",

        handler: function (response){

            console.log(response);

            alert("Payment Successful!");

            window.location.href = "/orders";
        },

        prefill: {
            name: "{{ auth()->user()->name ?? 'Guest' }}",
            email: "{{ auth()->user()->email ?? '' }}"
        },

        theme: {
            color: "#000"
        }
    };

    var rzp = new Razorpay(options);
    rzp.open();

    e.preventDefault();
}
</script>
@endsection