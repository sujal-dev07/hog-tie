@extends('user.layouts.app')

@section('content')

<section class="luxury-quote-section">

    <div class="luxury-container">

        <!-- LEFT CONTENT -->
        <div class="luxury-left">
            <h1>
                Request a <span>Custom Gift</span><br>
                Quote
            </h1>

            <p class="subtitle">
                Curated luxury & sustainable corporate gifting solutions
                designed to impress and inspire.
            </p>

            @if(session('success'))
                <div class="success-box">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('quote.store') }}" method="POST" class="luxury-form">
                @csrf

                <div class="grid-2">
                    <input type="text" name="name" placeholder="Full Name">
                    <input type="text" name="company" placeholder="Company Name">
                </div>

                <div class="grid-2">
                    <input type="email" name="email" placeholder="Work Email">
                    <input type="text" name="phone" placeholder="Phone Number">
                </div>

                <div class="grid-2">
                    <select name="purpose">
                        <option>Gift Purpose</option>
                        <option>Employee Appreciation</option>
                        <option>Client Gifting</option>
                        <option>Event Giveaways</option>
                        <option>Festive Gifting</option>
                    </select>

                    <select name="quantity">
                        <option>Estimated Quantity</option>
                        <option>50 - 100</option>
                        <option>100 - 500</option>
                        <option>500+</option>
                    </select>
                </div>

                <textarea name="message" rows="4" placeholder="Tell us about your ideal gift..."></textarea>

                <div class="button-group">
                    <button type="submit" class="gold-btn">
                        Submit Request
                    </button>

                    <a href="{{ route('user.consultation') }}" class="outline-btn">
                        Schedule Consultation
                    </a>
                </div>

            </form>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="luxury-right">
            <img src="{{ asset('images/user/quote.png') }}" alt="Luxury Corporate Gift">
        </div>

    </div>

</section>

@endsection