<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'Hog Tie') }}</title>

   
</head>
<style>
/* =========================================
   HOG TIE — LUXURY CORPORATE GIFTING ADMIN
   Brown & Beige / Refined Editorial Theme
   ========================================= */

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Cormorant+Garamond:wght@300;400;500&family=Inter:wght@300;400;500&display=swap');

/* ── CSS Variables ── */
:root {
  --brown-deep:    #2C1A0E;
  --brown-rich:    #4A2C17;
  --brown-mid:     #7B4A2D;
  --brown-warm:    #A0622A;
  --brown-light:   #C8945A;
  --brown-pale:    #D4AA7D;

  --beige-dark:    #C9B49A;
  --beige-mid:     #DEC9AE;
  --beige-light:   #EFE4D3;
  --beige-pale:    #F7F0E6;
  --beige-cream:   #FBF7F1;

  --gold:          #B8892E;
  --gold-light:    #D4A843;
  --gold-shimmer:  #E8C86A;

  --text-primary:  #1E0F06;
  --text-secondary:#5A3A22;
  --text-muted:    #9A7A5E;
  --text-light:    #C8A882;

  --border-subtle: rgba(160, 98, 42, 0.15);
  --border-mid:    rgba(160, 98, 42, 0.3);
  --border-strong: rgba(160, 98, 42, 0.5);

  --shadow-xs:  0 1px 3px rgba(44, 26, 14, 0.08);
  --shadow-sm:  0 2px 8px rgba(44, 26, 14, 0.12);
  --shadow-md:  0 6px 24px rgba(44, 26, 14, 0.16);
  --shadow-lg:  0 16px 48px rgba(44, 26, 14, 0.22);

  --sidebar-width: 220px;
  --navbar-height: 62px;

  --font-display: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
  --font-body:    'Inter', sans-serif;
  --font-serif:   'Cormorant Garamond', Georgia, serif;

  --radius-sm: 4px;
  --radius-md: 8px;
  --radius-lg: 14px;

  --transition: 0.22s ease;
}

/* ── Reset & Base ── */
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
  background-color: var(--beige-pale);
  color: var(--text-primary);
  min-height: 100vh;
  /* Subtle linen texture via CSS */
  background-image:
    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='4' height='4'%3E%3Crect width='4' height='4' fill='%23F7F0E6'/%3E%3Crect x='0' y='0' width='1' height='1' fill='%23F0E8D8' opacity='0.6'/%3E%3Crect x='2' y='2' width='1' height='1' fill='%23F0E8D8' opacity='0.6'/%3E%3C/svg%3E");
}

/* ── TOP NAVBAR ── */
.top-navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: var(--navbar-height);
  z-index: 100;

  background: var(--brown-deep);
  border-bottom: 1px solid rgba(184, 137, 46, 0.25);

  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 28px 0 32px;

  /* Subtle gold sheen across the top */
  box-shadow: 0 1px 0 rgba(212, 168, 67, 0.2), var(--shadow-sm);
}

.top-navbar::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg,
    transparent 0%,
    var(--gold) 20%,
    var(--gold-shimmer) 50%,
    var(--gold) 80%,
    transparent 100%
  );
}

/* Nav Left */
.nav-left {
  display: flex;
  align-items: baseline;
  gap: 14px;
}

.brand {
  font-family: var(--font-display);
  font-size: 1.55rem;
  font-weight: 500;
  letter-spacing: 0.04em;
  color: var(--beige-cream);
  line-height: 1;
}

.divider {
  color: var(--gold);
  font-weight: 300;
  font-size: 1.1rem;
  opacity: 0.6;
}

.tagline {
  font-family: var(--font-serif);
  font-size: 0.78rem;
  font-weight: 300;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--brown-pale);
}

/* Nav Right */
.nav-right {
  display: flex;
  align-items: center;
  gap: 14px;
}

.search-box {
  background: rgba(255,255,255, 0.06);
  border: 1px solid rgba(200, 168, 130, 0.2);
  border-radius: 30px;
  padding: 7px 18px;
  font-family: var(--font-body);
  font-size: 0.82rem;
  font-weight: 300;
  color: var(--beige-light);
  width: 210px;
  outline: none;
  transition: border-color var(--transition), background var(--transition), width var(--transition);
}

