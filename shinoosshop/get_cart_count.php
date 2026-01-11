<?php
require_once __DIR__ . '/config.php';

$count = 0;
if(isset($_SESSION['cart'])) {
    $count = array_sum($_SESSION['cart']);
}

echo json_encode(['count' => $count]);
?>