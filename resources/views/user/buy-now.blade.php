@extends('user.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/user/buy_checkout.css') }}">

<section class="buy-section">

    <div class="buy-container">

        <!-- LEFT IMAGE -->
        <div class="buy-image">
            <img src="{{ asset($product->images->first()->image) }}" alt="{{ $product->name }}">
        </div>

        <!-- RIGHT DETAILS -->
        <div class="buy-details">

            <h2>{{ $product->name }}</h2>

            <div class="price">
                ₹{{ number_format($product->price,2) }}
            </div>

            <p class="description">
                {{ $product->description }}
            </p>

            <form class="payment-card">

                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" id="price" value="{{ $product->price }}">

                <div class="grid-2">

                    <div>
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>

                    <div>
                        <label>Phone</label>
                        <input type="text" name="phone" required>
                    </div>

                </div>

                <div>
                    <label>Address</label>
                    <textarea name="address" rows="3" required></textarea>
                </div>

                <div class="quantity-box">
                    <label>Quantity:</label>

                    <input type="number"
                           id="quantity"
                           value="1"
                           min="1"
                           required>
                </div>

                <div>
                    <label>Total Amount</label>

                    <input type="text"
                           id="total_amount"
                           readonly>
                </div>

                <br>

                <!-- PAYMENT BUTTON -->
                <button type="button" id="pay-btn" class="gold-btn">
                    Proceed to Payment
                </button>

            </form>

        </div>

    </div>

</section>


@endsection