.search-box::placeholder {
  color: rgba(200, 168, 130, 0.45);
  letter-spacing: 0.04em;
}

.search-box:focus {
  width: 260px;
  border-color: rgba(212, 168, 67, 0.45);
  background: rgba(255,255,255, 0.09);
}

.icon-circle {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 1px solid rgba(200, 168, 130, 0.22);
  background: rgba(255,255,255, 0.05);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background var(--transition), border-color var(--transition), transform var(--transition);
  position: relative;
}

.icon-circle svg {
  width: 16px;
  height: 16px;
  stroke: var(--brown-pale);
  stroke-width: 1.5;
  transition: stroke var(--transition);
}

.icon-circle:hover {
  background: rgba(184, 137, 46, 0.18);
  border-color: var(--gold);
  transform: translateY(-1px);
}

.icon-circle:hover svg {
  stroke: var(--gold-shimmer);
}

/* ── LAYOUT ── */
.admin-container {
  display: flex;
  min-height: 100vh;
  padding-top: var(--navbar-height);
}

/* ── SIDEBAR ── */
.sidebar {
  position: fixed;
  top: var(--navbar-height);
  left: 0;
  bottom: 0;
  width: var(--sidebar-width);
  z-index: 50;

  background: var(--brown-rich);
  border-right: 1px solid rgba(160, 98, 42, 0.3);
  overflow-y: auto;
  overflow-x: hidden;

  padding: 32px 0 40px;

  /* Vertical grain/depth */
  background-image: linear-gradient(
    180deg,
    rgba(255,255,255, 0.025) 0%,
    transparent 60%,
    rgba(0,0,0,0.12) 100%
  );
}

.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(160,98,42,0.3); border-radius: 2px; }

/* Ornamental label */
.sidebar::before {
  content: 'NAVIGATION';
  display: block;
  font-family: var(--font-body);
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.22em;
  color: rgba(200, 148, 90, 0.4);
  padding: 0 24px 20px;
}

.sidebar ul {
  list-style: none;
}

.sidebar ul li {
  position: relative;
}

.sidebar ul li a {
  display: flex;
  align-items: center;
  padding: 11px 24px 11px 24px;
  font-family: var(--font-body);
  font-size: 0.82rem;
  font-weight: 400;
  letter-spacing: 0.05em;
  color: var(--beige-dark);
  text-decoration: none;
  transition: color var(--transition), background var(--transition), padding-left var(--transition);
  border-left: 2px solid transparent;
  position: relative;
  overflow: hidden;
}

.sidebar ul li a::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 0;
  background: linear-gradient(90deg, rgba(184,137,46,0.12), transparent);
  transition: width var(--transition);
}

.sidebar ul li a:hover {
  color: var(--beige-cream);
  border-left-color: var(--gold);
  padding-left: 28px;
}

.sidebar ul li a:hover::before {
  width: 100%;
}

.sidebar ul li a.active,
.sidebar ul li a[aria-current="page"] {
  color: var(--gold-shimmer);
  border-left-color: var(--gold);
  background: rgba(184,137,46,0.1);
  font-weight: 500;
}

/* Separator lines between groups */
.sidebar ul li:nth-child(3)::after {
  content: '';
  display: block;
  height: 1px;
  margin: 10px 24px;
  background: linear-gradient(90deg, var(--border-mid), transparent);
}

/* ── MAIN CONTENT ── */
.main-content {
  margin-left: var(--sidebar-width);
  flex: 1;
  padding: 36px 40px;
  min-height: calc(100vh - var(--navbar-height));
}

/* ── CARDS (utility class for child views) ── */
.card {
  background: var(--beige-cream);
  border: 1px solid var(--border-subtle);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-sm);
  padding: 28px 32px;
  transition: box-shadow var(--transition);
}

.card:hover {
  box-shadow: var(--shadow-md);
}

.card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--border-subtle);
}

.card-title {
  font-family: var(--font-display);
  font-size: 1.2rem;
  font-weight: 500;
  color: var(--brown-deep);
  letter-spacing: 0.01em;
}

