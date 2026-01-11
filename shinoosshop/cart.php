<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
$conn = getDBConnection();

$cartItems = [];
$total = 0;

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {

    $productIds = array_map('intval', array_keys($_SESSION['cart']));
    $ids = implode(',', $productIds);

    $sql = "SELECT * FROM products WHERE product_id IN ($ids)";
    $result = $conn->query($sql);

    while($product = $result->fetch_assoc()) {

        $quantity = $_SESSION['cart'][$product['product_id']];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}

$discount = $total * 0.10;
$tax = ($total - $discount) * 0.12;
$finalTotal = $total - $discount + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#fafafa;
    margin:0;
}

.cart-container{
    max-width: 1000px;
    margin: 0 auto;
    padding: 100px 20px;
}

.cart-title{
    font-size: 40px;
    text-align:center;
    margin-bottom:40px;
    font-weight:600;
}

.cart-empty{
    text-align:center;
    font-size:18px;
    opacity:.7;
}

.cart-item{
    display:grid;
    grid-template-columns: 120px 1fr auto;
    gap:25px;
    align-items:center;
    background:white;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.item-img{
    width:120px;
    height:140px;
    object-fit:cover;
    background:#f1f1f1;
}

.item-name{
    font-size:18px;
    font-weight:500;
}

.summary{
    background:white;
    max-width:380px;
    margin-left:auto;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

.summary-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.summary-row.total{
    font-size:22px;
    font-weight:600;
    margin-top:15px;
    border-top:1px solid #eee;
    padding-top:15px;
}

.checkout-btn{
    width:100%;
    padding:12px;
    border:none;
    background:#000;
    color:white;
    font-size:16px;

    margin-top:15px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="cart-container">

<h1 class="cart-title">🛍️ Your Shopping Cart</h1>

<?php if(empty($cartItems)): ?>

<p class="cart-empty">Your cart is empty.</p>

<?php else: ?>

<?php foreach($cartItems as $item): ?>
<div class="cart-item">

    <img class="item-img" src="<?php echo $item['product']['image_url']; ?>" alt="product">

    <div>
        <div class="item-name">
            <?php echo htmlspecialchars($item['product']['product_name']); ?>
        </div>
        <div>₱<?php echo number_format($item['product']['price'], 2); ?></div>
        <div>Qty: <?php echo $item['quantity']; ?></div>
    </div>

    <div>
        ₱<?php echo number_format($item['subtotal'], 2); ?>
    </div>

</div>
<?php endforeach; ?>

<div class="summary">
    <div class="summary-row"><span>Subtotal</span><span>₱<?php echo number_format($total, 2); ?></span></div>
    <div class="summary-row"><span>Discount (10%)</span><span>-₱<?php echo number_format($discount, 2); ?></span></div>
    <div class="summary-row"><span>Tax (12%)</span><span>₱<?php echo number_format($tax, 2); ?></span></div>

    <div class="summary-row total">
        <span>Total</span>
        <span>₱<?php echo number_format($finalTotal, 2); ?></span>
    </div>

    <button class="checkout-btn">Proceed to Checkout</button>
</div>

<?php endif; ?>

</div>

</body>
</html>

<?php $conn->close(); ?>
