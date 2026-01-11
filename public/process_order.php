<?php
session_start();
require_once __DIR__ . '/db_connect.php';


// Check database connection
if(!$dbConnected) {
    header("Location: index.php?error=db_error");
    exit();
}

// Sanitize inputs
$name = $conn->real_escape_string($_POST['customer_name']);
$phone = $conn->real_escape_string($_POST['phone']);
$email = $conn->real_escape_string($_POST['email']);
$address = $conn->real_escape_string($_POST['address']);
$notes = $conn->real_escape_string($_POST['notes'] ?? '');

// Prices that MATCH your current menu
$prices = [
    "Chicken Adobo" => 10.99,
    "Lumpia Shanghai" => 7.50,
    "Kare-Kare" => 14.25
];

// Quantities that MATCH form input names
$quantities = [
    "Chicken Adobo" => intval($_POST['adobo'] ?? 0),
    "Lumpia Shanghai" => intval($_POST['lumpia'] ?? 0),
    "Kare-Kare" => intval($_POST['karekare'] ?? 0)
];

// subtotal calculation
$subtotal = 0;
$hasItems = false;

foreach($prices as $item => $price){
    if($quantities[$item] > 0){
        $hasItems = true;
        $subtotal += $price * $quantities[$item];
    }
}

// no items selected
if(!$hasItems){
    header("Location: index.php?error=no_items");
    exit();
}

// delivery and total
$deliveryFee = $subtotal >= 20 ? 0 : 5.00;
$total = $subtotal + $deliveryFee;

// unique order number
$orderNumber = 'MK' . date('Ymd') . rand(1000,9999);

// save order
$stmt = $conn->prepare("INSERT INTO orders 
(order_number, customer_name, phone, email, address, notes, subtotal, delivery_fee, total, status, created_at)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

$stmt->bind_param(
    "ssssssddd",
    $orderNumber,
    $name,
    $phone,
    $email,
    $address,
    $notes,
    $subtotal,
    $deliveryFee,
    $total
);

$stmt->execute();
$orderId = $stmt->insert_id;
$stmt->close();

// save order items
$stmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, quantity, price, subtotal)
VALUES (?, ?, ?, ?, ?)");

foreach($prices as $item => $price){
    $qty = $quantities[$item];
    if($qty > 0){
        $itemSubtotal = $qty * $price;
        $stmt->bind_param("isidd", $orderId, $item, $qty, $price, $itemSubtotal);
        $stmt->execute();
    }
}
$stmt->close();

// store order details
$_SESSION['last_order_id'] = $orderId;
$_SESSION['order_number'] = $orderNumber;
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmed - Maria's Kitchen</title>
<link rel="stylesheet" href="styles.css">
<style>
.receipt-container {
    max-width: 700px;
    margin: 0 auto;
}

.success-icon {
    text-align: center;
    font-size: 5em;
    margin: 20px 0;
    animation: bounceIn 0.6s ease;
}

@keyframes bounceIn {
    0% { transform: scale(0); opacity: 0; }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}

.order-number {
    background: linear-gradient(135deg, #d62839 0%, #b71c2c 100%);
    color: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    margin: 20px 0;
}

.order-number h2 {
    color: white;
    margin: 0;
}

.info-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin: 15px 0;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #e0e0e0;
}

.info-row:last-child {
    border-bottom: none;
}

.receipt-table {
    margin: 20px 0;
}

.receipt-table th {
    background: #f8f9fa;
    color: #333;
}

.total-section {
    background: #fff9f0;
    padding: 20px;
    border-radius: 10px;
    margin: 20px 0;
}

.total-line {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 1.1em;
}

.total-line.grand {
    border-top: 2px solid #d62839;
    margin-top: 10px;
    padding-top: 15px;
    font-size: 1.5em;
    font-weight: 700;
    color: #d62839;
}

.delivery-notice {
    background: #d1e7dd;
    color: #0f5132;
    padding: 15px;
    border-radius: 10px;
    margin: 15px 0;
    text-align: center;
    font-weight: 600;
}

