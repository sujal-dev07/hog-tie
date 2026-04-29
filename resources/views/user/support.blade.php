@extends('user.layouts.app')
@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Lora:ital,wght@0,400;0,500;1,400&display=swap');

  .hs-wrap {
    background: #F5F0E8;
    min-height: 100vh;
    font-family: 'Lora', Georgia, serif;
    color: #3A2E22;
    padding-bottom: 4rem;
  }

  .hs-hero {
    background: #C8A96E;
    padding: 3.5rem 2.5rem 3rem;
    position: relative;
    overflow: hidden;
  }
  .hs-hero::before {
    content: '';
    position: absolute;
    top: -50px; right: -50px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
  }
  .hs-hero::after {
    content: '';
    position: absolute;
    bottom: -70px; left: 30%;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
  }

  .hs-eyebrow {
    font-family: 'Lora', serif;
    font-style: italic;
    font-size: 13px;
    letter-spacing: 0.12em;
    color: #7A5A30;
    text-transform: uppercase;
    margin: 0 0 0.75rem;
  }

  .hs-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2.6rem;
    font-weight: 600;
    color: #2B1F0F;
    margin: 0 0 0.75rem;
    line-height: 1.2;
  }

  .hs-divider {
    width: 56px;
    height: 2px;
    background: #8B6234;
    margin: 1.25rem 0;
  }

  .hs-hero-sub {
    font-size: 14px;
    color: #5C4220;
    max-width: 440px;
    line-height: 1.7;
    margin: 0;
  }

  .hs-body {
    max-width: 780px;
    margin: 0 auto;
    padding: 2.5rem 2rem 0;
  }

  /* Search bar */
  .hs-search-wrap {
    background: #EDE5D4;
    border: 0.5px solid #C8A96E;
    border-radius: 12px;
    padding: 1.5rem 1.75rem;
    margin-bottom: 2rem;
    display: flex;
    gap: 10px;
    align-items: center;
  }

  .hs-search-wrap svg {
    width: 18px; height: 18px;
    fill: #8B6234;
    flex-shrink: 0;
  }

  .hs-search-wrap input {
    background: transparent;
    border: none;
    outline: none;
    font-family: 'Lora', serif;
    font-size: 14px;
    color: #3A2E22;
    width: 100%;
  }
  .hs-search-wrap input::placeholder { color: #9A7D5A; }

  /* Section label */
  .hs-section-label {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem;
    font-weight: 600;
    color: #2B1F0F;
    margin: 0 0 1rem;
  }

  /* Contact cards row */
  .hs-contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
  }

  .hs-contact-card {
    background: #C8A96E;
    border-radius: 12px;
    padding: 1.5rem 1.25rem;
    text-align: center;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
    text-decoration: none;
    display: block;
  }
  .hs-contact-card:hover {
    background: #B8954E;
    transform: translateY(-2px);
  }

  .hs-contact-card .cc-icon {
    width: 40px; height: 40px;
    background: rgba(43,31,15,0.15);
    border-radius: 50%;
    margin: 0 auto 0.75rem;
    display: flex; align-items: center; justify-content: center;
  }
  .hs-contact-card .cc-icon svg { width: 18px; height: 18px; fill: #2B1F0F; }
  .hs-contact-card .cc-label {
    font-family: 'Playfair Display', serif;
    font-size: 0.95rem;
    font-weight: 600;
    color: #2B1F0F;
    margin: 0 0 4px;
  }
  .hs-contact-card .cc-sub {
    font-size: 12px;
    color: #5C4220;
    margin: 0;
    font-style: italic;
  }

  /* FAQ */
  .hs-faq-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 2rem;
  }

  .hs-faq-item {
    background: #EDE5D4;
    border: 0.5px solid #C8A96E;
    border-radius: 10px;
    overflow: hidden;
  }

  .hs-faq-q {
    width: 100%;
    background: none;
    border: none;
    padding: 1.1rem 1.5rem;
    text-align: left;
    font-family: 'Lora', serif;
    font-size: 14px;
    font-weight: 500;
    color: #2B1F0F;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
  }
  .hs-faq-q:hover { background: #E6DBCA; }

  .hs-faq-arrow {
    width: 18px; height: 18px;
    fill: #8B6234;
    flex-shrink: 0;
    transition: transform 0.25s;
  }
  .hs-faq-item.open .hs-faq-arrow { transform: rotate(180deg); }

  .hs-faq-a {
    display: none;
    padding: 0 1.5rem 1.1rem;
    font-size: 13px;
    color: #5A4530;
    line-height: 1.75;
  }
  .hs-faq-item.open .hs-faq-a { display: block; }

  /* Send a message */
  .hs-form-card {
    background: #EDE5D4;
    border: 0.5px solid #C8A96E;
    border-radius: 12px;
    padding: 1.75rem 2rem;
    margin-bottom: 2rem;
  }

  .hs-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .hs-form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .hs-form-group label {
    font-size: 12px;
    color: #8B6234;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-style: italic;
  }

  .hs-form-group input,
  .hs-form-group select,
  .hs-form-group textarea {
    background: #F5F0E8;
    border: 0.5px solid #C8A96E;
    border-radius: 8px;
    padding: 0.6rem 0.85rem;
    font-family: 'Lora', serif;
    font-size: 13px;
    color: #3A2E22;
    outline: none;
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.2s;
  }
  .hs-form-group input:focus,
  .hs-form-group select:focus,
  .hs-form-group textarea:focus { border-color: #8B6234; }
  .hs-form-group textarea { resize: vertical; min-height: 90px; }

  .hs-submit-btn {
    background: #8B6234;
    color: #F5F0E8;
    border: none;
    border-radius: 8px;
    padding: 0.75rem 2rem;
    font-family: 'Playfair Display', serif;
    font-size: 0.95rem;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
    margin-top: 0.5rem;
  }
  .hs-submit-btn:hover { background: #7A5228; transform: translateY(-1px); }
  .hs-submit-btn:active { transform: scale(0.98); }

  .hs-footer {
    max-width: 780px;
    margin: 2rem auto 0;
    padding: 1.25rem 2rem 0;
    font-size: 12px;
    color: #9A7D5A;
    font-style: italic;
    border-top: 0.5px solid #C8A96E;
  }
</style>

<div class="hs-wrap">

  <div class="hs-hero">
    <p class="hs-eyebrow">Hog-tie</p>
    <h1>Support Centre</h1>
    <div class="hs-divider"></div>
    <p class="hs-hero-sub">We're here to help. Browse common questions, reach out to our team, or send us a message directly.</p>
  </div>

  <div class="hs-body">

    <!-- Search -->
    <div class="hs-search-wrap">
      <svg viewBox="0 0 24 24"><path d="M21 19.5l-4.05-4.05A7.5 7.5 0 1 0 15.45 17L19.5 21l1.5-1.5zm-13-3a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/></svg>
      <input type="text" placeholder="Search for help topics, orders, returns…" />
    </div>

    <!-- Contact Options -->
    <p class="hs-section-label">Get in touch</p>
    <div class="hs-contact-grid">
      <a class="hs-contact-card" href="#">
        <div class="cc-icon">
          <svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
        </div>
        <p class="cc-label">Email Us</p>
        <p class="cc-sub">hogtie@gmail.com</p>
      </a>
      <a class="hs-contact-card" href="#">
        <div class="cc-icon">
          <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.21 2.2z"/></svg>
        </div>
        <p class="cc-label">Call Us</p>
        <p class="cc-sub">9313404843</p>
        <p class="cc-sub">Mon – Fri, 9am–6pm</p>
      </a>
      
      <a class="hs-contact-card" href="#">
        <div class="cc-icon">
          <svg viewBox="0 0 24 24"><path d="M17.5 3A3.5 3.5 0 0 1 21 6.5c0 4.77-5.08 8.44-9 10.5-3.92-2.06-9-5.73-9-10.5A3.5 3.5 0 0 1 6.5 3c1.18 0 2.24.6 2.9 1.5L12 7l2.6-2.5A3.46 3.46 0 0 1 17.5 3z"/></svg>
        </div>
        <p class="cc-label">WhatsApp</p>
        <p class="cc-sub">Quick queries</p>
      </a>
    </div>

    <!-- FAQ -->
    <p class="hs-section-label">Frequently asked questions</p>
    <div class="hs-faq-list" id="faqList">

      <div class="hs-faq-item">
        <button class="hs-faq-q" onclick="toggleFaq(this)">
          How do I track my corporate gift order?
          <svg class="hs-faq-arrow" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="hs-faq-a">Once your order is dispatched, you'll receive a tracking link via email. You can also log in to your account and visit the "My Orders" section to view live status updates.</div>
      </div>

      <div class="hs-faq-item">
        <button class="hs-faq-q" onclick="toggleFaq(this)">
          Can I customise products with our company logo?
          <svg class="hs-faq-arrow" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="hs-faq-a">Yes — we specialise in branded corporate gifting. Upload your logo during the order process or contact our team for guidance on file formats and placement options.</div>
      </div>

      <div class="hs-faq-item">
        <button class="hs-faq-q" onclick="toggleFaq(this)">
          What is the minimum order quantity for bulk orders?
          <svg class="hs-faq-arrow" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="hs-faq-a">Minimum order quantities vary by product. Most items have a minimum of 25 units for customised orders. Please get in touch for a tailored quote on large-scale requirements.</div>
      </div>

      <div class="hs-faq-item">
        <button class="hs-faq-q" onclick="toggleFaq(this)">
          What is your returns and cancellation policy?
          <svg class="hs-faq-arrow" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="hs-faq-a">Cancellations are accepted before production begins. Personalised or processed orders may not be eligible for return. Please review our Refund & Cancellation policy for full details.</div>
      </div>

      <div class="hs-faq-item">
        <button class="hs-faq-q" onclick="toggleFaq(this)">
          How long does delivery take?
          <svg class="hs-faq-arrow" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="hs-faq-a">Standard delivery takes 5–7 business days. Express options are available at checkout. Custom or branded orders may require additional production lead time of 3–5 days.</div>
      </div>

    </div>

    

  <div class="hs-footer">
    &copy; Hog-tie. All rights reserved. Support available Mon–Fri, 9am–6pm.
  </div>

</div>


<script>
  function toggleFaq(btn) {
    const item = btn.closest('.hs-faq-item');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.hs-faq-item').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  }
</script>

@endsection