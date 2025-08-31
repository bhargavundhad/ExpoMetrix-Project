<?php
header('Content-Type: application/json');

$dbHost = getenv('DB_HOST');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');
$dbName = getenv('DB_NAME');

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("
        SELECT 
            l.Layout_id,
            e.Exhibition_Name,
            e.Types,
            e.From_date,
            e.To_date,
            v.Venue_name,
            v.Location
        FROM layout l
        JOIN exhibition e ON l.Exhibition_id = e.Exhibition_id
        JOIN venues v ON e.Venue_id = v.Venue_id
        ORDER BY l.Layout_id DESC
    ");

    $layouts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'layouts' => $layouts]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>
