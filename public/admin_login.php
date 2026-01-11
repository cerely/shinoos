<?php
session_start();
require_once __DIR__ . '/db_connect.php';


$error = '';
$success = '';

// Check if logged out
if(isset($_GET['logout'])) {
    $success = 'You have been successfully logged out.';
}

// Check if already logged in
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: orders_admin.php");
    exit();
}

// Handle login
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(!$dbConnected) {
        $error = $dbError ?? "Database connection error";
    } else {
        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];
        
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            
            // Compare plaintext password
            if ($password == $admin['password_hash']) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                
                header("Location: orders_admin.php");
                exit();
            } else {
                $error = "Invalid username or password";
            }
        } else {
            $error = "Invalid username or password";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Maria's Kitchen</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d62839;
            --primary-dark: #b71c2c;
            --bg-soft: #fdfcfb;
            --glass: rgba(255, 255, 255, 0.95);
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--bg-soft);
            color: #2d3436;
        }

        /* Hero Background with Pattern */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(214, 40, 57, 0.08) 0%, rgba(255,255,255,1) 100%),
                        url('https://www.transparenttextures.com/patterns/cubes.png');
            padding: 20px;
        }

        .login-card {
            background: var(--glass);
            padding: 50px 40px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            max-width: 420px;
            width: 100%;
            position: relative;
            border: 1px solid rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
        }

        /* Floating Icon Section */
        .login-icon {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-size: 2.2rem;
            box-shadow: 0 10px 25px rgba(214, 40, 57, 0.3);
            border: 4px solid white;
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-header h2 {
            color: #1a1a1a;
            font-weight: 700;
            margin: 0 0 10px;
            font-size: 1.8rem;
        }

        .login-header p {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin: 0;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #4a4a4a;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #edf2f7;
            border-radius: 14px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background: #fcfcfc;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(214, 40, 57, 0.1);
        }

        /* Button & Feedback */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(214, 40, 57, 0.25);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(214, 40, 57, 0.35);
        }

        .error-message {
            background: #fff5f5;
            color: #c53030;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 0.9rem;
            border: 1px solid #feb2b2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .success-banner {
            background: #f0fff4;
            color: #2f855a;
            border: 1px solid #c6f6d5;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* Utility Links */
        .default-creds {
            background: #fefcbf;
            border: 1px solid #faf089;
            padding: 15px;
            border-radius: 12px;
            margin-top: 30px;
            font-size: 0.85rem;
            color: #744210;
            line-height: 1.5;
        }

        .back-link {
            text-align: center;
            margin-top: 25px;
        }

        .back-link a {
            color: #95a5a6;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .back-link a:hover {
            color: var(--primary);
        }

        .security-note {
            text-align: center;
            margin-top: 25px;
            font-size: 0.75rem;
            color: #bdc3c7;
            letter-spacing: 0.5px;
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
            <a href="admin_login.php" class="nav-link active">Admin</a>
        </nav>
    </div>
</header>

<div class="login-container">
    <div class="login-card">
        <div class="login-icon">🔐</div>
        
        <div class="login-header">
            <h2>Admin Access</h2>
            <p>Control panel for Maria's Kitchen</p>
        </div>

        <?php if($success): ?>
            <div class="success-banner">
                ✅ <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="error-message">
                <span>⚠️</span> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus placeholder="Admin ID">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="login-btn">Secure Login</button>
        </form>

        <div class="default-creds">
            <strong>Maintenance Note:</strong><br>
            Standard ID: <code>admin</code><br>
            Access Key: <code>123admin</code>
        </div>

        <div class="back-link">
            <a href="index.php">← Return to Storefront</a>
        </div>

        <div class="security-note">
            ENCRYPTED SESSION • AUTHORIZED PERSONNEL ONLY
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2024 Maria's Kitchen • Serving authentic Filipino cuisine with love 💗</p>
</footer>

</body>
</html>