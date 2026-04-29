@extends('user.layouts.app')

@section('content')

<section class="luxury-hero"
    style="background-image: url('{{ asset('images/user/hero.png') }}');">
   <a href="{{ route('collection') }}" class="luxury-btn">
    Get Started
</a>
</section>


<section class="feature-strip">
    <div class="feature-container">

        <div class="feature-box">
            <img src="{{ asset('images/user/icons/milestone.svg') }}" alt="">
            <h4>Employee Milestones</h4>
            <p>Celebrating achievements with meaningful gifts.</p>
        </div>

        <div class="feature-box">
            <img src="{{ asset('images/user/icons/work.svg') }}" alt="">
            <h4>Work Anniversaries</h4>
            <p>Marking your journey with a gift.</p>
        </div>

        <div class="feature-box">
            <img src="{{ asset('images/user/icons/holiday.svg') }}" alt="">
            <h4>Holiday Celebrations</h4>
            <p>Creative seasonal gifting experiences.</p>
        </div>

        <div class="feature-box">
            <img src="{{ asset('images/user/icons/team.svg') }}" alt="">
            <h4>Team Recognition</h4>
            <p>Boosting appreciation and morale.</p>
        </div>

    </div>
</section>


<section class="trusted-strip">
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



{{-- PRODUCTS SECTION --}}
<section class="products-section">

    <div class="products-container">

        <h2 class="section-title">
            Exceptional Gifts <span>for</span> Your Team
        </h2>

        <p class="section-subtitle">
            Show Appreciation with Luxurious, Personalized Gifts for Employees & Staff
        </p>

        <div class="products-grid">

            @foreach($products as $product)
            <div class="luxury-card">

                <div class="card-image">
    @if($product->images->count())
        <img src="{{ asset($product->images->first()->image) }}">
    @else
        <img src="{{ asset('images/no-image.png') }}">
    @endif
</div>

                <div class="card-content">
                    <h3 class="product-title">{{ $product->name }}</h3>

                    <div class="stars">★★★★★</div>

                    <div class="card-bottom">
                        <span class="price">₹{{ $product->price }}</span>
   <a href="{{ route('product.show', $product->id) }}" class="quote-btn">
View Product
</a>
                    </div>
                </div>

            </div>
            @endforeach

        </div>

    </div>
    <div class="explore-center">
    <a href="{{ route('collection') }}" class="explore-btn">
        Explore Collection
    </a>
</div>
                    
</section>


{{-- CUSTOMIZATION SECTION --}}
<section class="customization-section">

    <div class="customization-container">

        <div class="customization-text">
            <h2>Personalize Your Corporate Gifts</h2>

            <p>
                At Hog-tie, every gift can be tailored to represent your brand.
                From custom packaging to branded messages, we help companies
                create memorable gifting experiences for employees and clients.
            </p>

            <div class="customization-points">

                <div class="point">
                    <span class="icon">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#b6865a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<path d="M20.59 13.41L11 22H2v-9l9.59-9.59a2 2 0 012.82 0l6.18 6.18a2 2 0 010 2.82z"/>
<line x1="7" y1="7" x2="7.01" y2="7"/>
</svg>
</span> 
                    <div>
                        <h4>Company Logo Branding</h4>
                        <p>Add your company logo on gift boxes and packaging.</p>
                    </div>
                </div>

                <div class="point">
                   <span class="icon">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#b6865a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<rect x="3" y="5" width="18" height="14" rx="2"/>
<polyline points="3 7 12 13 21 7"/>
</svg>
</span>
                    <div>
                        <h4>Personalized Messages</h4>
                        <p>Include custom appreciation notes for employees.</p>
                    </div>
                </div>

                <div class="point">
                    <span class="icon">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#b6865a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<circle cx="13.5" cy="6.5" r=".5"/>
<circle cx="17.5" cy="10.5" r=".5"/>
<circle cx="8.5" cy="7.5" r=".5"/>
<circle cx="6.5" cy="12.5" r=".5"/>
<path d="M12 22a10 10 0 100-20 10 10 0 000 20z"/>
</svg>
</span>
                    <div>
                        <h4>Custom Packaging</h4>
                        <p>Elegant packaging designed to match your brand identity.</p>
                    </div>
                </div>

                <div class="point">
                   <span class="icon">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#b6865a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
