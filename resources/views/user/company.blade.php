@extends('user.layouts.app')
<style>
/* =========================================
   HOG TIE — ABOUT / COMPANY PAGE CSS
   Luxury Brown & Cream — User Frontend
   ========================================= */

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Inter:wght@300;400;500&display=swap');

/* ── Animations ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(28px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

@keyframes lineGrow {
  from { width: 0; }
  to   { width: 60px; }
}

@keyframes shimmerSlide {
  0%   { background-position: -600px 0; }
  100% { background-position: 600px 0; }
}

/* ─────────────────────────────────────────
   HERO SECTION
───────────────────────────────────────── */
.hogco-hero {
  position: relative;
  min-height: 78vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  overflow: hidden;

  /* Rich layered background */
  background-color: #1E0E06;
  background-image:
    radial-gradient(ellipse at 20% 60%, rgba(123, 74, 45, 0.35) 0%, transparent 55%),
    radial-gradient(ellipse at 80% 30%, rgba(184, 137, 46, 0.15) 0%, transparent 50%),
    radial-gradient(ellipse at 50% 100%, rgba(44, 26, 14, 0.6) 0%, transparent 60%);
}

/* Linen grain overlay */
.hogco-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='4' height='4'%3E%3Crect width='4' height='4' fill='transparent'/%3E%3Crect x='0' y='0' width='1' height='1' fill='white' opacity='0.015'/%3E%3Crect x='2' y='2' width='1' height='1' fill='white' opacity='0.015'/%3E%3C/svg%3E");
  pointer-events: none;
  z-index: 1;
}

/* Bottom fade into next section */
.hogco-hero::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 180px;
  background: linear-gradient(to bottom, transparent, #F7F0E6);
  z-index: 2;
}

.hogco-hero-content {
  position: relative;
  z-index: 3;
  max-width: 720px;
  padding: 0 32px;
  animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
}

/* Decorative overline */
.hogco-hero-content::before {
  content: '— CORPORATE GIFTING —';
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.35em;
  text-transform: uppercase;
  color: #B8892E;
  margin-bottom: 24px;
  animation: fadeIn 1s 0.2s ease both;
}

.hogco-hero-content h1 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(3rem, 7vw, 5.5rem);
  font-weight: 500;
  color: #FBF7F1;
  letter-spacing: -0.01em;
  line-height: 1.08;
  margin-bottom: 22px;
}

.hogco-hero-content h1 em {
  font-style: italic;
  font-weight: 400;
  color: #E8C86A;
}

.hogco-hero-content p {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 1.25rem;
  font-weight: 300;
  color: rgba(212, 170, 125, 0.85);
  letter-spacing: 0.04em;
  line-height: 1.7;
  max-width: 520px;
  margin: 0 auto;
  animation: fadeIn 1s 0.4s ease both;
}

/* Scroll indicator */
.hogco-hero-scroll {
  position: absolute;
  bottom: 200px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 3;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  animation: fadeIn 1s 0.8s ease both;
}

.hogco-hero-scroll span {
  font-family: 'Inter', sans-serif;
  font-size: 0.58rem;
  letter-spacing: 0.25em;
  text-transform: uppercase;
  color: rgba(184, 137, 46, 0.5);
}

.hogco-hero-scroll-line {
  width: 1px;
  height: 48px;
  background: linear-gradient(to bottom, #B8892E, transparent);
  animation: fadeUp 1.5s 1s ease infinite alternate;
}

/* ─────────────────────────────────────────
   ABOUT / OUR STORY SECTION
───────────────────────────────────────── */
.hogco-about {
  background: #F7F0E6;
  padding: 100px 0 110px;
  position: relative;
  overflow: hidden;
}

/* Decorative large serif watermark */
.hogco-about::before {
  content: 'Story';
  position: absolute;
  top: 30px;
  right: -20px;
  font-family: 'Playfair Display', serif;
  font-size: 12rem;
  font-weight: 600;
  color: rgba(160, 98, 42, 0.05);
  line-height: 1;
  pointer-events: none;
  user-select: none;
  letter-spacing: -0.02em;
}

.hogco-about-grid {
  max-width: 1140px;
  margin: 0 auto;
  padding: 0 48px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 80px;
  align-items: center;
}

/* Image side */
.hogco-about-image {
  position: relative;
  animation: fadeUp 0.7s 0.1s ease both;
}

.hogco-about-image img {
  width: 100%;
  height: 480px;
  object-fit: cover;
  border-radius: 3px;
  display: block;
  box-shadow:
    0 4px 6px rgba(44, 20, 6, 0.06),
    0 20px 60px rgba(44, 20, 6, 0.18);
}

/* Offset gold frame behind image */
.hogco-about-image::before {
  content: '';
  position: absolute;
  top: 20px;
  left: -20px;
  right: 20px;
  bottom: -20px;
  border: 2px solid rgba(184, 137, 46, 0.3);
  border-radius: 3px;
  z-index: -1;
}

/* Gold corner accent */
.hogco-about-image::after {
  content: '';
  position: absolute;
  bottom: -12px;
  right: -12px;
  width: 80px;
  height: 80px;
  border-right: 3px solid #B8892E;
  border-bottom: 3px solid #B8892E;
  border-radius: 0 0 3px 0;
}

/* Text side */
.hogco-about-text {
  animation: fadeUp 0.7s 0.2s ease both;
}

/* Section label */
.hogco-about-text::before {
  content: 'Our Story';
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 0.6rem;
  font-weight: 500;
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: #B8892E;
  margin-bottom: 16px;
}

.hogco-about-text h2 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(2rem, 3.5vw, 2.8rem);
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.01em;
  line-height: 1.2;
  margin-bottom: 10px;
  position: relative;
}

/* Gold underline on heading */
.hogco-about-text h2::after {
  content: '';
  display: block;
  width: 50px;
  height: 2px;
  background: linear-gradient(90deg, #B8892E, transparent);
  margin-top: 16px;
  animation: lineGrow 0.6s 0.4s ease both;
}

.hogco-about-text p {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 1.12rem;
  font-weight: 400;
  color: #5A3A22;
  line-height: 1.85;
  letter-spacing: 0.02em;
  margin-top: 20px;
}

.hogco-about-text p:first-of-type { margin-top: 28px; }

/* ─────────────────────────────────────────
   MISSION & VISION
───────────────────────────────────────── */
.hogco-mission {
  background: #2C1A0E;
  padding: 90px 0;
  position: relative;
  overflow: hidden;
}

/* Background radial glow */
.hogco-mission::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse at 15% 50%, rgba(123,74,45,0.3) 0%, transparent 55%),
    radial-gradient(ellipse at 85% 50%, rgba(184,137,46,0.12) 0%, transparent 50%);
  pointer-events: none;
}

/* Gold separator lines top & bottom */
.hogco-mission::after {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg,
    transparent 0%, #7B4A2D 15%, #B8892E 40%,
    #E8C86A 50%, #B8892E 60%, #7B4A2D 85%, transparent 100%
  );
}

.hogco-mission-grid {
  max-width: 1000px;
  margin: 0 auto;
  padding: 0 48px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2px;
  position: relative;
  z-index: 1;
}

/* Vertical divider between cards */
.hogco-mission-grid::before {
  content: '';
  position: absolute;
  top: 10%;
  bottom: 10%;
  left: 50%;
  width: 1px;
  background: linear-gradient(to bottom, transparent, rgba(184,137,46,0.3), transparent);
}

.hogco-mission-box {
  padding: 52px 52px;
  animation: fadeUp 0.6s ease both;
}

.hogco-mission-box:nth-child(2) { animation-delay: 0.12s; }

/* Ornament above heading */
.hogco-mission-box::before {
  content: '';
  display: block;
  width: 30px;
  height: 2px;
  background: #B8892E;
  margin-bottom: 20px;
  border-radius: 2px;
}

