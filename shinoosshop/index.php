<?php
require_once __DIR__ . '/config.php';

$conn = getDBConnection();
$products = [];

// Get all products with categories
if($conn) {
    $sql = "SELECT p.*, c.category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE p.stock_quantity > 0
            ORDER BY p.created_at DESC";
    $result = $conn->query($sql);
    if($result) {
        $products = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aesthetic Store</title>

<link href="https://fonts.googleapis.com/css2?family=Tenor+Sans&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
:root {
    --bg-color: #fdfcfb;
    --accent-color: #1a1a1a;
    --border-color: #eee;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--bg-color);
    margin: 0;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 60px;
    height: 90px;
    background: white;
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo {
    font-family: 'Tenor Sans', sans-serif;
    font-size: 28px;
    letter-spacing: 6px;
    text-decoration: none;
    color: var(--accent-color);
    cursor: pointer;
}

/* Container */
.container {
    max-width: 1300px;
    margin: 0 auto;
    padding: 80px 40px;
}

/* PRODUCT GRID */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 50px;
}

/* Card */
.product-card {
    transition: opacity 0.3s ease;
}

/* FIXED: class name matches */
.product-image {
    width: 100%;
    aspect-ratio: 3 / 4;
    background-color: #f5f5f5;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.2s cubic-bezier(0.2, 1, 0.3, 1);
}

.product-card:hover img {
    transform: scale(1.08);
}

.product-info {
    padding: 25px 0;
    text-align: left;
}

.product-category {
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #888;
    margin-bottom: 8px;
}

.product-name {
    font-family: 'Tenor Sans', serif;
    font-size: 18px;
    margin-bottom: 10px;
}

.product-price {
    font-weight: 300;
    font-size: 16px;
}

.add-to-cart {
    margin-top: 15px;
    width: 100%;
    background: var(--accent-color);
    color: white;
    border: none;
    padding: 15px;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 11px;
    cursor: pointer;
    transition: 0.3s;
}

.add-to-cart:hover {
    background: #444;
}
</style>
</head>
<body>

<div class="header">
    <div class="logo" onclick="window.location.href='index.php'">AESTHETIC</div>

    <div class="cart-icon" onclick="window.location.href='cart.php'">
        🛒
        <span id="cartCount">0</span>
    </div>
</div>

<div class="container">
    <div class="product-grid">

        <?php if(empty($products)): ?>
            <p style="grid-column: 1/-1; text-align: center; padding: 40px;">No products available. Please check back later.</p>
        <?php else: ?>
            <?php foreach($products as $product): ?>

            <div class="product-card">

                <div class="product-image">
                    <img src="<?php echo $product['image_url'] ?: 'https://via.placeholder.com/500x700'; ?>">
                </div>

                <div class="product-info">
                    <div class="product-category">
                        <?php echo htmlspecialchars($product['category_name']); ?>
                    </div>

                    <div class="product-name">
                        <?php echo htmlspecialchars($product['product_name']); ?>
                    </div>

                <div class="product-price">
                    ₱<?php echo number_format($product['price'], 2); ?>
                </div>

                <button class="add-to-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                    Add to Bag
                </button>
            </div>

        </div>

            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

<script>
function addToCart(productId) {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'product_id=' + productId
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('cartCount').textContent = data.cartCount;
            alert("Added to cart!");
        }
    });
}

fetch('get_cart_count.php')
.then(r => r.json())
.then(data => document.getElementById('cartCount').textContent = data.count);
</script>

</body>
</html>

<?php $conn->close(); ?>
