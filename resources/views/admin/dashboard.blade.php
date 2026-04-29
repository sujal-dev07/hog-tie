@extends('admin.layouts.app')
 <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
@section('content')


<div class="dash-root">

    <div class="dash-header">
        <div class="dash-header-left">
            <span class="overline">Control Centre</span>
            <h1>Admin <em>Dashboard</em></h1>
        </div>
        <div class="dash-date">
            <span class="date-label">Today</span>
            <span class="date-val">{{ now()->format('d F, Y') }}</span>
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <p class="stat-label">Total Orders</p>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-trend"><span class="dot"></span> All time orders</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            </div>
            <p class="stat-label">Revenue</p>
            <div class="stat-value">
                <span class="currency">₹</span>{{ number_format(18700) }} 
            </div>
            <div class="stat-trend"><span class="dot"></span> Total earnings</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
            </div>
            <p class="stat-label">Pending Orders</p>
            <div class="stat-value">{{ $pendingOrders }}</div>
            <div class="stat-trend"><span class="dot"></span> Awaiting fulfilment</div>
        </div>

    </div>

    <div class="section-heading">
        <span class="section-tag">Live</span>
        <h2>Recent Orders</h2>
        <div class="section-line"></div>
    </div>

    <div class="table-wrap">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td class="order-id">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="order-user">{{ $order->user->name ?? 'Guest' }}</td>
                    <td>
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
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="order-total">₹{{ number_format($order->total, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:var(--text-muted); padding:40px 24px; font-size:11px; letter-spacing:2px; text-transform:uppercase; font-style:italic; font-family:'Playfair Display',serif;">
                        No orders found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="table-footer">
            <span>Showing {{ count($recentOrders) }} recent orders</span>
            <a href="{{ route('admin.orders.index') }}" class="view-all-link">View All Orders →</a>
        </div>
    </div>

</div>
@endsection