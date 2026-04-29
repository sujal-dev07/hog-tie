<h1>Coupons</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('admin.coupons.create') }}">Add Coupon</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Code</th>
        <th>Discount (%)</th>
    </tr>

    @foreach($coupons as $coupon)
    <tr>
        <td>{{ $coupon->code }}</td>
        <td>{{ $coupon->discount }}%</td>
    </tr>
    @endforeach
</table>