.hogco-mission-box h3 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1.5rem;
  font-weight: 500;
  color: #FBF7F1;
  letter-spacing: 0.02em;
  margin-bottom: 18px;
  line-height: 1.2;
}

.hogco-mission-box h3 em {
  font-style: italic;
  color: #E8C86A;
}

.hogco-mission-box p {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 1.1rem;
  font-weight: 300;
  color: rgba(212, 170, 125, 0.8);
  line-height: 1.8;
  letter-spacing: 0.03em;
}

/* ─────────────────────────────────────────
   WHY CHOOSE HOG-TIE
───────────────────────────────────────── */
.hogco-values {
  background: #FBF7F1;
  padding: 100px 0 110px;
  position: relative;
  overflow: hidden;
}

/* Subtle background pattern */
.hogco-values::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Ccircle cx='20' cy='20' r='1' fill='%23A0622A' opacity='0.06'/%3E%3C/svg%3E");
  pointer-events: none;
}

.hogco-values-container {
  max-width: 1140px;
  margin: 0 auto;
  padding: 0 48px;
  position: relative;
  z-index: 1;
}

/* Section heading */
.hogco-values-container > h2 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(1.8rem, 3vw, 2.6rem);
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.01em;
  text-align: center;
  margin-bottom: 10px;
  animation: fadeUp 0.6s ease both;
}

/* Centered gold underline */
.hogco-values-container > h2::after {
  content: '';
  display: block;
  width: 50px;
  height: 2px;
  background: linear-gradient(90deg, transparent, #B8892E, transparent);
  margin: 16px auto 0;
  animation: lineGrow 0.6s 0.3s ease both;
}

.hogco-values-container > .section-sub {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.05rem;
  font-weight: 300;
  color: #9A7A5E;
  text-align: center;
  letter-spacing: 0.08em;
  margin-bottom: 64px;
  margin-top: 8px;
}

.hogco-values-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-top: 60px;
}

.hogco-value-card {
  background: #FDF8F2;
  border: 1px solid rgba(160, 98, 42, 0.13);
  border-radius: 10px;
  padding: 36px 28px 32px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 2px 4px rgba(44, 20, 6, 0.04), 0 6px 20px rgba(44, 20, 6, 0.06);
  transition: transform 0.28s ease, box-shadow 0.28s ease;
  animation: fadeUp 0.6s ease both;
}

.hogco-value-card:nth-child(1) { animation-delay: 0.06s; }
.hogco-value-card:nth-child(2) { animation-delay: 0.12s; }
.hogco-value-card:nth-child(3) { animation-delay: 0.18s; }
.hogco-value-card:nth-child(4) { animation-delay: 0.24s; }

/* Top gold bar on hover */
.hogco-value-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, #B8892E, #E8C86A);
  opacity: 0;
  transition: opacity 0.28s ease;
}

/* Corner watermark number */
.hogco-value-card::after {
  content: attr(data-num);
  position: absolute;
  bottom: 12px;
  right: 16px;
  font-family: 'Playfair Display', serif;
  font-size: 3.5rem;
  font-weight: 600;
  color: rgba(160, 98, 42, 0.06);
  line-height: 1;
  pointer-events: none;
  user-select: none;
}

.hogco-value-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 6px rgba(44, 20, 6, 0.06), 0 16px 40px rgba(44, 20, 6, 0.14);
}

.hogco-value-card:hover::before { opacity: 1; }

/* Icon/badge in card */
.hogco-value-icon {
  width: 44px;
  height: 44px;
  background: linear-gradient(135deg, #2C1A0E, #4A2C17);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 20px;
  box-shadow: 0 3px 12px rgba(44, 20, 6, 0.25);
}

.hogco-value-icon svg {
  width: 20px;
  height: 20px;
  stroke: #E8C86A;
  fill: none;
  stroke-width: 1.5;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.hogco-value-card h4 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1.08rem;
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.01em;
  margin-bottom: 10px;
  line-height: 1.25;
}

.hogco-value-card p {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 1rem;
  font-weight: 400;
  color: #7B4A2D;
  line-height: 1.7;
  letter-spacing: 0.02em;
}

/* ─────────────────────────────────────────
   CTA BANNER (bonus section)
───────────────────────────────────────── */
.hogco-cta {
  background: #2C1A0E;
  padding: 80px 48px;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.hogco-cta::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg,
    transparent, #7B4A2D 20%, #B8892E 45%,
    #E8C86A 50%, #B8892E 55%, #7B4A2D 80%, transparent
  );
}

