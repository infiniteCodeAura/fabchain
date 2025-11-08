<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['name'])) {
    header('Location: CustomerLogin.php');
    exit();
}

// Get product data from POST or GET
if (isset($_POST['product_id']) || isset($_GET['product_id'])) {
    // Get data from POST (form submission) or GET (URL parameters)
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : intval($_GET['product_id']);
    $product_name = isset($_POST['product_name']) ? $_POST['product_name'] : (isset($_GET['product_name']) ? $_GET['product_name'] : 'Unknown Product');
    $price = isset($_POST['price']) ? floatval($_POST['price']) : (isset($_GET['price']) ? floatval($_GET['price']) : 0);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Validate required data
    if ($product_id > 0 && !empty($product_name) && $price > 0) {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Add product to cart or update quantity
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_name' => $product_name,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
        
        // Calculate total
        $_SESSION['cart'][$product_id]['total'] = 
            $_SESSION['cart'][$product_id]['price'] * $_SESSION['cart'][$product_id]['quantity'];
        
        // Success message
        $_SESSION['cart_message'] = "Product added to cart successfully!";
        
        // Redirect back to products or to cart
        header('Location: ' . (isset($_POST['return_url']) ? $_POST['return_url'] : 'cart.php'));
        exit();
    } else {
        // Missing or invalid product information
        $_SESSION['error_message'] = "Missing or invalid product information!";
        header('Location: index.php');
        exit();
    }
} else {
    // No product data provided
    $_SESSION['error_message'] = "No product selected!";
    header('Location: index.php');
    exit();
}
?>