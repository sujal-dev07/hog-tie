@extends('user.layouts.app')
<link rel="stylesheet" href="{{ asset('css/user/cz.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">  


@section('content')

<section class="luxury-hero"
    style="background-image: url('{{ asset('images/hero-cz.png') }}');">

    <div class="hero-content">

        <h1>Customized Gifts</h1>

        <p class="subtitle">
            Get in touch with our team of experts
        </p>

        <p class="contact">
            customizationsales@hog-tie.com<br>
            INDIA Corporate: +91 56 546 4915
        </p>

        <a href="#contact-section" class="hero-btn">ENQUIRE NOW</a>

    </div>

</section>

<section class="corporate-section">

    <div class="container">

        <!-- TITLE -->
        <div class="corporate-title">
            <h2>Corporate Gifts</h2>

            <p>
               As a premium brand for corporate gifting and luxury hampers, Hog-tie
redefines the art of thoughtful gifting. Each gift from Hog-tie reflects
quality craftsmanship, elegant packaging, and a commitment to creating
memorable experiences for clients, employees, and business partners.
            </p>
        </div>


        <!-- CONTENT -->
        <div class="corporate-content">

            <!-- LEFT IMAGE -->
            <div class="corporate-image">
                <img src="{{ asset('images/1.avif') }}" alt="Corporate Gifts">
            </div>


            <!-- RIGHT TEXT -->
            <div class="corporate-text">

                <h3>
                    Customisation<br>
                    Options
                </h3>

                <p>
                    Our extensive range of luxurious gift collections are fully 
                    customisable and suitable for any personal or corporate occasion. 
                    Preview our collection through the catalog link provided below.
                </p>

               <a href="{{ asset('pdfs/1.pdf') }}" download class="download-btn">
    DOWNLOAD
</a>

            </div>

        </div>

    </div>

</section>
<section class="bespoke-packaging">
    <div class="container">

        <h2 class="section-title">Bespoke Packaging</h2>

        <div class="packaging-grid">

            <div class="packaging-card">
                <img src="{{ asset('images/user/cz/bently.jpeg') }}" alt="Branded Wooden Packaging">
                <p>Branded Wooden Packaging</p>
            </div>

            <div class="packaging-card">
                <img src="{{ asset('images/user/cz/armani.jpeg') }}" alt="Fully Customised Sleeve">
                <p>Fully Customised Sleeve</p>
            </div>

            <div class="packaging-card">
                <img src="{{ asset('images/user/cz/green-box.png') }}" alt="Bespoke Design Packaging">
                <p>Bespoke Design Packaging</p>
            </div>
                 
             <div class="packaging-card">
                <img src="{{ asset('images/user/cz/cho.jpeg') }}" alt="Branded Wooden Packaging">
                <p>Branded Bands & Bespoke Ribbons</p>
            </div>

            <div class="packaging-card">
                <img src="{{ asset('images/user/cz/dates.jpeg') }}" alt="Fully Customised Sleeve">
                <p>Bespoke Greeting Cards & Ribbon & Engraving Options</p>
            </div>

            <div class="packaging-card">
                <img src="{{ asset('images/user/cz/box.png') }}" alt="Bespoke Design Packaging">
                <p>Branded Carton Packaging</p>
            </div>

        </div>

    </div>
</section>



<section class="expert-advice">

    <div class="container expert-container">

        <div class="expert-image">
            <img src="{{ asset('images/user/cz/expert.png') }}" alt="Expert Advice">
        </div>

        <div class="expert-content">
            <h2>Expert Advice</h2>

            <p>
                Get in touch with our team of experts to create a bespoke gift
                box according to your personalised requirements. Choose from
                a range of premium gift boxes, date varieties and fillings for
                all your corporate requirements.
            </p>

        </div>

    </div>

</section>

<section id="contact-section" class="contact-section">

    <div class="container contact-container">

        <!-- LEFT : FORM -->
        <div class="contact-form">

            <h2>Contact Us</h2>

            <form action="#" method="POST">
                @csrf

                <label>Full Name *</label>
                <input type="text" name="name" required>

                <label>Contact Phone Number *</label>
                <input type="text" name="phone" required>

                <label>E-mail *</label>
                <input type="email" name="email" required>

                <label>How can we help? *</label>
                <textarea name="message" rows="4"></textarea>

                <button type="submit">SUBMIT</button>

            </form>

        </div>


        <!-- RIGHT : CONTACT INFO -->
        <div class="contact-info">

            <h2>Sales</h2>
            <p class="email"> customizationsales@hog-tie.com<br>
            

            <h3>Contact Person:</h3>
            <p> INDIA Corporate: +91 56 546 4915<br>
           

        </div>

    </div>

</section>


@endsection