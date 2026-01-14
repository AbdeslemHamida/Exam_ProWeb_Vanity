// VanityDZ - Main JavaScript

$(document).ready(function() {
    // Update cart count on page load
    updateCartCount();

    // Add to cart functionality
    $('.add-to-cart').click(function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        addToCart(productId);
    });

    // Update cart count function
    function updateCartCount() {
        $.ajax({
            url: 'ajax/get_cart_count.php',
            type: 'GET',
            success: function(response) {
                $('#cart-count').text(response);
            }
        });
    }

    // Add to cart AJAX
    function addToCart(productId) {
        $.ajax({
            url: 'ajax/add_to_cart.php',
            type: 'POST',
            data: { product_id: productId },
            success: function(response) {
                if (response === 'success') {
                    updateCartCount();
                    alert('Product added to cart!');
                } else {
                    alert('Error adding product to cart.');
                }
            }
        });
    }
});