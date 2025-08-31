<?php
session_start();
include 'connection.php';

header('Content-Type: application/json');

// Step 1: Ensure organizer is logged in
if (!isset($_SESSION['organizer_id'])) {
    echo json_encode(['error' => 'Unauthorized', 'session' => $_SESSION]);
    exit;
}

$organizerId = $_SESSION['organizer_id'];

// Step 2: Fetch booking requests
$sql = "SELECT b.Booking_id, b.Vendor_id, b.Stall_id, b.Booking_date, v.User_Name
        FROM booking b
        LEFT JOIN vendor v ON b.Vendor_id = v.Vendor_id
        WHERE b.Organizer_id = ? AND b.Status = 'pending'";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['error' => 'SQL Prepare failed', 'mysqli_error' => $conn->error]);
    exit;
}

$stmt->bind_param("i", $organizerId);

if (!$stmt->execute()) {
    echo json_encode(['error' => 'SQL Execution failed', 'mysqli_error' => $stmt->error]);
    exit;
}

$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode($requests);
?>