.hogco-cta::after {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(ellipse at 50% 0%, rgba(184,137,46,0.12), transparent 60%);
  pointer-events: none;
}

.hogco-cta-inner {
  position: relative;
  z-index: 1;
  max-width: 620px;
  margin: 0 auto;
}

.hogco-cta-inner p {
  font-family: 'Inter', sans-serif;
  font-size: 0.6rem;
  font-weight: 500;
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: #B8892E;
  margin-bottom: 20px;
}

.hogco-cta-inner h2 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.8rem, 3.5vw, 2.8rem);
  font-weight: 500;
  color: #FBF7F1;
  line-height: 1.2;
  margin-bottom: 32px;
  letter-spacing: 0.01em;
}

.hogco-cta-inner h2 em {
  font-style: italic;
  color: #E8C86A;
}

.hogco-cta-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 15px 38px;
  background: linear-gradient(135deg, #A0622A, #7B4A2D);
  color: #FBF7F1;
  font-family: 'Inter', sans-serif;
  font-size: 0.78rem;
  font-weight: 500;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  text-decoration: none;
  border-radius: 4px;
  box-shadow: 0 3px 0 #1A0D06, 0 6px 24px rgba(44, 20, 6, 0.4);
  transition: background 0.22s ease, transform 0.22s ease, box-shadow 0.22s ease;
  position: relative;
  overflow: hidden;
}

.hogco-cta-btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%;
  height: 100%;
  background: linear-gradient(120deg, transparent, rgba(232,200,106,0.18), transparent);
  transition: left 0.5s ease;
}

.hogco-cta-btn:hover::before { left: 160%; }

