<h1>Add Coupon</h1>

<form method="POST" action="{{ route('admin.coupons.store') }}">
    @csrf

    <input name="code" placeholder="Coupon Code"><br><br>

    <input name="discount" placeholder="Discount (%)"><br><br>

    <button type="submit">Save</button>
</form>
