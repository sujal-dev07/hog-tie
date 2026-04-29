@extends('admin.layouts.app')
<style>
.dashboard-container {
    padding: 20px;
}

/* Header */
.page-header h2 {
    font-size: 26px;
    color: #5a3e2b;
    margin-bottom: 20px;
}

/* Card */
.card-box {
    background: #f8f5f1;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* Card header */
.card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.card-header h3 {
    margin: 0;
    color: #4a2e1f;
}

/* Live badge */
.badge-live {
    background: #d4a373;
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
}

/* Table */
.table-wrapper table {
    width: 100%;
    border-collapse: collapse;
}

.table-wrapper th {
    text-align: left;
    padding: 12px;
    font-size: 13px;
    color: #8b6f5a;
    border-bottom: 1px solid #e5ddd5;
}

.table-wrapper td {
    padding: 12px;
    font-size: 14px;
    color: #4a2e1f;
    border-bottom: 1px solid #eee;
}

/* Hover */
.table-wrapper tr:hover {
    background: #f1ebe5;
}

/* Empty state */
.empty {
    text-align: center;
    padding: 20px;
    color: #999;
}

.type-badge {
    background: #e6d3c3;
    color: #5a3e2b;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
}
</style>





@section('content')
<div class="dashboard-container">

    <!-- PAGE TITLE -->
    <div class="page-header">
        <h2>Quotes & Consultation Requests</h2>
    </div>

    <!-- QUOTES SECTION -->
    <div class="card-box">
        <div class="card-header">
            <span class="badge-live">LIVE</span>
            <h3>Quote Requests</h3>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotes as $quote)
                    <tr>
                        <td>{{ $quote->name }}</td>
                        <td>{{ $quote->email }}</td>
                        <td>{{ $quote->phone }}</td>
                        <td>{{ $quote->message }}</td>
                        <td>{{ $quote->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty">No quote requests found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CONSULTATION SECTION -->
<div class="card-box">
    <div class="card-header">
        <span class="badge-live">LIVE</span>
        <h3>Consultation Requests</h3>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->company }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->phone }}</td>

                    <td>{{ \Carbon\Carbon::parse($c->preferred_date)->format('d M Y') }}</td>

                    <td>{{ \Carbon\Carbon::parse($c->preferred_time)->format('h:i A') }}</td>

                    <td>
                        <span class="type-badge">
                            {{ $c->consultation_type }}
                        </span>
                    </td>

                    <td>{{ $c->message }}</td>

                    <td>{{ $c->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty">No consultation requests found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection