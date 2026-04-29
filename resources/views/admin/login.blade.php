<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Hog Tie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&family=Cormorant+Garamond:wght@300;400;500&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<style>
/* =========================================
   HOG TIE — ADMIN LOGIN
   ========================================= */

:root {
    --brown-deep:   #2C1A0E;
    --brown-rich:   #4A2C17;
    --brown-mid:    #7B4A2D;
    --brown-warm:   #A0622A;
    --brown-pale:   #D4AA7D;

    --beige-pale:   #F7F0E6;
    --beige-cream:  #FBF7F1;
    --beige-light:  #EFE4D3;
    --beige-mid:    #DEC9AE;

    --gold:         #B8892E;
    --gold-light:   #D4A843;
    --gold-shimmer: #E8C86A;

    --text-primary:   #1E0F06;
    --text-secondary: #5A3A22;
    --text-muted:     #9A7A5E;

    --font-display: 'Playfair Display', Georgia, serif;
    --font-serif:   'Cormorant Garamond', Georgia, serif;
    --font-body:    'Inter', sans-serif;
}

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html {
    font-size: 15px;
    -webkit-font-smoothing: antialiased;
}

body {
    font-family: var(--font-body);
    background: var(--brown-deep);
    min-height: 100vh;
    display: flex;
}

/* ── LAYOUT ── */
.login-wrap {
    display: flex;
    width: 100%;
    min-height: 100vh;
}

/* ── LEFT PANEL ── */
.login-left {
    flex: 1;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 60px;
    overflow: hidden;
    background: var(--brown-deep);
}

/* Linen texture overlay */
.login-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 70% 60% at 30% 50%, rgba(184,137,46,0.1) 0%, transparent 70%),
        repeating-linear-gradient(0deg,   transparent, transparent 60px, rgba(184,137,46,0.04) 60px, rgba(184,137,46,0.04) 61px),
        repeating-linear-gradient(90deg,  transparent, transparent 60px, rgba(184,137,46,0.04) 60px, rgba(184,137,46,0.04) 61px);
    z-index: 0;
}

.login-left > * { position: relative; z-index: 1; }

/* Brand top */
.left-brand {
    display: flex;
    align-items: baseline;
    gap: 12px;
}

.left-brand-name {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 500;
    color: var(--beige-cream);
    letter-spacing: 0.04em;
}

.left-brand-divider {
    color: var(--gold);
    opacity: 0.5;
    font-size: 1rem;
}

.left-brand-tag {
    font-family: var(--font-serif);
    font-size: 0.75rem;
    font-weight: 300;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--brown-pale);
}

/* Center image area */
.left-visual {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 0;
    position: relative;
}

/* Decorative rings */
.left-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(184,137,46,0.12);
}

.left-ring-1 { width: 360px; height: 360px; }
.left-ring-2 { width: 280px; height: 280px; border-color: rgba(184,137,46,0.08); }
.left-ring-3 { width: 200px; height: 200px; border-color: rgba(184,137,46,0.15); }

.left-monogram {
    font-family: var(--font-display);
    font-size: 7rem;
    font-weight: 400;
    color: var(--gold);
    opacity: 0.15;
    letter-spacing: -4px;
    user-select: none;
    line-height: 1;
}

/* Left image (if you have one) */
.left-img {
    max-width: 260px;
    width: 100%;
    height: auto;
    display: block;
    position: relative;
    z-index: 2;
    border-radius: 4px;
    opacity: 0.88;
}

/* Bottom tagline */
.left-tagline {
    max-width: 340px;
}

.left-tagline-overline {
    display: block;
    font-size: 0.62rem;
    font-weight: 500;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 16px;
}

.left-tagline-rule {
    width: 36px;
    height: 1px;
    background: var(--gold);
    opacity: 0.5;
    margin-bottom: 20px;
}

.left-tagline h1 {
    font-family: var(--font-display);
    font-size: 3rem;
    font-weight: 400;
    color: #fff;
    line-height: 1.1;
    margin-bottom: 18px;
    letter-spacing: 0.01em;
}

.left-tagline h1 em {
    font-style: italic;
    color: var(--gold-shimmer);
}

.left-tagline p {
    font-size: 0.82rem;
    color: rgba(255,255,255,0.35);
    line-height: 1.9;
    font-weight: 300;
    letter-spacing: 0.02em;
}

/* ── RIGHT PANEL ── */
.login-right {
    width: 500px;
    flex-shrink: 0;
    background: var(--beige-cream);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 64px 56px;
    position: relative;
}

/* Gold top accent */
.login-right::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg,
        transparent 0%,
        var(--gold) 20%,
        var(--gold-shimmer) 50%,
        var(--gold) 80%,
        transparent 100%
    );
}

/* Left border accent */
.login-right::after {
    content: '';
    position: absolute;
    left: 0;
    top: 80px;
    bottom: 80px;
    width: 1px;
    background: linear-gradient(to bottom, transparent, rgba(184,137,46,0.3), transparent);
}

.login-form-inner { width: 100%; }

/* Form header */
.form-head {
    margin-bottom: 44px;
}

.form-head-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 28px;
}

.form-head-ornament {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, var(--gold), transparent);
    opacity: 0.4;
}

.form-head-ornament.right {
    background: linear-gradient(90deg, transparent, var(--gold));
}

.form-head-label {
    font-size: 0.6rem;
    font-weight: 600;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--brown-mid);
    white-space: nowrap;
}

.form-head h2 {
    font-family: var(--font-display);
    font-size: 2.4rem;
    font-weight: 400;
    color: var(--brown-deep);
    line-height: 1.15;
    margin-bottom: 12px;
    letter-spacing: 0.01em;
}