.action-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 30px;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    padding: 15px;
    border: none;
    border-radius: 10px;
    font-size: 1.1em;
    cursor: pointer;
    text-decoration: none;
    display: block;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: #5a6268;
}

.thank-you {
    text-align: center;
    margin: 30px 0;
    color: #666;
}

@media print {
    .action-buttons, nav, footer {
        display: none;
    }
}
</style>
</head>
<body>

<header>
<div class="header-content">
<h1>🍳 Maria's Kitchen</h1>
<p class="tagline">Fresh • Homemade • Filipino Favorites</p>
<nav>
<a href="index.php" class="nav-link">Menu</a>
<a href="track_order.php" class="nav-link">Track Order</a>
<a href="admin_login.php" class="nav-link">Admin</a>
</nav>
</div>
</header>

<div class="container receipt-container">

<div class="success-icon">✅</div>

<div class="card">
<h2 style="text-align: center; color: #28a745;">Order Confirmed!</h2>

<div class="order-number">
<h2>Order #<?= htmlspecialchars($orderNumber) ?></h2>
<p>Order ID: <?= $orderId ?></p>
</div>

<div class="info-section">
<h3>📋 Customer Information</h3>
<div class="info-row">
<strong>Name:</strong>
<span><?= htmlspecialchars($name) ?></span>
</div>
<div class="info-row">
<strong>Phone:</strong>
<span><?= htmlspecialchars($phone) ?></span>
</div>
<div class="info-row">
<strong>Email:</strong>
<span><?= htmlspecialchars($email) ?></span>
</div>
<div class="info-row">
<strong>Delivery Address:</strong>
<span><?= htmlspecialchars($address) ?></span>
</div>
<?php if($notes): ?>
<div class="info-row">
<strong>Special Instructions:</strong>
<span><?= htmlspecialchars($notes) ?></span>
</div>
<?php endif; ?>
</div>

<h3>🍽️ Order Items</h3>
<table class="receipt-table">
<tr>
<th>Item</th>
<th style="text-align: center;">Qty</th>
<th style="text-align: right;">Price</th>
<th style="text-align: right;">Subtotal</th>
</tr>
<?php foreach($prices as $item => $price): ?>
    <?php if($quantities[$item] > 0): ?>
    <tr>
        <td><?= htmlspecialchars($item) ?></td>
        <td style="text-align: center;"><?= $quantities[$item] ?></td>
        <td style="text-align: right;">$<?= number_format($price, 2) ?></td>
        <td style="text-align: right;">$<?= number_format($price * $quantities[$item], 2) ?></td>
    </tr>
    <?php endif; ?>
<?php endforeach; ?>
</table>

<div class="total-section">
<div class="total-line">
<span>Subtotal:</span>
<span>$<?= number_format($subtotal, 2) ?></span>
</div>
<div class="total-line">
<span>Delivery Fee:</span>
<span><?= $deliveryFee > 0 ? '$' . number_format($deliveryFee, 2) : 'FREE' ?></span>
</div>
<div class="total-line grand">
<span>Total:</span>
<span>$<?= number_format($total, 2) ?></span>
</div>
</div>

<?php if($deliveryFee == 0): ?>
<div class="delivery-notice">
🎉 Congratulations! You qualified for FREE delivery (orders $20+)
</div>
<?php endif; ?>

<div class="thank-you">
<h3>Thank you for your order! 💗</h3>
<p>Your order is being prepared and will be delivered soon.</p>
<p>Estimated delivery time: <strong>30-45 minutes</strong></p>
</div>

<div class="action-buttons">
<a href="index.php" class="btn-secondary">🏠 Back to Menu</a>
<a href="track_order.php?order=<?= urlencode($orderNumber) ?>" class="submit-btn">📍 Track Order</a>
</div>

</div>

</div>

<footer>
<p>&copy; 2024 Maria's Kitchen • Serving authentic Filipino cuisine with love 💗</p>
</footer>

</body>
</html>