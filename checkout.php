<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $total = getCartTotal();

    // Create order
    $order_id = createOrder($customer_name, $phone, $address, $total);

    // Add order items
    addOrderItems($order_id);

    // Clear cart
    clearCart();

    // Redirect to success page or show message
    header('Location: checkout.php?success=1');
    exit;
}
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <h2>Checkout</h2>

        <?php if (isset($_GET['success'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
                Order placed successfully! Thank you for shopping with VanityDZ.
            </div>
        <?php else: ?>
            <div class="checkout-form">
                <h3>Customer Information</h3>
                <form action="checkout.php" method="post">
                    <div class="form-group">
                        <label for="customer_name">Full Name</label>
                        <input type="text" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="4" required></textarea>
                    </div>
                    <div class="cart-total">
                        <p>Total: $<?php echo number_format(getCartTotal(), 2); ?></p>
                    </div>
                    <button type="submit" class="btn">Place Order</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>