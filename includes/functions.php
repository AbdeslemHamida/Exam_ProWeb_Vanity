<?php
require_once 'config.php';

// Function to get all products
function getProducts() {
    global $conn;
    $sql = "SELECT * FROM products ORDER BY created_at DESC";
    $result = $conn->query($sql);
    return $result;
}

// Function to get product by ID
function getProductById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Function to add product to cart
function addToCart($product_id, $quantity = 1) {
    $session_id = session_id();
    global $conn;

    // Check if product already in cart
    $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
    $stmt->bind_param("si", $session_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update quantity
        $row = $result->fetch_assoc();
        $new_quantity = $row['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_quantity, $row['id']);
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $session_id, $product_id, $quantity);
    }
    $stmt->execute();
}

// Function to get cart items
function getCartItems() {
    $session_id = session_id();
    global $conn;
    $sql = "SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.image_path
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.session_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

// Function to update cart quantity
function updateCartQuantity($cart_id, $quantity) {
    global $conn;
    if ($quantity <= 0) {
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
        $stmt->bind_param("i", $cart_id);
    } else {
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $quantity, $cart_id);
    }
    $stmt->execute();
}

// Function to remove from cart
function removeFromCart($cart_id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
}

// Function to get cart total
function getCartTotal() {
    $session_id = session_id();
    global $conn;
    $sql = "SELECT SUM(c.quantity * p.price) as total
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.session_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ? $row['total'] : 0;
}

// Function to clear cart
function clearCart() {
    $session_id = session_id();
    global $conn;
    $stmt = $conn->prepare("DELETE FROM cart WHERE session_id = ?");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
}

// Function to create order
function createOrder($customer_name, $phone, $address, $total) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, total) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $customer_name, $phone, $address, $total);
    $stmt->execute();
    return $conn->insert_id;
}

// Function to add order items
function addOrderItems($order_id) {
    $session_id = session_id();
    global $conn;
    $sql = "SELECT c.product_id, c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $row['product_id'], $row['quantity'], $row['price']);
        $stmt2->execute();
    }
}

// Function to add product
function addProduct($name, $category, $price, $description, $quantity, $image_path) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, description, quantity, image_path) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $category, $price, $description, $quantity, $image_path);
    $stmt->execute();
}
?>