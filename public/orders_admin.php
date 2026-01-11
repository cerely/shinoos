<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
require_once __DIR__ . '/db_connect.php';


$dbError = null;

// Handle status update
if(isset($_POST['update_status'])) {
    if(!$dbConnected) {
        $dbError = "Database connection error - cannot update status";
    } else {
        $orderId = intval($_POST['order_id']);
        $newStatus = $conn->real_escape_string($_POST['status']);
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $orderId);
        $stmt->execute();
        $stmt->close();
        header("Location: orders_admin.php?updated=1");
        exit();
    }
}

// Search and filter
$searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$statusFilter = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$query = "SELECT * FROM orders WHERE 1=1";
if($searchTerm) {
    $query .= " AND (order_number LIKE '%$searchTerm%' OR customer_name LIKE '%$searchTerm%' OR phone LIKE '%$searchTerm%' OR email LIKE '%$searchTerm%')";
}
if($statusFilter) {
    $query .= " AND status = '$statusFilter'";
}
$query .= " ORDER BY created_at DESC";
$result = $conn->query($query);

// Statistics
$statsQuery = "SELECT COUNT(*) as total_orders, SUM(total) as total_revenue, 
               SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
               SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders FROM orders";
$stats = $conn->query($statsQuery)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria's Kitchen | Executive Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --primary: #d62839;
            --primary-dark: #b71c2c;
            --accent: #f9d423;
            --bg-light: #fdfcfb;
            --text-main: #2d3436;
            --glass: rgba(255, 255, 255, 0.95);
            --dark: #1a1a2e;
            --gray: #6c757d;
            --success: #4ade80;
            --warning: #fbbf24;
            --info: #60a5fa;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #d62839 0%, #b71c2c 100%);
            color: var(--text-main);
            margin: 0;
            display: flex;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: drift 60s linear infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes drift {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* Glassmorphism Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 10;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 50px;
            padding: 0 10px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 20px rgba(214, 40, 57, 0.4);
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .nav-item {
            padding: 16px 20px;
            border-radius: 16px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-item.active::before {
            transform: scaleY(1);
        }

        .nav-item:hover:not(.active) {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 40px;
            position: relative;
            z-index: 1;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-title {
            color: white;
        }

        .header-title h2 {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 8px;
            letter-spacing: -1.5px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-title p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            font-weight: 500;
        }

        .user-pill {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 14px 24px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-weight: 700;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Premium KPI Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-card .label {
            color: var(--gray);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: block;
            margin-bottom: 12px;
        }

        .stat-card .value {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--text-main);
            display: block;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .stat-card .trend {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .trend.up {
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            color: #166534;
        }

        .trend.warning {
            background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
            color: #92400e;
        }

        .trend.info {
            background: linear-gradient(135deg, #a8edea 0%, #74ebd5 100%);
            color: #075985;
        }

        /* Premium Table Container */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .table-header {
            padding: 32px 40px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(248, 249, 250, 0.9));
        }

        .table-header h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-input {
            padding: 12px 20px;
            border-radius: 50px;
            border: 2px solid rgba(0, 0, 0, 0.08);
            width: 280px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        th {
            text-align: left;
            padding: 20px 40px;
            color: var(--gray);
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        tbody tr:hover {
            background: linear-gradient(135deg, rgba(214, 40, 57, 0.05), rgba(249, 212, 35, 0.05));
            transform: scale(1.01);
        }

        td {
            padding: 24px 40px;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .order-id {
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.1rem;
        }

        .customer-name {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 4px;
        }

        /* Premium Status Badges */
        .badge {
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: capitalize;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .badge-pending {
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
            color: #9a3412;
        }

        .badge-preparing {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af;
        }

        .badge-delivering {
            background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
            color: #6b21a8;
        }

        .badge-completed {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            color: #166534;
        }

        .badge-cancelled {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            color: #991b1b;
        }

        /* Premium Buttons */
        .btn-action {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: white;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(214, 40, 57, 0.3);
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(214, 40, 57, 0.4);
        }

        .btn-action:active {
            transform: translateY(0);
        }

        .btn-update {
            background: linear-gradient(135deg, rgba(100, 116, 139, 0.1), rgba(71, 85, 105, 0.1));
            color: var(--dark);
            box-shadow: none;
        }

        .btn-update:hover {
            background: linear-gradient(135deg, var(--text-main), #1a1a2e);
            color: white;
        }

        /* Premium Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 15, 30, 0.7);
            backdrop-filter: blur(12px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal.active {
            display: block;
        }

        .modal-content {
            background: white;
            max-width: 480px;
            margin: 120px auto;
            padding: 48px;
            border-radius: 32px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-close {
            position: absolute;
            right: 30px;
            top: 30px;
            cursor: pointer;
            font-size: 1.8rem;
            color: var(--gray);
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .modal-close:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--text-main);
            transform: rotate(90deg);
        }

        .modal-content h3 {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 24px;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .modal-select {
            width: 100%;
            padding: 16px 20px;
            border-radius: 16px;
            border: 2px solid rgba(0, 0, 0, 0.08);
            font-size: 1rem;
            font-weight: 600;
            margin: 24px 0;
            background: white;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .modal-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            font-size: 1rem;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo-container">
        <div class="logo-icon">🍳</div>
        <div class="logo-text">Maria's</div>
    </div>
    <a href="orders_admin.php" class="nav-item active">
        <span>📦</span> Orders
    </a>
    <a href="index.php" class="nav-item">
        <span>🏠</span> Storefront
    </a>
    <a href="#" class="nav-item">
        <span>📊</span> Reports
    </a>
    <a href="#" class="nav-item">
        <span>⚙️</span> Settings
    </a>
    <div style="margin-top: auto;">
        <a href="admin_logout.php" class="nav-item" style="color: rgba(239, 68, 68, 0.9);">
            <span>🚪</span> Logout
        </a>
    </div>
</div>

<div class="main-content">
    <div class="header-top">
        <div class="header-title">
            <h2>Kitchen Overview</h2>
            <p>Real-time order monitoring and performance analytics</p>
        </div>
        <div class="user-pill">
            <span>👋</span> Hello, <?= htmlspecialchars($_SESSION['admin_username']) ?>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="label">Total Orders</span>
            <span class="value"><?= $stats['total_orders'] ?></span>
            <span class="trend up">↑ 12% vs last week</span>
        </div>
        <div class="stat-card">
            <span class="label">Total Revenue</span>
            <span class="value">$<?= number_format($stats['total_revenue'], 2) ?></span>
            <span class="trend up">↑ 8% Today</span>
        </div>
        <div class="stat-card">
            <span class="label">In Preparation</span>
            <span class="value"><?= $stats['pending_orders'] ?></span>
            <span class="trend warning">⚠️ Attention required</span>
        </div>
        <div class="stat-card">
            <span class="label">Completed</span>
            <span class="value"><?= $stats['completed_orders'] ?></span>
            <span class="trend info">✨ Satisfied Customers</span>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h3>Order Log</h3>
            <form action="" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search orders..." value="<?= htmlspecialchars($searchTerm) ?>" class="search-input">
                <button type="submit" class="btn-action">Search</button>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Order Details</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Time</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div class="order-id">#<?= $row['order_number'] ?></div>
                        <div class="customer-name"><?= htmlspecialchars($row['customer_name']) ?></div>
                    </td>
                    <td>
                        <span class="badge badge-<?= $row['status'] ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td style="font-weight: 700; font-size: 1.05rem;">$<?= number_format($row['total'], 2) ?></td>
                    <td style="color: var(--gray);"><?= date('g:i A', strtotime($row['created_at'])) ?></td>
                    <td style="text-align: right;">
                        <button class="btn-action btn-update" onclick="openStatusModal(<?= $row['id'] ?>, '<?= $row['status'] ?>')">Update Status</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="statusModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h3>Update Order Status</h3>
        <form method="post">
            <input type="hidden" name="order_id" id="modalOrderId">
            <select name="status" id="modalStatus" class="modal-select">
                <option value="pending">Pending</option>
                <option value="preparing">Preparing</option>
                <option value="delivering">Out for Delivery</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <button type="submit" name="update_status" class="btn-action btn-submit">Confirm Change</button>
        </form>
    </div>
</div>

<script>
    function openStatusModal(orderId, currentStatus) {
        document.getElementById('modalOrderId').value = orderId;
        document.getElementById('modalStatus').value = currentStatus;
        document.getElementById('statusModal').style.display = 'block';
        setTimeout(() => {
            document.getElementById('statusModal').classList.add('active');
        }, 10);
    }
    
    function closeModal() {
        document.getElementById('statusModal').classList.remove('active');
        setTimeout(() => {
            document.getElementById('statusModal').style.display = 'none';
        }, 300);
    }
    
    window.onclick = function(event) {
        if (event.target.id === 'statusModal') {
            closeModal();
        }
    }
</script>

</body>
</html>