/* ── PAGE HEADING ── */
.page-title {
  font-family: var(--font-display);
  font-size: 2rem;
  font-weight: 500;
  color: var(--brown-deep);
  letter-spacing: 0.02em;
  margin-bottom: 6px;
  line-height: 1.2;
}

.page-subtitle {
  font-family: var(--font-serif);
  font-size: 0.95rem;
  font-weight: 300;
  color: var(--text-muted);
  letter-spacing: 0.08em;
}

.page-header {
  margin-bottom: 36px;
  padding-bottom: 24px;
  border-bottom: 1px solid var(--border-subtle);
  position: relative;
}

.page-header::after {
  content: '';
  position: absolute;
  bottom: -1px;
  left: 0;
  width: 60px;
  height: 2px;
  background: linear-gradient(90deg, var(--gold), transparent);
  border-radius: 2px;
}

/* ── STAT TILES ── */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
  gap: 20px;
  margin-bottom: 32px;
}

.stat-tile {
  background: var(--beige-cream);
  border: 1px solid var(--border-subtle);
  border-radius: var(--radius-md);
  padding: 22px 24px;
  position: relative;
  overflow: hidden;
  box-shadow: var(--shadow-xs);
  transition: box-shadow var(--transition), transform var(--transition);
}

.stat-tile::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--gold), var(--brown-warm));
  opacity: 0;
  transition: opacity var(--transition);
}

.stat-tile:hover {
  box-shadow: var(--shadow-md);
  transform: translateY(-2px);
}

.stat-tile:hover::before { opacity: 1; }

.stat-label {
  font-size: 0.68rem;
  font-weight: 500;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 10px;
}

.stat-value {
  font-family: var(--font-display);
  font-size: 1.9rem;
  font-weight: 500;
  color: var(--brown-deep);
  line-height: 1;
}

.stat-change {
  font-size: 0.75rem;
  color: var(--gold);
  margin-top: 6px;
  font-weight: 400;
}

/* ── TABLES ── */
.table-wrapper {
  overflow-x: auto;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-subtle);
  background: var(--beige-cream);
}

table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.84rem;
}

thead th {
  font-family: var(--font-body);
  font-size: 0.65rem;
  font-weight: 500;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--text-muted);
  padding: 14px 20px;
  background: var(--beige-light);
  border-bottom: 1px solid var(--border-mid);
  text-align: left;
  white-space: nowrap;
}

tbody tr {
  border-bottom: 1px solid var(--border-subtle);
  transition: background var(--transition);
}

tbody tr:last-child { border-bottom: none; }

tbody tr:hover { background: var(--beige-pale); }

tbody td {
  padding: 13px 20px;
  color: var(--text-secondary);
  vertical-align: middle;
  line-height: 1.4;
}

/* ── BUTTONS ── */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 22px;
  border: none;
  border-radius: var(--radius-sm);
  font-family: var(--font-body);
  font-size: 0.8rem;
  font-weight: 500;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  cursor: pointer;
  text-decoration: none;
  transition: all var(--transition);
  outline: none;
}

.btn-primary {
  background: linear-gradient(135deg, var(--brown-warm), var(--brown-mid));
  color: var(--beige-cream);
  box-shadow: 0 2px 10px rgba(122, 74, 45, 0.35);
}

.btn-primary:hover {
  background: linear-gradient(135deg, var(--brown-mid), var(--brown-rich));
  box-shadow: 0 4px 18px rgba(122, 74, 45, 0.45);
  transform: translateY(-1px);
}

.btn-secondary {
  background: transparent;
  color: var(--brown-warm);
  border: 1px solid var(--brown-warm);
}

.btn-secondary:hover {
  background: rgba(160, 98, 42, 0.08);
  border-color: var(--brown-mid);
  color: var(--brown-mid);
}

.btn-gold {
  background: linear-gradient(135deg, var(--gold), var(--gold-light));
  color: var(--brown-deep);
  box-shadow: 0 2px 10px rgba(184, 137, 46, 0.35);
}

