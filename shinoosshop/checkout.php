<?php
require_once __DIR__ . '/config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    
    // Validate inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    if(empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid input");
    }
    
    // Calculate totals
    $total = 0;
    $cartItems = [];
    
    if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $productIds = array_keys($_SESSION['cart']);
        $ids = implode(',', $productIds);
        
        $sql = "SELECT * FROM products WHERE product_id IN ($ids)";
        $result = $conn->query($sql);
        
        while($product = $result->fetch_assoc()) {
            $quantity = $_SESSION['cart'][$product['product_id']];
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
            
            $cartItems[] = [
                'product_id' => $product['product_id'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
    
    $discount = $total * 0.10;
    $tax = ($total - $discount) * 0.12;
    $finalTotal = $total - $discount + $tax;
    
    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, total_amount, discount, tax, status) VALUES (?, ?, ?, ?, ?, 'completed')");
    $stmt->bind_param("ssddd", $name, $email, $finalTotal, $discount, $tax);
    $stmt->execute();
    $orderId = $conn->insert_id;
    
    // Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
    foreach($cartItems as $item) {
        $stmt->bind_param("iiid", $orderId, $item['product_id'], $item['quantity'], $item['subtotal']);
        $stmt->execute();
    }
    
    // Clear cart
    unset($_SESSION['cart']);
    
    $conn->close();
    
    // Redirect to success page
    header("Location: order_success.php?order_id=" . $orderId);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Aesthetic Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #fafafa;
            color: #333;
        }
        
        .header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .logo {
            font-size: 24px;
            font-weight: 300;
            letter-spacing: 2px;
        }
        
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .checkout-title {
            font-size: 32px;
            font-weight: 300;
            margin-bottom: 30px;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #666;
            letter-spacing: 0.5px;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        input:focus {
            outline: none;
            border-color: #000;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #000;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">AESTHETIC</div>
    </div>
    
    <div class="container">
        <h1 class="checkout-title">Checkout</h1>
        
        <div class="form-container">
            <form method="POST" action="checkout.php">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <button type="submit" class="submit-btn">Place Order</button>
            </form>
        </div>
    </div>
</body>
</html>