<polyline points="7.5 4.21 12 6.81 16.5 4.21"/>
<polyline points="7.5 19.79 7.5 14.6 3 12"/>
<polyline points="21 12 16.5 14.6 16.5 19.79"/>
</svg>
</span>
                    <div>
                        <h4>Bulk Corporate Orders</h4>
                        <p>Flexible customization options for large corporate gifting.</p>
                    </div>
                </div>

            </div>

            <a href="{{ route('user.gourmet') }}" class="custom-btn">
                Start Customizing
            </a>
        </div>


        <div class="customization-image">
            <img src="{{ asset('images/user/cz.png') }}" alt="Customization">
        </div>

    </div>

</section>

        {{-- CTA AREA (INSIDE SAME SECTION) --}}
        <div class="cta-section">

            <p class="cta-top">
                Make Moments Memorable with Custom Gifts Tailored for Your Team
            </p>

           <div class="cta-features">

<div class="feature">

<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<rect x="3" y="8" width="18" height="13" rx="2"/>
<path d="M12 8V5M8 5h8"/>
</svg>
</div>

<div>
<h4>High-Quality Products</h4>
<p>to Show Your Appreciation</p>
</div>

</div>


<div class="feature">

<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<path d="M20.59 13.41L11 22H2v-9L11.59 3.41a2 2 0 0 1 2.82 0l6.18 6.18a2 2 0 0 1 0 2.82z"/>
<circle cx="7" cy="7" r="1"/>
</svg>
</div>

<div>
<h4>Branded with Your</h4>
<p>Company Logo</p>
</div>

</div>


<div class="feature">

<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
</svg>
</div>

<div>
<h4>Flexible Pricing for</h4>
<p>Bulk Orders & Custom Budgets</p>
</div>

</div>


<div class="feature">

<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<rect x="1" y="3" width="15" height="13"/>
<path d="M16 8h4l3 3v5h-7z"/>
<circle cx="5.5" cy="18.5" r="2.5"/>
<circle cx="18.5" cy="18.5" r="2.5"/>
</svg>
</div>

<div>
<h4>Fast, Global Shipping</h4>
<p>to Wherever You Need</p>
</div>

</div>

</div>


            <h2 class="cta-heading">
                Ready to Reward and Inspire Your Employees?
            </h2>

            <div class="cta-buttons">
              <a href="{{ route('user.quote') }}" class="btn primary">
    Request a Quote
</a>
                <a href="{{ route('user.consultation') }}" class="btn secondary">Schedule a Consultation</a>
            </div>


            <div class="cta-footer">

                <div class="footer-links">
                    <a href="{{ route('company') }}" >Company</a>
                    <a href="#">Contact</a>
                    <a href="{{ route('support')}}">Support</a>
                    <a href="{{ route('legal') }}" >Legal</a>
                </div>

                <div class="copyright">
                    © 2026 Hog-tie. All Rights Reserved.
                </div>

                <div class="socials">

    <!-- Facebook -->
    <a href="#" class="social-icon" aria-label="Facebook">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
            <path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12z"/>
        </svg>
    </a>

    <!-- X (Twitter) -->
    <a href="#" class="social-icon" aria-label="X">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.53 3H21l-7.19 8.21L22 21h-6.91l-5.4-6.58L3.5 21H0l7.65-8.74L0 3h7.09l4.88 6.01L17.53 3zm-2.42 15h1.91L6.79 4H4.75l10.36 14z"/>
        </svg>
    </a>

    <!-- LinkedIn -->
    <a href="#" class="social-icon" aria-label="LinkedIn">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
            <path d="M4.98 3.5C4.98 4.88 3.87 6 2.49 6 1.11 6 0 4.88 0 3.5 0 2.12 1.11 1 2.49 1 3.87 1 4.98 2.12 4.98 3.5zM0 8h5v16H0V8zm7.5 0h4.79v2.19h.07c.67-1.27 2.31-2.6 4.75-2.6 5.08 0 6.02 3.34 6.02 7.68V24h-5v-7.45c0-1.78-.03-4.08-2.49-4.08-2.49 0-2.87 1.94-2.87 3.95V24h-5V8z"/>
        </svg>
    </a>

</div>

            </div>

        </div>

    </div>
</section>

@endsection