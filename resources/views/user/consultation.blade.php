@extends('user.layouts.app')

@section('content')

<section class="luxury-quote-section">

    <div class="luxury-container">

        <!-- LEFT CONTENT -->
        <div class="luxury-left">
            <h1>
                Schedule a <span>Private</span><br>
                Consultation
            </h1>

            <p class="subtitle">
                Connect with our gifting specialists to curate a bespoke
                corporate gifting experience tailored to your needs.
            </p>

            @if(session('success'))
                <div class="success-box">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('consultation.store') }}" method="POST" class="luxury-form">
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
                    <input type="date" name="preferred_date">
                    <input type="time" name="preferred_time">
                </div>

                <select name="consultation_type">
                    <option>Select Consultation Type</option>
                    <option>Virtual Meeting</option>
                    <option>Phone Call</option>
                    <option>In-Person Meeting</option>
                </select>

                <textarea name="message" rows="4" placeholder="Tell us about your gifting requirements..."></textarea>

                <div class="button-group">
                    <button type="submit" class="gold-btn">
                        Book Consultation
                    </button>

                    <a href="{{ route('user.quote') }}" class="outline-btn">
                        Request Quote Instead
                    </a>
                </div>

            </form>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="luxury-right">
             <img src="{{ asset('images/user/quote.png') }}" alt="Luxury Consultation">
        </div>

    </div>

</section>

@endsection