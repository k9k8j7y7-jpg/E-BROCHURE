<?php
$host = '127.0.0.1';
$db   = 'e_brochure';
$user = 'root';
$pass = 'Xi!R:yFGC4N6';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass);
    $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as &$p) {
        $p['translations'] = json_decode($p['translations'], true);
    }
    file_put_contents('/opt/bitnami/apache2/htdocs/data/products.json', json_encode(['products' => $products], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "JSON Rebuilt Successfully\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
