@extends('user.layouts.app')
@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Raleway:wght@300;400;500;600&display=swap');

    :root {
        --gold: #c9a227;
        --gold-light: #e2bc52;
        --gold-pale: #f5ead0;
        --gold-dark: #9a7a1a;
        --ivory: #faf7f2;
        --charcoal: #1e1c18;
        --mid: #5a5347;
        --border: rgba(201,162,39,0.2);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    .reg-wrap {
        min-height: 100vh;
        display: flex;
        font-family: 'Raleway', sans-serif;
        background: var(--charcoal);
    }

    /* ── Left panel ── */
    .reg-left {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 60px;
        overflow: hidden;
        background: var(--charcoal);
    }

    .reg-left::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 60% at 30% 40%, rgba(201,162,39,0.12) 0%, transparent 70%),
            repeating-linear-gradient(
                0deg,
                transparent,
                transparent 60px,
                rgba(201,162,39,0.04) 60px,
                rgba(201,162,39,0.04) 61px
            ),
            repeating-linear-gradient(
                90deg,
                transparent,
                transparent 60px,
                rgba(201,162,39,0.04) 60px,
                rgba(201,162,39,0.04) 61px
            );
    }

    .reg-monogram {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 340px;
        height: 340px;
        border: 1px solid rgba(201,162,39,0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.6;
    }

    .reg-monogram::before {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(201,162,39,0.1);
        border-radius: 50%;
    }

    .reg-monogram-text {
        font-family: 'Cormorant Garamond', serif;
        font-size: 100px;
        font-weight: 300;
        color: var(--gold);
        line-height: 1;
        opacity: 0.5;
        letter-spacing: -4px;
    }

    .reg-tagline {
        position: relative;
        z-index: 2;
    }

    .reg-tagline .overline {
        display: block;
        font-size: 11px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 16px;
        font-weight: 500;
    }

    .reg-tagline h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 52px;
        font-weight: 300;
        color: #fff;
        line-height: 1.1;
        margin-bottom: 20px;
    }

    .reg-tagline h1 em {
        font-style: italic;
        color: var(--gold-light);
    }

    .reg-tagline p {
        font-size: 13px;
        color: rgba(255,255,255,0.4);
        line-height: 1.8;
        max-width: 300px;
        font-weight: 300;
        letter-spacing: 0.3px;
    }

    .reg-divider-left {
        width: 40px;
        height: 1px;
        background: var(--gold);
        margin-bottom: 24px;
        opacity: 0.6;
    }

    /* ── Right panel ── */
    .reg-right {
        width: 480px;
        background: var(--ivory);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 52px;
        flex-shrink: 0;
        position: relative;
    }

    .reg-right::before {
        content: '';
        position: absolute;
        left: 0;
        top: 80px;
        bottom: 80px;
        width: 1px;
        background: linear-gradient(to bottom, transparent, var(--gold), transparent);
        opacity: 0.3;
    }

    .reg-form-inner {
        width: 100%;
    }

    .reg-form-header {
        margin-bottom: 40px;
    }

    .reg-form-header .brand-line {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 28px;
    }

    .brand-ornament {
        width: 28px;
        height: 1px;
        background: var(--gold);
    }

    .brand-label {
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold-dark);
        font-weight: 600;
    }

    .reg-form-header h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 38px;
        font-weight: 400;
        color: var(--charcoal);
        line-height: 1.15;
        margin-bottom: 10px;
    }

    .reg-form-header p {
        font-size: 13px;
        color: var(--mid);
        font-weight: 300;
        letter-spacing: 0.2px;
        line-height: 1.7;
    }

    /* ── Field groups ── */
    .field-group {
        margin-bottom: 20px;
        position: relative;
    }

    .field-group label {
        display: block;
        font-size: 10px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--mid);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .field-group input[type="email"],
    .field-group input[type="password"],
    .field-group input[type="text"] {
        width: 100%;
        padding: 14px 0;
        background: transparent;
        border: none;
        border-bottom: 1px solid rgba(90,83,71,0.2);
        font-size: 14px;
        font-family: 'Raleway', sans-serif;
        color: var(--charcoal);
        font-weight: 400;
        transition: border-color 0.3s ease;
        outline: none;
        letter-spacing: 0.3px;
    }

    .field-group input::placeholder {
        color: rgba(90,83,71,0.3);
        font-weight: 300;
    }

    .field-group input:focus {
        border-bottom-color: var(--gold);
    }

    .field-group::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--gold);
        transition: width 0.4s ease;
    }

    .field-group:focus-within::after {
        width: 100%;
    }

    /* ── Remember / Forgot row ── */
    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 6px;
        margin-bottom: 4px;
    }

    .remember-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: var(--mid);
        font-weight: 400;
        letter-spacing: 0.3px;
        cursor: pointer;
        user-select: none;
    }

    .remember-label input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 14px;
        height: 14px;
        border: 1px solid rgba(90,83,71,0.35);
        background: transparent;
        cursor: pointer;
        position: relative;
        flex-shrink: 0;
        transition: border-color 0.2s;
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
        border: 1.5px solid var(--ivory);
        border-top: none;
        border-left: none;
        transform: rotate(45deg);
    }

    .forgot-link {
        font-size: 11px;
        color: var(--gold-dark);
        font-weight: 500;
        text-decoration: none;
        letter-spacing: 0.3px;
        border-bottom: 1px solid transparent;
        padding-bottom: 1px;
        transition: border-color 0.2s;
    }

    .forgot-link:hover {
        border-color: var(--gold-dark);
    }

    /* ── Submit ── */
    .reg-submit-wrap {
        margin-top: 36px;
    }

    .reg-btn {
        width: 100%;
        padding: 17px;
        background: var(--charcoal);
        color: var(--gold-pale);
        border: none;
        font-family: 'Raleway', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .reg-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--gold);
        transform: translateX(-100%);
        transition: transform 0.4s ease;
    }

    .reg-btn:hover::before {
        transform: translateX(0);
    }

    .reg-btn span {
        position: relative;
        z-index: 1;
    }

    .reg-btn:hover span {
        color: var(--charcoal);
    }

    .reg-btn-border {
        display: block;
        margin-top: 8px;
        height: 1px;
        background: linear-gradient(to right, transparent, var(--gold), transparent);
        opacity: 0.4;
    }

    /* ── Footer link ── */
    .reg-footer-link {
        margin-top: 28px;
        text-align: center;
        font-size: 12px;
        color: var(--mid);
        letter-spacing: 0.3px;
    }

    .reg-footer-link a {
        color: var(--gold-dark);
        font-weight: 600;
        text-decoration: none;
        letter-spacing: 0.5px;
        border-bottom: 1px solid transparent;
        padding-bottom: 1px;
        transition: border-color 0.2s;
    }

    .reg-footer-link a:hover {
        border-color: var(--gold-dark);
    }

    /* ── Error / session status ── */
    .reg-error-list {
        background: rgba(201,162,39,0.07);
        border-left: 2px solid var(--gold);
        padding: 12px 16px;
        margin-bottom: 28px;
        font-size: 12px;
        color: var(--mid);
        line-height: 1.7;
    }

    .reg-session-status {
        background: rgba(201,162,39,0.07);
        border-left: 2px solid var(--gold);
        padding: 12px 16px;
        margin-bottom: 28px;
        font-size: 12px;
        color: var(--mid);
        letter-spacing: 0.2px;
    }

    /* ── Responsive ── */
    @media (max-width: 900px) {
        .reg-left { display: none; }
        .reg-right { width: 100%; padding: 48px 32px; }
    }

    @media (max-width: 480px) {
        .reg-right { padding: 40px 24px; }
    }
