@extends('user.layouts.app')

@section('content')
<form id="razorpay-form" action="{{ route('payment.success') }}" method="POST">
    @csrf
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_order_id" value="{{ $razorpay_order_id }}">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
</form>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    "key": "{{ $key }}",
    "amount": "{{ $amount * 100 }}",
    "currency": "INR",
    "order_id": "{{ $razorpay_order_id }}",
    "handler": function (response){
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_signature').value = response.razorpay_signature;
        document.getElementById('razorpay-form').submit();
    }
};

var rzp = new Razorpay(options);
rzp.open();
</script>

@endsection