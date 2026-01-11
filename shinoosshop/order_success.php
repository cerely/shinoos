<?php
require_once __DIR__ . '/config.php';

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if($orderId > 0) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Aesthetic Store</title>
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
        
        .success-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        
        .success-box {
            background: white;
            padding: 60px 40px;
            border-radius: 8px;
            text-align: center;
            max-width: 500px;
        }
        
        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        .success-title {
            font-size: 32px;
            font-weight: 300;
            margin-bottom: 15px;
        }
        
        .order-number {
            color: #666;
            margin-bottom: 10px;
        }
        
        .success-message {
            color: #999;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .back-btn {
            display: inline-block;
            padding: 12px 40px;
            background: #000;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            letter-spacing: 1px;
        }
        
        .back-btn:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">AESTHETIC</div>
    </div>
    
    <div class="success-container">
        <div class="success-box">
            <div class="success-icon">✓</div>
            <h1 class="success-title">Order Confirmed!</h1>
            <?php if($order): ?>
                <p class="order-number">Order #<?php echo $orderId; ?></p>
                <p class="success-message">
                    Thank you for your purchase, <?php echo htmlspecialchars($order['customer_name']); ?>!<br>
                    A confirmation email has been sent to <?php echo htmlspecialchars($order['customer_email']); ?>.
                </p>
            <?php endif; ?>
            <a href="index.php" class="back-btn">Continue Shopping</a>
        </div>
    </div>
</body>
</html>