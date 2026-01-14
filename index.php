<?php
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <h2>Welcome to VanityDZ</h2>
        <p>Discover the latest in women's fashion</p>

        <div class="products">
            <?php
            $products = getProducts();
            while ($product = $products->fetch_assoc()) {
                echo '<div class="product-card">';
                echo '<img src="uploads/' . $product['image_path'] . '" alt="' . $product['name'] . '" class="product-image">';
                echo '<div class="product-info">';
                echo '<h3 class="product-name">' . $product['name'] . '</h3>';
                echo '<p class="product-category">' . $product['category'] . '</p>';
                echo '<p class="product-price">$' . number_format($product['price'], 2) . '</p>';
                echo '<button class="btn add-to-cart" data-product-id="' . $product['id'] . '">Add to Cart</button>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>