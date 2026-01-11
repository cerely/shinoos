<?php
// ========== BASE URL CONFIGURATION ==========
// Change this based on your deployment environment
// Local: /biensproject/
// Production: / (if deployed to root) or /yourappname/

define('BASE_URL', '/biensproject/');
define('SHOP_URL', BASE_URL . 'shinoosshop/');

// Database connection (local development defaults)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "shinoos";       // change as needed (your database)

// Enable automatic DB and table creation (toggle for production)
define('AUTO_CREATE_DATABASE', true);
define('AUTO_CREATE_TABLES', true);

$dbConnected = false;
$dbError = '';

// Connect to MySQL server (no DB selected) to allow CREATE DATABASE
$serverConn = new mysqli($host, $user, $pass);
if ($serverConn->connect_error) {
    $dbError = "Server connection failed: " . $serverConn->connect_error;
    $dbConnected = false;
} else {
    // Create database if requested
    if(defined('AUTO_CREATE_DATABASE') && AUTO_CREATE_DATABASE) {
        $createSql = "CREATE DATABASE IF NOT EXISTS `" . $db . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
        if(!$serverConn->query($createSql)) {
            $dbError = "Create database failed: " . $serverConn->error;
        } else {
            // Database created/exists, close server connection
            $serverConn->close();
        }
    }

    // Now connect selecting the database
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        $dbError = "DB connection failed: " . $conn->connect_error;
        $dbConnected = false;
    } else {
        $dbConnected = true;

        // Create required tables if enabled
        if(defined('AUTO_CREATE_TABLES') && AUTO_CREATE_TABLES) {
            $dbCreateErrors = [];

            function create_tables($conn, &$errors) {
                $queries = [];

                // Unified orders table to support both shop and kitchen apps
                $queries[] = "CREATE TABLE IF NOT EXISTS orders (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    order_number VARCHAR(50) UNIQUE,
                    customer_name VARCHAR(100) NOT NULL,
                    phone VARCHAR(20),
                    email VARCHAR(100),
                    customer_email VARCHAR(100),
                    address TEXT,
                    notes TEXT,
                    subtotal DECIMAL(10,2),
                    delivery_fee DECIMAL(10,2) DEFAULT 0,
                    total DECIMAL(10,2),
                    total_amount DECIMAL(10,2),
                    discount DECIMAL(10,2) DEFAULT 0,
                    tax DECIMAL(10,2) DEFAULT 0,
                    status ENUM('pending','preparing','delivering','completed','cancelled') DEFAULT 'pending',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_order_number (order_number),
                    INDEX idx_status (status),
                    INDEX idx_created_at (created_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                $queries[] = "CREATE TABLE IF NOT EXISTS order_items (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    order_id INT NOT NULL,
                    item_name VARCHAR(100),
                    product_id INT,
                    quantity INT NOT NULL,
                    price DECIMAL(10,2),
                    subtotal DECIMAL(10,2) NOT NULL,
                    INDEX idx_order_id (order_id),
                    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                $queries[] = "CREATE TABLE IF NOT EXISTS admin_users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password_hash VARCHAR(255) NOT NULL,
                    email VARCHAR(100),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                $queries[] = "CREATE TABLE IF NOT EXISTS categories (
                    category_id INT AUTO_INCREMENT PRIMARY KEY,
                    category_name VARCHAR(100) NOT NULL,
                    description TEXT,
                    image_url VARCHAR(255),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                $queries[] = "CREATE TABLE IF NOT EXISTS products (
                    product_id INT AUTO_INCREMENT PRIMARY KEY,
                    product_name VARCHAR(100) NOT NULL,
                    description TEXT,
                    price DECIMAL(10,2) NOT NULL DEFAULT 0,
                    image_url VARCHAR(255),
                    stock_quantity INT DEFAULT 0,
                    category_id INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (category_id) REFERENCES categories(category_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                $queries[] = "CREATE TABLE IF NOT EXISTS users (
                    user_id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    password_hash VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                foreach($queries as $q) {
                    if(!$conn->query($q)) {
                        $errors[] = $conn->error;
                    }
                }

                // Insert a default admin user if none exist
                $check = $conn->query("SELECT COUNT(*) AS c FROM admin_users");
                if($check) {
                    $row = $check->fetch_assoc();
                    if(intval($row['c']) === 0) {
                        // Insert default admin user with plaintext password
                        $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, email) VALUES (?, ?, ?)");
                        if($stmt) {
                            $u = 'admin'; $pw = '123admin'; $e = 'admin@local';
                            $stmt->bind_param('sss', $u, $pw, $e);
                            $stmt->execute();
                            $stmt->close();
                        }
                    }
                }

                // Insert sample products if none exist
                $checkProducts = $conn->query("SELECT COUNT(*) AS c FROM products");
                if($checkProducts) {
                    $pRow = $checkProducts->fetch_assoc();
                    if(intval($pRow['c']) === 0) {
                        // Insert categories first
                        $categories = [
                            [1, 'Clothing', 'Trendy and aesthetic clothing'],
                            [2, 'Accessories', 'Stylish accessories to complete your look'],
                            [3, 'Home Decor', 'Beautiful items for your space']
                        ];
                        
                        foreach($categories as $cat) {
                            $stmt = $conn->prepare("INSERT INTO categories (category_id, category_name, description) VALUES (?, ?, ?)");
                            if($stmt) {
                                $stmt->bind_param('iss', $cat[0], $cat[1], $cat[2]);
                                $stmt->execute();
                                $stmt->close();
                            }
                        }

                        // Insert products
                        $products = [
                            [1, 'Oversized Tee', 'Comfortable oversized cotton t-shirt', 29.99, 'https://i.pinimg.com/736x/f9/ce/e0/f9cee0f48f86b296c9758cf8498eb726.jpg', 50, 1],
                            [2, 'Aesthetic Hoodie', 'Soft fleece hoodie with minimalist design', 49.99, 'https://i.pinimg.com/1200x/15/9e/b4/159eb4caf9e2d299d08adf1acb45b9ba.jpg', 30, 1],
                            [3, 'Silver Chain Necklace', 'Delicate silver chain necklace', 24.99, 'https://i.pinimg.com/1200x/2e/54/cd/2e54cdf113123699492ea42a81f748a9.jpg', 100, 2],
                            [4, 'Canvas Tote Bag', 'Eco-friendly canvas tote', 19.99, 'https://i.pinimg.com/736x/d9/a5/4f/d9a54fc515c0dbdcff84a4f5c816bc9b.jpg', 75, 2],
                            [5, 'LED Strip Lights', 'Color changing LED lights', 34.99, 'https://i.pinimg.com/736x/f8/6b/62/f86b62f633a852b8da8ad4b857d666ee.jpg', 40, 3],
                            [6, 'Minimalist Ceramic Vase', 'Handcrafted matte ceramic vase', 45.00, 'https://i.pinimg.com/736x/b4/b9/c6/b4b9c6eb87c9f805a86b27c825145774.jpg', 15, 3],
                            [7, 'Linen Bed Sheets', 'Breathable organic linen set', 120.00, 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800', 10, 3],
                            [8, 'Abstract Wall Art', 'Neutral tones oil painting print', 65.00, 'https://i.pinimg.com/736x/45/69/d3/4569d3358d9cc503094135a7ee771213.jpg', 20, 3],
                            [9, 'Gold Rimmed Glasses', 'Blue light blocking stylish frames', 35.00, 'https://i.pinimg.com/1200x/d8/eb/79/d8eb79f9984667d140aa6dbb19b0c139.jpg', 40, 2],
                            [10, 'Silk Hair Scrunchie', 'Gentle on hair, 100% mulberry silk', 12.00, 'https://i.pinimg.com/736x/70/9b/5d/709b5ddbfc9c0575d5403ff2a83ee89f.jpg', 100, 2],
                            [11, 'Structured Blazer', 'Tailored fit in oat milk color', 89.00, 'https://i.pinimg.com/736x/cb/5c/90/cb5c90176eaa2146c7cf9f7789fa1513.jpg', 12, 1]
                        ];
                        
                        foreach($products as $prod) {
                            $stmt = $conn->prepare("INSERT INTO products (product_id, product_name, description, price, image_url, stock_quantity, category_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
                            if($stmt) {
                                $stmt->bind_param('issdsii', $prod[0], $prod[1], $prod[2], $prod[3], $prod[4], $prod[5], $prod[6]);
                                $stmt->execute();
                                $stmt->close();
                            }
                        }
                    }
                }
                // NOTE: removed automatic image overrides to preserve original seeded image URLs
            }

            create_tables($conn, $dbCreateErrors);
            if(!empty($dbCreateErrors)) {
                // expose errors for debugging (you may log this instead)
                $dbCreateStatus = implode("; ", $dbCreateErrors);
            } else {
                $dbCreateStatus = 'ok';
            }
        }
    }
}

