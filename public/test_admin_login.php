<?php
require_once __DIR__ . '/db_connect.php';


$username = 'admin';

$stmt = $conn->prepare("SELECT username, password_hash FROM admin_users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

var_dump($row);

echo "<br><br>";

echo "Hash matches 123admin? ";
var_dump(password_verify("123admin", $row['password_hash']));
