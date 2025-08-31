<?php
session_start();
include 'connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['organizer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Organizer not logged in']);
    exit;
}

$organizer_id = $_SESSION['organizer_id'];

$query = "
    SELECT l.Layout_id, l.layout_json
    FROM layout l
    INNER JOIN exhibition e ON l.Exhibition_id = e.Exhibition_id
    WHERE e.Organizer_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $organizer_id);
$stmt->execute();
$result = $stmt->get_result();

$layouts = [];
while ($row = $result->fetch_assoc()) {
    $layouts[] = $row;
}

echo json_encode([
    'success' => true,
    'layouts' => $layouts
]);
?>