.btn-gold:hover {
  box-shadow: 0 4px 18px rgba(184, 137, 46, 0.5);
  transform: translateY(-1px);
}

/* ── BADGES / STATUS ── */
.badge {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 0.68rem;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
}

.badge-pending  { background: rgba(200, 148, 90, 0.15); color: var(--brown-warm); border: 1px solid rgba(200,148,90,0.3); }
.badge-complete { background: rgba(90, 130, 80, 0.12); color: #4A7A40; border: 1px solid rgba(90,130,80,0.25); }
.badge-cancelled { background: rgba(160, 60, 60, 0.1); color: #8B3030; border: 1px solid rgba(160,60,60,0.2); }
.badge-new      { background: rgba(184,137,46,0.12); color: var(--gold); border: 1px solid rgba(184,137,46,0.25); }

/* ── FORM INPUTS ── */
.form-group {
  margin-bottom: 22px;
}

.form-label {
  display: block;
  font-size: 0.7rem;
  font-weight: 500;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 7px;
}

.form-control {
  width: 100%;
  background: var(--beige-cream);
  border: 1px solid var(--border-mid);
  border-radius: var(--radius-sm);
  padding: 10px 14px;
  font-family: var(--font-body);
  font-size: 0.88rem;
  color: var(--text-primary);
  outline: none;
  transition: border-color var(--transition), box-shadow var(--transition);
}

.form-control::placeholder { color: var(--text-light); }

.form-control:focus {
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(184,137,46,0.12);
}

/* ── DIVIDERS ── */
.ornament-divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 28px 0;
  color: var(--brown-pale);
  font-size: 0.7rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
}

.ornament-divider::before,
.ornament-divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border-mid), transparent);
}

/* ── SCROLLBAR (global) ── */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: var(--beige-pale); }
::-webkit-scrollbar-thumb {
  background: var(--beige-dark);
  border-radius: 3px;
}
::-webkit-scrollbar-thumb:hover { background: var(--brown-pale); }

/* ── RESPONSIVE ── */
@media (max-width: 900px) {
  :root { --sidebar-width: 64px; }

  .sidebar::before { display: none; }

  .sidebar ul li a {
    padding: 14px;
    justify-content: center;
    font-size: 0;
    border-left: none;
    border-bottom: 2px solid transparent;
  }

  .sidebar ul li a:hover { padding-left: 14px; }

  .main-content { padding: 24px 20px; }
}

@media (max-width: 600px) {
  .top-navbar { padding: 0 16px; }
  .search-box { width: 140px; }
  .search-box:focus { width: 170px; }
  .tagline { display: none; }
}
/* =========================================
   HOG TIE — PROFILE POPUP
   Add this to your admin.css or <style> block
   ========================================= */

/* ── Profile trigger button ── */
.profile-trigger {
  position: relative;
  cursor: pointer;
}

.icon-circle {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 1px solid rgba(200, 168, 130, 0.22);
  background: rgba(255,255,255, 0.05);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.22s ease, border-color 0.22s ease, transform 0.22s ease;
  position: relative;
  user-select: none;
}

.icon-circle svg {
  width: 16px;
  height: 16px;
  stroke: #D4AA7D;
  stroke-width: 1.5;
  fill: none;
  transition: stroke 0.22s ease;
  pointer-events: none;
}

.icon-circle:hover,
.icon-circle.active {
  background: rgba(184, 137, 46, 0.18);
  border-color: #B8892E;
  transform: translateY(-1px);
}

.icon-circle:hover svg,
.icon-circle.active svg {
  stroke: #E8C86A;
}