.hogco-cta-btn:hover {
  background: linear-gradient(135deg, #7B4A2D, #4A2C17);
  transform: translateY(-2px);
  box-shadow: 0 3px 0 #1A0D06, 0 10px 32px rgba(44, 20, 6, 0.5);
}

.hogco-cta-btn:active {
  transform: translateY(1px);
  box-shadow: 0 1px 0 #1A0D06;
}

/* ─────────────────────────────────────────
   RESPONSIVE
───────────────────────────────────────── */
@media (max-width: 1024px) {
  .hogco-values-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 860px) {
  .hogco-about-grid {
    grid-template-columns: 1fr;
    gap: 48px;
    padding: 0 28px;
  }

  .hogco-about-image img { height: 300px; }

  .hogco-mission-grid {
    grid-template-columns: 1fr;
    padding: 0 28px;
  }

  .hogco-mission-grid::before { display: none; }

  .hogco-mission-box {
    padding: 40px 28px;
    border-bottom: 1px solid rgba(184,137,46,0.15);
  }

  .hogco-mission-box:last-child { border-bottom: none; }

  .hogco-values-container { padding: 0 28px; }
}

@media (max-width: 600px) {
  .hogco-hero { min-height: 90vh; }
  .hogco-hero-content { padding: 0 20px; }

  .hogco-about { padding: 70px 0 80px; }
  .hogco-about-grid { padding: 0 20px; gap: 36px; }

  .hogco-values-grid { grid-template-columns: 1fr; gap: 16px; }
  .hogco-values-container { padding: 0 20px; }

  .hogco-cta { padding: 60px 20px; }
}

</style>

@section('content')

{{-- ── HERO ── --}}
<section class="hogco-hero">
    <div class="hogco-hero-content">
        <h1>About <em>Hog&#8209;tie</em></h1>
        <p>Premium corporate gifting designed to create memorable business experiences.</p>
    </div>

    <div class="hogco-hero-scroll">
        <span>Scroll</span>
        <div class="hogco-hero-scroll-line"></div>
    </div>
</section>


{{-- ── OUR STORY ── --}}
<section class="hogco-about">
    <div class="hogco-about-grid">

        <div class="hogco-about-image">
            <img src="{{ asset('images/compney.jpg') }}" alt="Hog-tie curated gift hampers">
        </div>

        <div class="hogco-about-text">
            <h2>Our Story</h2>

            <p>
                Hog&#8209;tie was created to redefine corporate gifting by combining
                premium products, elegant presentation, and personalized
                experiences. We believe that a thoughtful gift can strengthen
                professional relationships and leave lasting impressions.
            </p>

            <p>
                Our curated hampers are designed for companies that want to
                celebrate employees, appreciate clients, and build meaningful
                business connections.
            </p>
        </div>

    </div>
</section>


{{-- ── MISSION & VISION ── --}}
<section class="hogco-mission">
    <div class="hogco-mission-grid">

        <div class="hogco-mission-box">
            <h3>Our <em>Mission</em></h3>
            <p>
                To provide premium corporate gifting solutions that help
                organisations express appreciation and strengthen relationships
                that last well beyond a single occasion.
            </p>
        </div>

        <div class="hogco-mission-box">
            <h3>Our <em>Vision</em></h3>
            <p>
                To become a trusted corporate gifting brand known for quality,
                creativity, and exceptional service across every industry
                and celebration.
            </p>
        </div>

    </div>
</section>


{{-- ── WHY CHOOSE HOG-TIE ── --}}
<section class="hogco-values">
    <div class="hogco-values-container">

        <h2>Why Choose Hog&#8209;tie</h2>

        <div class="hogco-values-grid">

            <div class="hogco-value-card" data-num="01">
                <div class="hogco-value-icon">
                    {{-- Star / premium --}}
                    <svg viewBox="0 0 24 24">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <h4>Premium Products</h4>
                <p>Carefully selected gourmet and luxury items chosen for quality and lasting impression.</p>
            </div>

            <div class="hogco-value-card" data-num="02">
                <div class="hogco-value-icon">
                    {{-- Tag / personalisation --}}
                    <svg viewBox="0 0 24 24">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                        <line x1="7" y1="7" x2="7.01" y2="7"/>
                    </svg>
                </div>
                <h4>Personalisation</h4>
                <p>Custom branding and personalised packaging that speaks directly to each recipient.</p>
            </div>

            <div class="hogco-value-card" data-num="03">
                <div class="hogco-value-icon">
                    {{-- Gift / presentation --}}
                    <svg viewBox="0 0 24 24">
                        <polyline points="20 12 20 22 4 22 4 12"/>
                        <rect x="2" y="7" width="20" height="5"/>
                        <line x1="12" y1="22" x2="12" y2="7"/>
                        <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
                        <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                    </svg>
                </div>
                <h4>Elegant Presentation</h4>
                <p>Luxury packaging that creates a genuine unboxing moment and lasting impressions.</p>
            </div>

            <div class="hogco-value-card" data-num="04">
                <div class="hogco-value-icon">
                    {{-- Truck / delivery --}}
                    <svg viewBox="0 0 24 24">
                        <rect x="1" y="3" width="15" height="13"/>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                        <circle cx="5.5" cy="18.5" r="2.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5"/>
                    </svg>
                </div>
                <h4>Reliable Delivery</h4>
                <p>Fast and secure shipping for corporate orders, handled with care from dispatch to door.</p>
            </div>

        </div>
    </div>
</section>


{{-- ── CTA BANNER ── --}}
<section class="hogco-cta">
    <div class="hogco-cta-inner">
        <p>Ready to get started?</p>
        <h2>Let's craft something <em>unforgettable</em></h2>
        <a href="{{ route('collection') }}" class="hogco-cta-btn">
            Explore Gift Collections
        </a>
    </div>
</section>



@endsection
