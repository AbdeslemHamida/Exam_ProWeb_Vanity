// Cart JavaScript

$(document).ready(function() {
    // Update quantity
    $('.quantity-controls').on('click', '.increase-quantity, .decrease-quantity', function() {
        var $input = $(this).siblings('.quantity-input');
        var currentVal = parseInt($input.val());
        var cartId = $(this).closest('.cart-item').data('cart-id');

        if ($(this).hasClass('increase-quantity')) {
            $input.val(currentVal + 1);
        } else if (currentVal > 1) {
            $input.val(currentVal - 1);
        }

        updateCart(cartId, $input.val());
    });

    $('.quantity-input').on('change', function() {
        var cartId = $(this).closest('.cart-item').data('cart-id');
        var quantity = $(this).val();
        updateCart(cartId, quantity);
    });

    // Remove from cart
    $('.remove-from-cart').click(function() {
        var cartId = $(this).closest('.cart-item').data('cart-id');
        removeFromCart(cartId);
    });

    function updateCart(cartId, quantity) {
        $.ajax({
            url: 'ajax/update_cart.php',
            type: 'POST',
            data: { cart_id: cartId, quantity: quantity },
            success: function(response) {
                location.reload(); // Simple reload for now, could be optimized
            }
        });
    }

    function removeFromCart(cartId) {
        $.ajax({
            url: 'ajax/remove_from_cart.php',
            type: 'POST',
            data: { cart_id: cartId },
            success: function(response) {
                location.reload();
            }
        });
    }
});