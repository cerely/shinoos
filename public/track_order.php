<?php
session_start();
require_once __DIR__ . '/db_connect.php';


$orderData = null;
$orderItems = [];
$error = null;

if(!$dbConnected) {
    $error = $dbError ?? "Database connection error";
} elseif(isset($_GET['order']) || isset($_SESSION['last_order_id'])) {
    if(isset($_GET['order'])) {
        $orderNumber = $conn->real_escape_string($_GET['order']);
        $stmt = $conn->prepare("SELECT * FROM orders WHERE order_number = ?");
        $stmt->bind_param("s", $orderNumber);
    } else {
        $orderId = intval($_SESSION['last_order_id']);
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param("i", $orderId);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $orderData = $result->fetch_assoc();
        
        // Get order items
        $itemStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $itemStmt->bind_param("i", $orderData['id']);
        $itemStmt->execute();
        $orderItems = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $itemStmt->close();
    } else {
        $error = "Order not found";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - Maria's Kitchen</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d62839;
            --success: #28a745;
            --grey: #e0e0e0;
            --text-main: #2d3436;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdfcfb;
            color: var(--text-main);
            line-height: 1.6;
        }

        .track-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Search Section */
        .search-form {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            text-align: center;
            margin-bottom: 40px;
        }

        .search-form h2 {
            margin-bottom: 20px;
            font-weight: 700;
        }

        .search-form input {
            width: 100%;
            max-width: 400px;
            padding: 16px 24px;
            border: 2px solid var(--grey);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .search-form input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(214, 40, 57, 0.1);
        }

        /* Tracker Visuals */
        .order-status-tracker {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .status-steps {
            display: flex;
            justify-content: space-between;
            margin: 60px 0;
            position: relative;
        }

        /* The background line */
        .status-steps::before {
            content: '';
            position: absolute;
            top: 30px;
            left: 5%;
            right: 5%;
            height: 4px;
            background: var(--grey);
            z-index: 0;
        }

        .status-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .status-icon {
            width: 60px;
            height: 60px;
            background: white;
            border: 4px solid var(--grey);
            border-radius: 50%;
            color: #999;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.4rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .status-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #95a5a6;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Active/Completed States */
        .status-step.active .status-icon {
            border-color: var(--primary);
            color: var(--primary);
            transform: scale(1.1);
            animation: pulse 2s infinite;
        }

        .status-step.active .status-label {
            color: var(--primary);
        }

        .status-step.completed .status-icon {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .status-step.completed .status-label {
            color: var(--success);
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(214, 40, 57, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(214, 40, 57, 0); }
            100% { box-shadow: 0 0 0 0 rgba(214, 40, 57, 0); }
        }

        /* Info Grid */
        .order-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin: 40px 0;
        }

        .info-card {
            background: #f8fbfd;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #edf2f7;
        }

        .info-card h4 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 1.1rem;
            border-bottom: 2px solid rgba(214, 40, 57, 0.1);
            display: inline-block;
            padding-bottom: 5px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .info-item:last-child { border-bottom: none; }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th {
            text-align: left;
            padding: 15px;
            background: #f8f9fa;
            color: #666;
            font-size: 0.9rem;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .total-section {
            margin-top: 20px;
            padding: 20px;
            background: #fff9f9;
            border-radius: 12px;
        }

        .grand {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary);
        }

        .error-message {
            background: #fff5f5;
            color: #c53030;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid #feb2b2;
        }

        @media (max-width: 768px) {
            .order-info-grid { grid-template-columns: 1fr; }
            .status-steps { flex-direction: column; align-items: flex-start; gap: 30px; margin-left: 30px;}
            .status-steps::before { width: 4px; height: 80%; left: 30px; top: 10%; }
            .status-step { display: flex; align-items: center; gap: 20px; }
            .status-icon { margin: 0; }
        }
    </style>
</head>
<body>

<header>
    <div class="header-content">
        <h1>Maria's Kitchen</h1>

        <nav>
            <a href="index.php" class="active">Menu</a>
            <a href="track_order.php">Track Order</a>
            <a href="admin_login.php"><i class="fa-solid fa-user-gear"></i></a>
        </nav>
    </div>
</header>

<div class="container track-container">

    <div class="search-form">
        <h2>📍 Track Your Order</h2>
        <form method="get">
            <input type="text" name="order" placeholder="Order Number (e.g., MK20240115)" required>
            <button type="submit" class="submit-btn">Search Order</button>
        </form>
    </div>

    <?php if($error): ?>
    <div class="error-message">
        <h3>❌ <?= htmlspecialchars($error) ?></h3>
        <p>Please check your order number and try again.</p>
    </div>
    <?php endif; ?>

    <?php if($orderData): ?>
    <div class="card order-status-tracker">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap;">
            <div>
                <h2 style="font-size: 2rem; margin: 0;">Order #<?= htmlspecialchars($orderData['order_number']) ?></h2>
                <p style="color: #666;">Placed on <?= date('F j, Y g:i A', strtotime($orderData['created_at'])) ?></p>
            </div>
            <span class="status-badge status-<?= $orderData['status'] ?>">
                ● <?= ucfirst($orderData['status']) ?>
            </span>
        </div>

        <div class="status-steps">
            <div class="status-step <?= in_array($orderData['status'], ['pending', 'preparing', 'delivering', 'completed']) ? 'completed' : '' ?>">
                <div class="status-icon">📝</div>
                <div class="status-label">Placed</div>
            </div>
            
            <div class="status-step <?= in_array($orderData['status'], ['preparing', 'delivering', 'completed']) ? 'completed' : ($orderData['status'] == 'pending' ? 'active' : '') ?>">
                <div class="status-icon">👨‍🍳</div>
                <div class="status-label">Preparing</div>
            </div>
            
            <div class="status-step <?= in_array($orderData['status'], ['delivering', 'completed']) ? 'completed' : ($orderData['status'] == 'preparing' ? 'active' : '') ?>">
                <div class="status-icon">🚗</div>
                <div class="status-label">On Way</div>
            </div>
            
            <div class="status-step <?= $orderData['status'] == 'completed' ? 'completed' : ($orderData['status'] == 'delivering' ? 'active' : '') ?>">
                <div class="status-icon">✅</div>
                <div class="status-label">Arrived</div>
            </div>
        </div>

        <div class="order-info-grid">
            <div class="info-card">
                <h4>👤 Customer Details</h4>
                <div class="info-item">
                    <span>Name</span>
                    <strong><?= htmlspecialchars($orderData['customer_name']) ?></strong>
                </div>
                <div class="info-item">
                    <span>Phone</span>
                    <strong><?= htmlspecialchars($orderData['phone']) ?></strong>
                </div>
                <div class="info-item">
                    <span>Email</span>
                    <strong><?= htmlspecialchars($orderData['email']) ?></strong>
                </div>
            </div>
            
            <div class="info-card">
                <h4>📍 Delivery Info</h4>
                <div class="info-item">
                    <span>Address</span>
                    <strong><?= htmlspecialchars($orderData['address']) ?></strong>
                </div>
                <div class="info-item">
                    <span>Instructions</span>
                    <strong><?= $orderData['notes'] ? htmlspecialchars($orderData['notes']) : 'None' ?></strong>
                </div>
            </div>
        </div>

        <h3>🍽️ Order Summary</h3>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orderItems as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['item_name']) ?></strong></td>
                    <td style="text-align: center;"><?= $item['quantity'] ?></td>
                    <td style="text-align: right;">$<?= number_format($item['price'], 2) ?></td>
                    <td style="text-align: right;">$<?= number_format($item['subtotal'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <div class="info-item">
                <span>Subtotal</span>
                <span>$<?= number_format($orderData['subtotal'], 2) ?></span>
            </div>
            <div class="info-item">
                <span>Delivery Fee</span>
                <span><?= $orderData['delivery_fee'] > 0 ? '$' . number_format($orderData['delivery_fee'], 2) : 'FREE' ?></span>
            </div>
            <div class="info-item grand">
                <span>Total Amount</span>
                <span>$<?= number_format($orderData['total'], 2) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<footer>
    <p>&copy; 2024 Maria's Kitchen • Serving authentic Filipino cuisine with love 💗</p>
</footer>

</body>
</html>