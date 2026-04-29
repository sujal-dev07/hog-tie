<!DOCTYPE html>
<html>
<head>
    <title>Hog-Tie Gifting</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/user/user.css') }}">
</head>

<body style="margin:0; padding:0;">

@include('user.layouts.navbar')

@yield('content')

<script>
function toggleProfileMenu() {
    const dropdown = document.getElementById("profileDropdown");
    if (dropdown) {
        dropdown.classList.toggle("show");
    }
}

document.addEventListener("click", function(e) {
    const wrapper = document.querySelector(".profile-wrapper");
    const dropdown = document.getElementById("profileDropdown");

    if (wrapper && dropdown) {
        if (!wrapper.contains(e.target)) {
            dropdown.classList.remove("show");
        }
    }
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('.add-to-cart').click(function(){
    let productId = $(this).data('id');

    $.ajax({
        url: '/cart/add/' + productId,
        type: 'GET',
        success: function(response){
            let count = $('#cart-count').text();
            $('#cart-count').text(parseInt(count) + 1);
            showNotification("Product added to cart");
        }
    });
});

function showNotification(message){
    let notification = `
        <div class="cart-notification">
            ${message}
        </div>
    `;

    $('body').append(notification);

    setTimeout(function(){
        $('.cart-notification').fadeOut();
    },2000);
}
</script>

</body>
</html>