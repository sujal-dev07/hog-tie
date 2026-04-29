@extends('user.layouts.app')

@section('content')

<style>
.order-success-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    background: #f8f9fa;
}

.order-card {
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    text-align: center;
    max-width: 500px;
    width: 100%;
}

.success-icon {
    font-size: 60px;
    color: #28a745;
    margin-bottom: 20px;
}

.order-card h2 {
    font-weight: 600;
    margin-bottom: 10px;
}

.order-card p {
    color: #6c757d;
    margin-bottom: 25px;
}

.btn-home {
    background: #000;
    color: #fff;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-home:hover {
    background: #333;
    color: #fff;
}

.btn-orders {
    display: inline-block;
    margin-top: 10px;
    color: #000;
    text-decoration: underline;
}
</style>

<div class="order-success-wrapper">
    <div class="order-card">

        <div class="success-icon">✔</div>

        <h2>Order Placed Successfully</h2>

        <p>
            Thank you for choosing <strong>Hog Tie</strong>.  
            Your order has been placed and payment was successful.
        </p>

        <a href="{{ route('home') }}" class="btn-home">
            Continue Shopping
        </a>

        <br>


    </div>
</div>

@endsection