</style>

<div class="reg-wrap">

    {{-- Left decorative panel --}}
    <div class="reg-left">
        <div class="reg-monogram">
            <span class="reg-monogram-text">HG</span>
        </div>
        <div class="reg-tagline">
            <span class="overline">Hog-Tie Gifting Solutions</span>
            <div class="reg-divider-left"></div>
            <h1>Welcome<br>back to<br><em>excellence.</em></h1>
            <p>Exceptional corporate gifting, curated for those who set the standard.</p>
        </div>
    </div>

    {{-- Right form panel --}}
    <div class="reg-right">
        <div class="reg-form-inner">

            <div class="reg-form-header">
                <div class="brand-line">
                    <div class="brand-ornament"></div>
                    <span class="brand-label">Hog-Tie Gifting</span>
                    <div class="brand-ornament"></div>
                </div>
                <h2>Sign In to<br>Your Account</h2>
                <p>Please enter your credentials to continue.</p>
            </div>

            @if (session('status'))
                <div class="reg-session-status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="reg-error-list">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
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

                <div class="reg-submit-wrap">
                    <button type="submit" class="reg-btn">
                        <span>Sign In</span>
                    </button>
                    <span class="reg-btn-border"></span>
                </div>

            </form>

            @if (Route::has('register'))
                <div class="reg-footer-link">
                    Don't have an account?&nbsp;
                    <a href="{{ route('register') }}">Create one</a>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection