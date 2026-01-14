<?php
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <h2>Shopping Cart</h2>

        <div id="cart-items">
            <?php
            $cartItems = getCartItems();
            $total = 0;
            while ($item = $cartItems->fetch_assoc()) {
                $subtotal = $item['quantity'] * $item['price'];
                $total += $subtotal;
                echo '<div class="cart-item" data-cart-id="' . $item['id'] . '">';
                echo '<img src="uploads/' . $item['image_path'] . '" alt="' . $item['name'] . '">';
                echo '<div class="cart-item-details">';
                echo '<h3>' . $item['name'] . '</h3>';
                echo '<p>$' . number_format($item['price'], 2) . '</p>';
                echo '<div class="quantity-controls">';
                echo '<button class="decrease-quantity">-</button>';
                echo '<input type="number" value="' . $item['quantity'] . '" min="1" class="quantity-input">';
                echo '<button class="increase-quantity">+</button>';
                echo '</div>';
                echo '<p>Subtotal: $' . number_format($subtotal, 2) . '</p>';
                echo '</div>';
                echo '<button class="btn btn-danger remove-from-cart">Remove</button>';
                echo '</div>';
            }
            ?>
        </div>

        <div class="cart-total">
            <p>Total: $<span id="cart-total"><?php echo number_format($total, 2); ?></span></p>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
    </div>
</main>

<script src="assets/js/cart.js"></script>

<?php include 'includes/footer.php'; ?>