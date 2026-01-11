<?php
require_once __DIR__ . '/config.php';


if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    
    // Initialize cart if not exists
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // Add or increment quantity
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    // Return cart count
    $cartCount = array_sum($_SESSION['cart']);
    
    echo json_encode([
        'success' => true,
        'cartCount' => $cartCount
    ]);
}
?>
