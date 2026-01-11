<?php
$databaseUrl = "postgresql://postgres:YOUR_PASSWORD@db.voqbcswxgqtdaozmhvjr.supabase.co:5432/postgres";

$db = parse_url($databaseUrl);

try {
    $conn = new PDO(
        "pgsql:host={$db['host']};port={$db['port']};dbname=" . ltrim($db['path'], '/'),
        $db['user'],
        $db['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die($e->getMessage());
}
?>