/* Active indicator dot */
.icon-circle::after {
  content: '';
  position: absolute;
  bottom: 1px;
  right: 1px;
  width: 8px;
  height: 8px;
  background: #B8892E;
  border-radius: 50%;
  border: 2px solid #2C1A0E;
  opacity: 0;
  transform: scale(0);
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.icon-circle.active::after {
  opacity: 1;
  transform: scale(1);
}

/* ── Popup card ── */
@keyframes popupIn {
  from {
    opacity: 0;
    transform: translateY(-8px) scale(0.97);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes popupOut {
  from {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
  to {
    opacity: 0;
    transform: translateY(-8px) scale(0.97);
  }
}

.profile-popup {
  position: absolute;
  top: calc(100% + 14px);
  right: 0;
  width: 280px;
  background: #FDF8F2;
  border: 1px solid rgba(90, 52, 22, 0.14);
  border-radius: 14px;
  box-shadow:
    0 4px 6px rgba(44, 20, 6, 0.06),
    0 16px 48px rgba(44, 20, 6, 0.18);
  overflow: hidden;
  z-index: 200;

  /* Hidden by default */
  display: none;
  transform-origin: top right;
}

.profile-popup.open {
  display: block;
  animation: popupIn 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
}

.profile-popup.closing {
  display: block;
  animation: popupOut 0.16s ease both;
}

/* Gold top bar */
.profile-popup::before {
  content: '';
  display: block;
  height: 3px;
  background: linear-gradient(90deg,
    #2C1A0E 0%,
    #7B4A2D 25%,
    #B8892E 50%,
    #E8C86A 70%,
    #B8892E 85%,
    #4A2C17 100%
  );
}

/* Arrow pointer */
.profile-popup::after {
  content: '';
  position: absolute;
  top: 3px; /* sits right below the gold bar */
  right: 13px;
  width: 10px;
  height: 10px;
  background: #FDF8F2;
  border-left: 1px solid rgba(90, 52, 22, 0.14);
  border-top: 1px solid rgba(90, 52, 22, 0.14);
  transform: translateY(-50%) rotate(45deg);
}

/* ── Popup header ── */
.popup-header {
  padding: 20px 22px 16px;
  background: #2C1A0E;
  display: flex;
  align-items: center;
  gap: 14px;
  position: relative;
  overflow: hidden;
}

/* Subtle glow */
.popup-header::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 90% 50%, rgba(184,137,46,0.12), transparent 60%);
  pointer-events: none;
}

.popup-avatar {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  background: linear-gradient(135deg, #4A2C17, #7B4A2D);
  border: 2px solid rgba(184, 137, 46, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

.popup-avatar-initials {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1rem;
  font-weight: 500;
  color: #E8C86A;
  letter-spacing: 0.04em;
  line-height: 1;
}

.popup-identity {
  display: flex;
  flex-direction: column;
  gap: 3px;
  position: relative;
  min-width: 0;
}

.popup-name {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 0.95rem;
  font-weight: 500;
  color: #FBF7F1;
  letter-spacing: 0.01em;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.popup-role {
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: #B8892E;
}

/* ── Popup meta info ── */
.popup-meta {
  padding: 14px 22px;
  border-bottom: 1px solid rgba(90, 52, 22, 0.1);
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.popup-meta-row {
  display: flex;
  align-items: center;
  gap: 10px;
}

.popup-meta-icon {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  background: rgba(123, 74, 45, 0.1);
  border: 1px solid rgba(123, 74, 45, 0.18);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.popup-meta-icon svg {
  width: 13px;
  height: 13px;
  stroke: #A0622A;
  fill: none;
  stroke-width: 1.6;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.popup-meta-text {
  font-size: 0.78rem;
  color: #5A3A22;
  letter-spacing: 0.02em;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* ── Popup actions ── */
.popup-actions {
  padding: 10px 10px;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.popup-action-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 8px;
  font-family: 'Inter', sans-serif;
  font-size: 0.8rem;
  font-weight: 400;
  letter-spacing: 0.03em;
  color: #5A3A22;
  text-decoration: none;
  border: none;
  background: transparent;
  cursor: pointer;
  width: 100%;
  text-align: left;
  transition: background 0.18s ease, color 0.18s ease, padding-left 0.18s ease;
}

.popup-action-btn svg {
  width: 15px;
  height: 15px;
  stroke: #A0622A;
  fill: none;
  stroke-width: 1.5;
  stroke-linecap: round;
  stroke-linejoin: round;
  flex-shrink: 0;
  transition: stroke 0.18s ease;
}

.popup-action-btn:hover {
  background: rgba(123, 74, 45, 0.08);
  color: #2C1A0E;
  padding-left: 16px;
}

.popup-action-btn:hover svg {
  stroke: #2C1A0E;
}

/* Logout — red tint */
.popup-action-btn.logout {
  color: #7A2020;
  margin-top: 2px;
  border-top: 1px solid rgba(90, 52, 22, 0.1);
  border-radius: 0 0 8px 8px;
  padding-top: 12px;
}

.popup-action-btn.logout svg {
  stroke: #9B3030;
}

.popup-action-btn.logout:hover {
  background: rgba(139, 32, 32, 0.07);
  color: #5A1010;
}

.popup-action-btn.logout:hover svg {
  stroke: #5A1010;
}

/* ── Click-outside overlay ── */
.popup-overlay {
  position: fixed;
  inset: 0;
  z-index: 199;
  display: none;
}

.popup-overlay.active {
  display: block;
}
</style>


<body>

<!-- Top Navbar -->
<nav class="top-navbar">
    <div class="nav-left">
        <span class="brand">Hog Tie</span>
        <span class="divider">|</span>
        <span class="tagline">Corporate Gifting</span>
    </div>

    <div class="nav-right">
        <input type="text" placeholder="Search..." class="search-box">

        {{-- Profile trigger --}}
        <div class="profile-trigger">
            <span class="icon-circle" id="profileTrigger" role="button" aria-haspopup="true" aria-expanded="false">
                {{-- Person icon --}}
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
            </span>

            {{-- Profile popup --}}
            <div class="profile-popup" id="profilePopup" role="dialog" aria-label="Admin profile">

                {{-- Header --}}
                <div class="popup-header">
                    <div class="popup-avatar">
                        <span class="popup-avatar-initials">
                            {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 2)) }}
                        </span>
                    </div>
                    <div class="popup-identity">
                        <span class="popup-name">{{ auth()->user()->name ?? 'Administrator' }}</span>
                        <span class="popup-role">Super Admin</span>
                    </div>
                </div>

                {{-- Meta info --}}
                <div class="popup-meta">
                    <div class="popup-meta-row">
                        <div class="popup-meta-icon">
                            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <span class="popup-meta-text">{{ auth()->user()->email ?? 'admin@hogtie.com' }}</span>
                    </div>
                    <div class="popup-meta-row">
                        <div class="popup-meta-icon">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <span class="popup-meta-text">Access: Full Control</span>
                    </div>
                </div>

                

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('admin.logout') }}" style="width:100%">
                        @csrf
                        <button type="submit" class="popup-action-btn logout">
                            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Sign Out
                        </button>
                    </form>
                </div>


            </div>{{-- /.profile-popup --}}
        </div>{{-- /.profile-trigger --}}

    </div>
</nav>

{{-- Click-outside overlay --}}
<div class="popup-overlay" id="popupOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.orders.index') }}">Orders</a></li>
            <li><a href="{{ route('admin.products.index') }}">Products</a></li>
             <li><a href="{{ route('admin.quotes') }}"> Quotes&Counsultation Req.</a></li>
            <li><a href="{{ route('admin.categories.index') }}">Gift Categories</a></li>
            
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

</div>
<script>
(function () {
    const trigger  = document.getElementById('profileTrigger');
    const popup    = document.getElementById('profilePopup');
    const overlay  = document.getElementById('popupOverlay');

    if (!trigger || !popup) return;

    function openPopup() {
        popup.classList.remove('closing');
        popup.classList.add('open');
        overlay.classList.add('active');
        trigger.classList.add('active');
        trigger.setAttribute('aria-expanded', 'true');
    }

    function closePopup() {
        popup.classList.add('closing');
        overlay.classList.remove('active');
        trigger.classList.remove('active');
        trigger.setAttribute('aria-expanded', 'false');
        popup.addEventListener('animationend', function handler() {
            popup.classList.remove('open', 'closing');
            popup.removeEventListener('animationend', handler);
        });
    }

    function togglePopup() {
        popup.classList.contains('open') ? closePopup() : openPopup();
    }

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        togglePopup();
    });

    overlay.addEventListener('click', closePopup);

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && popup.classList.contains('open')) closePopup();
    });
})();
</script>
</body>
</html>
