<?php
header('Content-Type: application/json');

require_once '../config.php';

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES    => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Connection failed']);
    exit;
}

$q = $_GET['q'] ?? '';
$lang = preg_replace('/[^a-zA-Z0-9]/', '', $_GET['lang'] ?? 'ko'); // Sanitize lang input

if (empty($q)) {
    echo json_encode(['results' => []]);
    exit;
}

// 1. Get all IDs in official order to calculate slide index
// index.html products are from data/products.json which follows id DESC (loaded in admin)
$all_stmt = $pdo->query('SELECT id FROM products ORDER BY id DESC');
$all_ids = $all_stmt->fetchAll(PDO::FETCH_COLUMN);
$id_to_index = array_flip($all_ids);

// 2. Search with weighting & grouping
// Level 1: code exact (100 pts)
// Level 2: title exact (80 pts)
// Level 3: title contains (50 pts)
// Level 4: fallback partial code (30 pts)

$exact_q = $q;
$like_q = "%$q%";
$title_path = "$.$lang.title";

$sql = "
SELECT *,
    (CASE 
        WHEN code = :exact_q1 THEN 100
        WHEN JSON_VALID(translations) AND JSON_UNQUOTE(JSON_EXTRACT(translations, '$title_path')) = :exact_q2 THEN 80
        WHEN JSON_VALID(translations) AND JSON_UNQUOTE(JSON_EXTRACT(translations, '$title_path')) LIKE :like_q1 THEN 50
        WHEN code LIKE :like_q2 THEN 30
        ELSE 0
    END) as rank
FROM products
WHERE (
    code LIKE :like_q3
    OR (JSON_VALID(translations) AND JSON_UNQUOTE(JSON_EXTRACT(translations, '$title_path')) LIKE :like_q4)
";

// Similarity: splitting keywords by space
$terms = explode(' ', $q);
if (count($terms) > 1) {
    foreach ($terms as $i => $term) {
        if (strlen($term) < 1) continue;
        $sql .= " OR JSON_UNQUOTE(JSON_EXTRACT(translations, '$title_path')) LIKE :term_$i";
    }
}
$sql .= ") GROUP BY id HAVING rank > 0 ORDER BY rank DESC, id DESC LIMIT 10";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':exact_q1', $exact_q);
$stmt->bindValue(':exact_q2', $exact_q);
$stmt->bindValue(':like_q1', $like_q);
$stmt->bindValue(':like_q2', $like_q);
$stmt->bindValue(':like_q3', $like_q);
$stmt->bindValue(':like_q4', $like_q);

if (count($terms) > 1) {
    foreach ($terms as $i => $term) {
        if (strlen($term) < 1) continue;
        $stmt->bindValue(":term_$i", "%$term%");
    }
}

$stmt->execute();
$results = $stmt->fetchAll();

foreach ($results as &$r) {
    $r['translations'] = json_decode($r['translations'], true);
    $r['slide_index'] = $id_to_index[$r['id']] ?? -1;
}

echo json_encode(['results' => $results]);