.form-head p {
    font-size: 0.82rem;
    color: var(--text-muted);
    font-weight: 300;
    letter-spacing: 0.02em;
    line-height: 1.7;
}

/* Alerts */
.alert-status,
.alert-errors {
    padding: 12px 16px;
    margin-bottom: 28px;
    font-size: 0.78rem;
    line-height: 1.7;
    color: var(--text-secondary);
    border-left: 2px solid var(--gold);
    background: rgba(184,137,46,0.06);
    border-radius: 0 4px 4px 0;
    letter-spacing: 0.01em;
}

/* Field groups */
.field-group {
    margin-bottom: 28px;
    position: relative;
}

.field-group label {
    display: block;
    font-size: 0.62rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 10px;
}

.field-group input[type="email"],
.field-group input[type="password"],
.field-group input[type="text"] {
    width: 100%;
    padding: 13px 0;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(160,98,42,0.25);
    font-size: 0.88rem;
    font-family: var(--font-body);
    color: var(--text-primary);
    font-weight: 400;
    outline: none;
    letter-spacing: 0.02em;
    transition: border-color 0.3s ease;
}

.field-group input::placeholder {
    color: rgba(160,98,42,0.3);
    font-weight: 300;
}

.field-group input:focus {
    border-bottom-color: transparent;
}

/* Animated underline */
.field-group::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 1px;
    background: linear-gradient(90deg, var(--gold), var(--brown-warm));
    transition: width 0.4s ease;
}

.field-group:focus-within::after { width: 100%; }

/* Remember / Forgot */
.login-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}

.remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: var(--text-muted);
    font-weight: 400;
    letter-spacing: 0.02em;
    cursor: pointer;
    user-select: none;
}

.remember-label input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 14px;
    height: 14px;
    border: 1px solid rgba(160,98,42,0.35);
    background: transparent;
    cursor: pointer;
    position: relative;
    flex-shrink: 0;
    transition: border-color 0.2s, background 0.2s;
    border-radius: 2px;
}

.remember-label input[type="checkbox"]:checked {
    border-color: var(--gold);
    background: var(--gold);
}

.remember-label input[type="checkbox"]:checked::after {
    content: '';
    position: absolute;
    left: 3px;
    top: 1px;
    width: 5px;
    height: 8px;
    border: 1.5px solid #fff;
    border-top: none;
    border-left: none;
    transform: rotate(45deg);
}

.forgot-link {
    font-size: 0.72rem;
    color: var(--brown-mid);
    font-weight: 500;
    text-decoration: none;
    letter-spacing: 0.03em;
    border-bottom: 1px solid transparent;
    padding-bottom: 1px;
    transition: border-color 0.2s, color 0.2s;
}

.forgot-link:hover {
    color: var(--brown-deep);
    border-color: var(--brown-deep);
}

/* Submit */
.submit-wrap { margin-top: 40px; }

.login-btn {
    width: 100%;
    padding: 16px;
    background: var(--brown-deep);
    color: var(--beige-pale);
    border: none;
    font-family: var(--font-body);
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: color 0.3s ease;
    border-radius: 2px;
}

.login-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--brown-warm), var(--brown-mid));
    transform: translateX(-100%);
    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}

.login-btn:hover::before { transform: translateX(0); }

.login-btn span {
    position: relative;
    z-index: 1;
}

.login-btn-rule {
    display: block;
    margin-top: 8px;
    height: 1px;
    background: linear-gradient(to right, transparent, var(--gold), transparent);
    opacity: 0.35;
}

/* ── RESPONSIVE ── */
@media (max-width: 960px) {
    .login-left { display: none; }
    .login-right { width: 100%; padding: 48px 32px; }
}

@media (max-width: 480px) {
    .login-right { padding: 40px 24px; }
    .form-head h2 { font-size: 2rem; }
}
</style>

<body>

<div class="login-wrap">

    {{-- ── LEFT PANEL ── --}}
    <div class="login-left">

        {{-- Brand top --}}
        <div class="left-brand">
            <span class="left-brand-name">Hog Tie</span>
            <span class="left-brand-divider">|</span>
            <span class="left-brand-tag">Corporate Gifting</span>
        </div>

        {{-- Visual center --}}
        <div class="left-visual">
            <div class="left-ring left-ring-1"></div>
            <div class="left-ring left-ring-2"></div>
            <div class="left-ring left-ring-3"></div>

            {{-- Use image if you have one, otherwise monogram shows --}}
            @if (file_exists(public_path('images/hg.png')))
                <img src="{{ asset('images/hg.png') }}" class="left-img" alt="Hog Tie">
            @else
                <span class="left-monogram">HT</span>
            @endif
        </div>

        {{-- Bottom tagline --}}
        <div class="left-tagline">
            <span class="left-tagline-overline">Private Access</span>
            <div class="left-tagline-rule"></div>
            <h1>Welcome<br>back to<br><em>excellence.</em></h1>
            <p>Restricted to administrators with full system control.</p>
        </div>

    </div>

    {{-- ── RIGHT PANEL ── --}}
    <div class="login-right">
        <div class="login-form-inner">

            {{-- Header --}}
            <div class="form-head">
                <div class="form-head-brand">
                    <div class="form-head-ornament"></div>
                    <span class="form-head-label">Admin Portal</span>
                    <div class="form-head-ornament right"></div>
                </div>
                <h2>Sign In to<br>Your Account</h2>
                <p>Enter your credentials to access the dashboard.</p>
            </div>

            {{-- Session status --}}
            @if (session('status'))
                <div class="alert-status">{{ session('status') }}</div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert-errors">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Your password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="login-options">
                    <label class="remember-label">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <div class="submit-wrap">
                    <button type="submit" class="login-btn">
                        <span>Sign In</span>
                    </button>
                    <span class="login-btn-rule"></span>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>