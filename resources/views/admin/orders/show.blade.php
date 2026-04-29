
@extends('admin.layouts.app')




@section('content')<style>
/* =========================================
   HOG TIE — ORDER DETAIL PAGE CSS
   Deep Brown & Ivory Cream Edition
   ========================================= */

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
  from { opacity: 0; transform: translateX(-8px); }
  to   { opacity: 1; transform: translateX(0); }
}

@keyframes toastIn {
  from { opacity: 0; transform: translateY(-12px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── Page header ── */
.order-detail-header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 36px;
  padding-bottom: 24px;
  border-bottom: 1px solid rgba(90, 52, 22, 0.14);
  position: relative;
  animation: fadeUp 0.4s ease both;
}

.order-detail-header::after {
  content: '';
  position: absolute;
  bottom: -1px;
  left: 0;
  width: 70px;
  height: 2px;
  background: linear-gradient(90deg, #B8892E, transparent);
  border-radius: 2px;
}

.order-overline {
  display: block;
  font-size: 0.6rem;
  font-weight: 500;
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: #B8892E;
  margin-bottom: 7px;
  font-family: var(--font-body);
}

.order-detail-header h1 {
  font-family: var(--font-display);
  font-size: 2.1rem;
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.01em;
  line-height: 1.1;
}

.order-detail-header h1 em {
  font-style: italic;
  font-weight: 400;
  color: #B8892E;
}

/* Back link */
.back-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.72rem;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: #A0622A;
  text-decoration: none;
  border-bottom: 1px solid transparent;
  transition: color 0.2s ease, border-color 0.2s ease, gap 0.2s ease;
  padding-bottom: 2px;
}

.back-link::before { content: '←'; font-size: 0.85rem; }

.back-link:hover {
  color: #2C1A0E;
  border-bottom-color: rgba(44, 26, 14, 0.3);
  gap: 10px;
}

/* ── Success toast ── */
.success-toast {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 13px 20px;
  background: rgba(60, 110, 50, 0.08);
  border: 1px solid rgba(60, 110, 50, 0.25);
  border-left: 3px solid #3A6830;
  border-radius: 6px;
  margin-bottom: 28px;
  animation: toastIn 0.35s ease both;
}

.success-toast span {
  font-size: 0.82rem;
  color: #3A6830;
  font-family: var(--font-serif);
  font-style: italic;
  letter-spacing: 0.03em;
}

.success-toast::before {
  content: '✓';
  width: 20px;
  height: 20px;
  background: #3A6830;
  color: #fff;
  border-radius: 50%;
  font-size: 0.65rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

/* ── Two-column layout ── */
.order-detail-grid {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 24px;
  align-items: start;
}

/* ── Shared card base ── */
.order-card {
  background: #FDF8F2;
  border: 1px solid rgba(90, 52, 22, 0.13);
  border-radius: 14px;
  overflow: hidden;
  box-shadow:
    0 2px 4px rgba(44, 20, 6, 0.04),
    0 8px 26px rgba(44, 20, 6, 0.08);
  animation: fadeUp 0.45s ease both;
}

.order-card:nth-child(2) { animation-delay: 0.08s; }

/* Card dark header band */
.order-card-header {
  padding: 18px 26px 16px;
  background: #2C1A0E;
  border-bottom: 1px solid rgba(184, 137, 46, 0.2);
  position: relative;
}

.order-card-header::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 26px;
  width: 40px;
  height: 2px;
  background: linear-gradient(90deg, #B8892E, transparent);
}

.order-card-title {
  font-family: var(--font-display);
  font-size: 0.95rem;
  font-weight: 500;
  color: #FBF7F1;
  letter-spacing: 0.04em;
}

.order-card-title em {
  font-style: italic;
  font-weight: 400;
  color: #E8C86A;
}

/* Card body */
.order-card-body {
  padding: 24px 26px;
}

/* ── Order meta rows ── */
.order-meta-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0;
}

.order-meta-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 13px 0;
  border-bottom: 1px solid rgba(90, 52, 22, 0.08);
  animation: slideIn 0.35s ease both;
}

.order-meta-item:nth-child(1) { animation-delay: 0.06s; }
.order-meta-item:nth-child(2) { animation-delay: 0.10s; }
.order-meta-item:nth-child(3) { animation-delay: 0.14s; }

.order-meta-item:last-child { border-bottom: none; }

.meta-key {
  font-size: 0.65rem;
  font-weight: 500;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #A0622A;
  font-family: var(--font-body);
}

.meta-val {
  font-size: 0.9rem;
  color: #2C1A0E;
  font-family: var(--font-body);
  font-weight: 400;
}

.meta-val.total {
  font-family: var(--font-serif);
  font-size: 1.1rem;
  font-weight: 500;
  color: #4A2C17;
  letter-spacing: 0.02em;
}

/* ── Status badges ── */
.badge {
  display: inline-flex;
  align-items: center;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  line-height: 1;
}

.badge-pending    { background: rgba(184,137,46,0.12); color: #8A6018; border: 1px solid rgba(184,137,46,0.3); }
.badge-completed  { background: rgba(60,110,50,0.10);  color: #3A6830; border: 1px solid rgba(60,110,50,0.22); }
.badge-cancelled  { background: rgba(139,32,32,0.08);  color: #8B2020; border: 1px solid rgba(139,32,32,0.2); }
.badge-processing { background: rgba(123,74,45,0.10);  color: #7B4A2D; border: 1px solid rgba(123,74,45,0.25); }
.badge-default    { background: rgba(90,52,22,0.07);   color: #7B4A2D; border: 1px solid rgba(90,52,22,0.18); }

/* ── Update status form (inside sidebar card) ── */
.status-form {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.status-form .form-label {
  display: block;
  font-size: 0.65rem;
  font-weight: 500;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: #7B4A2D;
  margin-bottom: 8px;
}

.status-form select {
  width: 100%;
  background: #FFFFFF;
  border: 1.5px solid rgba(90, 52, 22, 0.2);
  border-radius: 5px;
  padding: 11px 40px 11px 15px;
  font-family: var(--font-body);
  font-size: 0.88rem;
  color: #1E0F06;
  outline: none;
  appearance: none;
  -webkit-appearance: none;
  cursor: pointer;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%237B4A2D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
  transition: border-color 0.22s ease, box-shadow 0.22s ease;
}

.status-form select:focus {
  border-color: #7B4A2D;
  box-shadow: 0 0 0 3px rgba(123, 74, 45, 0.1);
}

/* Update button */
.update-btn {
  width: 100%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 20px;
  background: #2C1A0E;
  color: #F5EDD8;
  border: none;
  border-radius: 5px;
  font-family: var(--font-body);
  font-size: 0.78rem;
  font-weight: 500;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  cursor: pointer;
  box-shadow: 0 2px 0 #1A0D06, 0 4px 16px rgba(44, 20, 6, 0.3);
  transition: background 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
  position: relative;
  overflow: hidden;
}

.update-btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%;
  height: 100%;
  background: linear-gradient(120deg, transparent, rgba(232,200,106,0.18), transparent);
  transition: left 0.5s ease;
}

.update-btn:hover::before { left: 160%; }

.update-btn:hover {
  background: #3D2210;
  box-shadow: 0 2px 0 #1A0D06, 0 6px 22px rgba(44, 20, 6, 0.42);
  transform: translateY(-1px);
}

.update-btn:active {
  transform: translateY(1px);
  box-shadow: 0 1px 0 #1A0D06;
}

/* ── Items list card ── */
.items-list {
  list-style: none;
  display: flex;
  flex-direction: column;
}

.item-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 0;
  border-bottom: 1px solid rgba(90, 52, 22, 0.08);
  animation: slideIn 0.35s ease both;
}

.item-row:nth-child(1) { animation-delay: 0.08s; }
.item-row:nth-child(2) { animation-delay: 0.12s; }
.item-row:nth-child(3) { animation-delay: 0.16s; }
.item-row:nth-child(4) { animation-delay: 0.20s; }
.item-row:nth-child(5) { animation-delay: 0.24s; }

.item-row:last-child { border-bottom: none; }

.item-left {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.item-name {
  font-family: var(--font-display);
  font-size: 0.9rem;
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.01em;
}

.item-qty {
  font-size: 0.7rem;
  color: #A0622A;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  font-family: var(--font-body);
}

.item-price {
  font-family: var(--font-serif);
  font-size: 0.95rem;
  font-weight: 500;
  color: #4A2C17;
  letter-spacing: 0.02em;
  white-space: nowrap;
}

/* Items empty */
.items-empty {
  text-align: center;
  padding: 40px 0;
  font-family: var(--font-display);
  font-style: italic;
  color: #C8A882;
  font-size: 0.9rem;
}

/* ─────────────────────────────────────────
   RESPONSIVE
───────────────────────────────────────── */
@media (max-width: 860px) {
  .order-detail-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 600px) {
  .order-detail-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }

  .order-card-body { padding: 18px 18px; }
  .order-card-header { padding: 16px 18px 14px; }
  .order-card-header::after { left: 18px; }
}

</style>
{{-- Page Header --}}
<div class="order-detail-header">
    <div>
        <span class="order-overline">Orders</span>
        <h1>Order <em>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</em></h1>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="back-link">Back to Orders</a>
</div>

{{-- Success toast --}}
@if(session('success'))
    <div class="success-toast">
        <span>{{ session('success') }}</span>
    </div>
@endif

{{-- Two-column grid --}}
<div class="order-detail-grid">

    {{-- Left column: Order info + Items --}}
    <div style="display:flex; flex-direction:column; gap:24px;">

        {{-- Order Info Card --}}
        <div class="order-card">
            <div class="order-card-header">
                <span class="order-card-title">Order <em>Details</em></span>
            </div>
            <div class="order-card-body">
                <ul class="order-meta-list">
                    <li class="order-meta-item">
    <span class="meta-key">Payment</span>
    <span>
        @php
            $pstatus = strtolower($order->payment_status);

            $paymentClass = match($pstatus) {
                'pending' => 'badge-pending',
                'paid' => 'badge-completed',
                'failed' => 'badge-cancelled',
                default => 'badge-default',
            };
        @endphp

        <span class="badge {{ $paymentClass }}">
            {{ ucfirst($order->payment_status) }}
        </span>
    </span>
</li>



<li class="order-meta-item">
    <span class="meta-key">Status</span>
    <span>
        @php
            $status = strtolower($order->status);

            $badgeClass = match($status) {
                'pending'    => 'badge-pending',
                'completed'  => 'badge-completed',
                'cancelled'  => 'badge-cancelled',
                'processing' => 'badge-processing',
                default      => 'badge-default',
            };
        @endphp

        <span class="badge {{ $badgeClass }}">
            {{ ucfirst($order->status) }}
        </span>
    </span>
</li>
                </ul>
            </div>
        </div>

        {{-- Items Card --}}
        <div class="order-card">
            <div class="order-card-header">
                <span class="order-card-title">Order <em>Items</em></span>
            </div>
            <div class="order-card-body">
                @if($order->items->count())
                    <ul class="items-list">
                        @foreach($order->items as $item)
                        <li class="item-row">
                            <div class="item-left">
                                <span class="item-name">{{ $item->product->name }}</span>
                                <span class="item-qty">Qty &nbsp;×&nbsp; {{ $item->quantity }}</span>
                            </div>
                            <span class="item-price">₹{{ number_format($item->price, 2) }}</span>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <div class="items-empty">No items found for this order.</div>
                @endif
            </div>
        </div>

    </div>

    {{-- Right column: Update Status --}}
    <div class="order-card" style="animation-delay:0.12s">
        <div class="order-card-header">
            <span class="order-card-title">Update <em>Status</em></span>
        </div>
        <div class="order-card-body">
            <form method="POST"
                  action="{{ route('admin.orders.updateStatus', $order->id) }}"
                  class="status-form">
                @csrf

                <div>
                    <label class="form-label" for="status">New Status</label>
                    <select name="status" id="status">
                        <option value="pending"    {{ $order->status == 'pending'    ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed"  {{ $order->status == 'completed'  ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled"  {{ $order->status == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <button type="submit" class="update-btn">Update Order</button>
            </form>
        </div>
    </div>

</div>


@endsection