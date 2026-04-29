@extends('user.layouts.app')

@section('content')
<section class="engraving-hero"
    style="background-image: url('{{ asset('images/user/logo-hero.png') }}');">
</section>

<section class="popular-products">
    <div class="container">

        <h2 class="section-title">Popular Engraving Products</h2>

        <div class="products-grid">

            <div class="product-card">
                <img src="{{ asset('images/user/pens.png') }}" alt="Executive Pens">
                <p>Executive Pens</p>
            </div>

            <div class="product-card">
                <img src="{{ asset('images/user/bottle.png') }}" alt="Stainless Steel Bottles">
                <p>Stainless Steel Bottles</p>
            </div>

            <div class="product-card">
                <img src="{{ asset('images/user/wallet.png') }}" alt="Leather Wallets">
                <p>Leather Wallets</p>
            </div>

            <div class="product-card">
                <img src="{{ asset('images/user/box.png') }}" alt="Wooden Gift Boxes">
                <p>Wooden Gift Boxes</p>
            </div>

        </div>

    </div>
</section>

<section class="engraving-section">
    <div class="container">

        <h2 class="engraving-title">Our Engraving Process</h2>

        <div class="engraving-steps">

            {{-- Step 1 --}}
            <div class="step-card">
                <img src="{{ asset('images/step1.jpg') }}" alt="">
                <p>Step 1: Send Your Logo</p>
            </div>

            {{-- Step 2 --}}
            <div class="step-card">
                <img src="{{ asset('images/step2.jpg') }}" alt="">
                <p>Step 2: Approve Your Preview</p>
            </div>

            {{-- Step 3 --}}
            <div class="step-card">
                <img src="{{ asset('images/step3.jpg') }}" alt="">
                <p>Step 3: Precision Engraving</p>
            </div>

            {{-- Step 4 --}}
            <div class="step-card">
                <img src="{{ asset('images/step4.jpg') }}" alt="">
                <p>Step 4: Delivery On-Time</p>
            </div>

        </div>

    </div>
</section>

@endsection