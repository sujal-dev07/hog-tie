@extends('admin.layouts.app')



@section('content')
<style>
    /* =========================================
   HOG TIE — ORDERS PAGE CSS
   Deep Brown & Ivory Cream Edition
   ========================================= */

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes rowIn {
  from { opacity: 0; transform: translateX(-10px); }
  to   { opacity: 1; transform: translateX(0); }
}

/* ── Page header ── */
.orders-page-header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 32px;
  padding-bottom: 24px;
  border-bottom: 1px solid rgba(90, 52, 22, 0.14);
  position: relative;
  animation: fadeUp 0.4s ease both;
}

.orders-page-header::after {
  content: '';
  position: absolute;
  bottom: -1px;
  left: 0;
  width: 70px;
  height: 2px;
  background: linear-gradient(90deg, #B8892E, transparent);
  border-radius: 2px;
}

.orders-overline {
  display: block;
  font-family: var(--font-body);
  font-size: 0.6rem;
  font-weight: 500;
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: #B8892E;
  margin-bottom: 7px;
}

.orders-page-header h1 {
  font-family: var(--font-display);
  font-size: 2.2rem;
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.01em;
  line-height: 1.1;
}

.orders-page-header h1 em {
  font-style: italic;
  font-weight: 400;
  color: #A0622A;
}

/* Order count pill */
.orders-count-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 18px;
  background: #2C1A0E;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 0.7rem;
  font-weight: 500;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: #F5EDD8;
  box-shadow: 0 2px 10px rgba(44, 20, 6, 0.25);
}

.orders-count-pill span {
  color: #E8C86A;
  font-family: var(--font-display);
  font-size: 0.95rem;
  font-weight: 500;
  letter-spacing: 0;
}

/* ── Table wrapper ── */
.orders-table-wrap {
  background: #FDF8F2;
  border: 1px solid rgba(90, 52, 22, 0.13);
  border-radius: 14px;
  overflow: hidden;
  box-shadow:
    0 2px 4px rgba(44, 20, 6, 0.05),
    0 8px 28px rgba(44, 20, 6, 0.09);
  animation: fadeUp 0.45s 0.08s ease both;
}

/* ── Table ── */
.orders-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.84rem;
}

/* Head */
.orders-table thead {
  background: #2C1A0E;
}

.orders-table thead tr {
  border-bottom: 2px solid rgba(184, 137, 46, 0.35);
}

.orders-table thead th {
  padding: 15px 22px;
  font-family: var(--font-body);
  font-size: 0.6rem;
  font-weight: 500;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: #C8A882;
  text-align: left;
  white-space: nowrap;
}

.orders-table thead th:first-child { padding-left: 30px; }
.orders-table thead th:last-child  { padding-right: 30px; text-align: center; }

/* Body rows */
.orders-table tbody tr {
  border-bottom: 1px solid rgba(90, 52, 22, 0.08);
  transition: background 0.18s ease;
  animation: rowIn 0.35s ease both;
}

.orders-table tbody tr:nth-child(1) { animation-delay: 0.06s; }
.orders-table tbody tr:nth-child(2) { animation-delay: 0.10s; }
.orders-table tbody tr:nth-child(3) { animation-delay: 0.14s; }
.orders-table tbody tr:nth-child(4) { animation-delay: 0.18s; }
.orders-table tbody tr:nth-child(5) { animation-delay: 0.22s; }
.orders-table tbody tr:nth-child(6) { animation-delay: 0.26s; }
.orders-table tbody tr:nth-child(7) { animation-delay: 0.30s; }
.orders-table tbody tr:nth-child(8) { animation-delay: 0.34s; }

.orders-table tbody tr:last-child { border-bottom: none; }

.orders-table tbody tr:hover {
  background: rgba(184, 137, 46, 0.04);
}

.orders-table tbody td {
  padding: 15px 22px;
  color: #5A3A22;
  vertical-align: middle;
  line-height: 1.4;
}

.orders-table tbody td:first-child { padding-left: 30px; }
.orders-table tbody td:last-child  { padding-right: 30px; text-align: center; }

/* Order ID */
.orders-table tbody td:nth-child(1) {
  font-family: var(--font-display);
  font-size: 0.85rem;
  font-weight: 500;
  color: #2C1A0E;
  letter-spacing: 0.04em;
}

/* Customer name */
.orders-table tbody td:nth-child(2) {
  font-weight: 400;
  color: #1E0F06;
}

/* Total */
.orders-table tbody td:nth-child(3) {
  font-family: var(--font-serif);
  font-size: 0.95rem;
  font-weight: 500;
  color: #4A2C17;
  letter-spacing: 0.02em;
  white-space: nowrap;
}

/* ── Status Badges ── */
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
  white-space: nowrap;
}

.badge-pending {
  background: rgba(184, 137, 46, 0.12);
  color: #8A6018;
  border: 1px solid rgba(184, 137, 46, 0.3);
}

.badge-completed {
  background: rgba(60, 110, 50, 0.1);
  color: #3A6830;
  border: 1px solid rgba(60, 110, 50, 0.22);
}

.badge-cancelled {
  background: rgba(139, 32, 32, 0.08);
  color: #8B2020;
  border: 1px solid rgba(139, 32, 32, 0.2);
}

.badge-processing {
  background: rgba(123, 74, 45, 0.1);
  color: #7B4A2D;
  border: 1px solid rgba(123, 74, 45, 0.25);
}

.badge-default {
  background: rgba(90, 52, 22, 0.07);
  color: #7B4A2D;
  border: 1px solid rgba(90, 52, 22, 0.18);
}

/* ── View button ── */
.view-btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 7px 18px;
  background: transparent;
  color: #7B4A2D;
  border: 1px solid rgba(123, 74, 45, 0.35);
  border-radius: 4px;
  font-family: var(--font-body);
  font-size: 0.7rem;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  text-decoration: none;
  transition: background 0.2s ease, border-color 0.2s ease,
              color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  white-space: nowrap;
}

.view-btn:hover {
  background: #2C1A0E;
  border-color: #2C1A0E;
  color: #F5EDD8;
  transform: translateY(-1px);
  box-shadow: 0 3px 10px rgba(44, 20, 6, 0.25);
}

.view-btn:active {
  transform: translateY(0);
}

/* Arrow icon inside button */
.view-btn::after {
  content: '→';
  font-size: 0.8rem;
  transition: transform 0.2s ease;
}

.view-btn:hover::after {
  transform: translateX(3px);
}

/* ── Empty state ── */
.orders-empty {
  text-align: center;
  padding: 60px 24px;
}

.orders-empty p {
  font-family: var(--font-display);
  font-size: 1rem;
  font-style: italic;
  color: #C8A882;
  letter-spacing: 0.04em;
}

/* ── Table footer ── */
.orders-table-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 30px;
  background: #2C1A0E;
  border-top: 1px solid rgba(184, 137, 46, 0.2);
}

.orders-table-footer span {
  font-size: 0.7rem;
  color: #C8A882;
  font-style: italic;
  font-family: var(--font-serif);
  letter-spacing: 0.06em;
}

.orders-table-footer .footer-brand {
  font-family: var(--font-display);
  font-size: 0.72rem;
  color: rgba(184, 137, 46, 0.5);
  letter-spacing: 0.1em;
  font-style: normal;
}

/* ─────────────────────────────────────────
   RESPONSIVE
───────────────────────────────────────── */
@media (max-width: 860px) {
  .orders-table thead th:nth-child(2),
  .orders-table tbody td:nth-child(2) {
    display: none;
  }
}

@media (max-width: 640px) {
  .orders-page-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }

  .orders-table thead th,
  .orders-table tbody td {
    padding: 12px 14px;
  }

  .orders-table thead th:first-child,
  .orders-table tbody td:first-child { padding-left: 18px; }

  .orders-table thead th:last-child,
  .orders-table tbody td:last-child  { padding-right: 18px; }

  .orders-table-footer {
    padding: 12px 18px;
    flex-direction: column;
    gap: 6px;
    text-align: center;
  }
}

</style>


{{-- Page Header --}}
<div class="orders-page-header">
    <div>
        <span class="orders-overline">Management</span>
        <h1>All <em>Orders</em></h1>
    </div>
    <div class="orders-count-pill">
        Total &nbsp;<span>{{ $orders->count() }}</span>
    </div>
</div>

{{-- Table --}}
<div class="orders-table-wrap">
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Payment Status</th> 
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
@forelse($orders as $order)
<tr>
    <td>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>

    <td>{{ $order->user->name ?? 'Guest' }}</td>

    <td>₹{{ number_format($order->total, 2) }}</td>

    <!-- PAYMENT STATUS -->
   <td>
    @php
        $pstatus = strtolower($order->payment_status ?? 'pending');

        $badgeClass = match($pstatus) {
            'pending' => 'badge-pending',
            'paid' => 'badge-completed',
            'failed' => 'badge-cancelled',
            default => 'badge-default',
        };
    @endphp

    <span class="badge {{ $badgeClass }}">
        {{ ucfirst($pstatus) }}
    </span>
</td>

    <!-- ORDER STATUS -->
    <td>
        @php
            $status = strtolower($order->status);

            $statusClass = match($status) {
                'pending' => 'badge-pending',
                'completed' => 'badge-completed',
                'cancelled' => 'badge-cancelled',
                'processing' => 'badge-processing',
                default => 'badge-default',
            };
        @endphp

        <span class="badge {{ $statusClass }}">
            {{ ucfirst($order->status) }}
        </span>
    </td>

    <!-- ACTION -->
    <td>
        <a href="{{ route('admin.orders.show', $order->id) }}" class="view-btn">
            View
        </a>
    </td>
</tr>
@empty
<tr>
    <td colspan="6">
        <div class="orders-empty">
            <p>No orders found</p>
        </div>
    </td>
</tr>
@endforelse
</tbody>
    </table>

    <div class="orders-table-footer">
        <span>Showing {{ $orders->count() }} order{{ $orders->count() !== 1 ? 's' : '' }}</span>
        <span class="footer-brand">Hog Tie</span>
    </div>
</div>



@endsection