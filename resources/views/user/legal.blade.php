@extends('user.layouts.app')



@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Lora:ital,wght@0,400;0,500;1,400&display=swap');

  .hl-wrap {
    background: #F5F0E8;
    min-height: 100vh;
    padding: 0 0 4rem;
    font-family: 'Lora', Georgia, serif;
    color: #3A2E22;
  }

  .hl-hero {
    background: #C8A96E;
    padding: 3.5rem 2.5rem 3rem;
    position: relative;
    overflow: hidden;
  }

  .hl-hero::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
  }

  .hl-hero::after {
    content: '';
    position: absolute;
    bottom: -60px; left: 20%;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
  }

  .hl-eyebrow {
    font-family: 'Lora', serif;
    font-style: italic;
    font-size: 13px;
    letter-spacing: 0.12em;
    color: #7A5A30;
    margin: 0 0 0.75rem;
    text-transform: uppercase;
  }

  .hl-hero h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.6rem;
    font-weight: 600;
    color: #2B1F0F;
    margin: 0 0 0.75rem;
    line-height: 1.2;
  }

  .hl-hero-sub {
    font-size: 14px;
    color: #5C4220;
    max-width: 400px;
    line-height: 1.6;
    margin: 0;
  }

  .hl-divider {
    width: 56px;
    height: 2px;
    background: #8B6234;
    margin: 1.25rem 0;
  }

  .hl-body {
    padding: 2.5rem 2rem 0;
    max-width: 760px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }

  .hl-card {
    background: #EDE5D4;
    border: 0.5px solid #C8A96E;
    border-radius: 12px;
    padding: 1.75rem 2rem;
    position: relative;
    transition: background 0.2s;
  }

  .hl-card:hover {
    background: #E6DBCA;
  }

  .hl-card-icon {
    width: 36px;
    height: 36px;
    background: #C8A96E;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
  }

  .hl-card-icon svg {
    width: 18px;
    height: 18px;
    fill: #2B1F0F;
  }

  .hl-card h2 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: #2B1F0F;
    margin: 0 0 0.65rem;
  }

  .hl-card p {
    font-size: 14px;
    line-height: 1.75;
    color: #5A4530;
    margin: 0;
  }

  .hl-card-num {
    position: absolute;
    top: 1.5rem;
    right: 1.75rem;
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 600;
    color: rgba(200,169,110,0.25);
    line-height: 1;
    pointer-events: none;
  }

  .hl-footer {
    max-width: 760px;
    margin: 2rem auto 0;
    padding: 0 2rem;
    font-size: 12px;
    color: #9A7D5A;
    font-style: italic;
    border-top: 0.5px solid #C8A96E;
    padding-top: 1.25rem;
  }
</style>

<div class="hl-wrap">
  <div class="hl-hero">
    <p class="hl-eyebrow">Hog-tie</p>
    <h1>Legal Information</h1>
    <div class="hl-divider"></div>
    <p class="hl-hero-sub">Please read the following policies carefully. By using our services, you agree to all terms outlined below.</p>
  </div>

  <div class="hl-body">

    <div class="hl-card">
      <div class="hl-card-icon">
        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v7h7v9H6z"/></svg>
      </div>
      <div class="hl-card-num">01</div>
      <h2>Terms &amp; Conditions</h2>
      <p>By using the Hog-tie website, you agree to comply with and be bound by the following terms and conditions. All content, services, and products provided through this website are intended for lawful use only.</p>
    </div>

    <div class="hl-card">
      <div class="hl-card-icon">
        <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4a3 3 0 1 1 0 6 3 3 0 0 1 0-6zm0 14c-2.67 0-5-1.33-6.43-3.36C7.17 13.75 9.5 13 12 13s4.83.75 6.43 1.64C16.99 16.67 14.67 19 12 19z"/></svg>
      </div>
      <div class="hl-card-num">02</div>
      <h2>Privacy Policy</h2>
      <p>Hog-tie respects your privacy and is committed to protecting your personal information. Any data collected through contact forms, quote requests, or consultations will only be used for communication and service purposes.</p>
    </div>

    <div class="hl-card">
      <div class="hl-card-icon">
        <svg viewBox="0 0 24 24"><path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11zm-7-8a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
      </div>
      <div class="hl-card-num">03</div>
      <h2>Refund &amp; Cancellation</h2>
      <p>Refunds or cancellations for corporate gift orders depend on the stage of production and customization. Orders that have already been processed or personalized may not be eligible for cancellation.</p>
    </div>

    <div class="hl-card">
      <div class="hl-card-icon">
        <svg viewBox="0 0 24 24"><path d="M12 1a9 9 0 1 0 0 18A9 9 0 0 0 12 1zm1 13H11v-5h2v5zm0-7H11V5h2v2z"/></svg>
      </div>
      <div class="hl-card-num">04</div>
      <h2>Intellectual Property</h2>
      <p>All website content including logos, images, designs, and text are the intellectual property of Hog-tie. Unauthorized use, reproduction, or distribution of website content is strictly prohibited.</p>
    </div>

  </div>

  <div class="hl-footer">
    &copy; Hog-tie. All rights reserved. Last updated 2025.
  </div>
</div>

@endsection
