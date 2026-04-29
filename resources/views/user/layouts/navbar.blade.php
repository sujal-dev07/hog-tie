<header class="navbar">
    <div class="nav-container">

       <div class="logo">
     <a href="{{ route('home') }}" class="logo-text"> Hog-Tie GIFTING</a>
        </div>
        <nav class="nav-links">
            <a href="{{ route('collection') }}">GIFT COLLECTION</a>
            <a href="{{ route('user.customization') }}">CUSTOMIZATION</a>
            <a href="{{ route('user.gourmet') }}">GOURMET PRODUCTS</a>
        </nav>

       <div class="nav-right">

    <div class="contact-info">
        <span>+91 9313404843</span>
        <span>contact@hog-tie.com</span>
    </div>

    <a href="{{ route('user.quote') }}"class="quote-btn">Request a Quote</a>
      
    <div class="cart-wrapper">
    <a href="{{ route('cart.index') }}" class="cart-icon">

        <svg xmlns="http://www.w3.org/2000/svg" 
             width="24" height="24" viewBox="0 0 24 24" 
             fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L23 6H6"></path>
        </svg>

        <span class="cart-count">
            {{ session('cart') ? count(session('cart')) : 0 }}
        </span>

    </a>
</div>
    <div class="profile-wrapper">

    <button type="button" class="profile-icon" onclick="toggleProfileMenu()">
        <svg xmlns="http://www.w3.org/2000/svg" 
             width="22" height="22" viewBox="0 0 24 24" 
             fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 20c0-4 4-6 8-6s8 2 8 6"></path>
        </svg>
    </button>

    <div class="profile-dropdown" id="profileDropdown">

        @auth

            <div class="account-header">
                <h4>Hello, {{ auth()->user()->name }}</h4>
                <p>{{ auth()->user()->email }}</p>
            </div>

           

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>

        @else

            <div class="guest-box">
                <h4>Welcome to Hog-Tie</h4>
                <p>Access your account & manage your luxury gifting.</p>

                <a href="{{ route('login') }}" class="gold-btn full-btn">
                    Sign In
                </a>

                <a href="{{ route('register') }}" class="outline-btn full-btn">
                    Create Account
                </a>
            </div>

        @endauth

    </div>

</div>

</div>

</header>