<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

include("connection.php");
session_start();

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['stallId']) || !isset($data['vendorId']) || !isset($data['layoutId'])) {
    echo json_encode(["success" => false, "message" => "Missing required parameters."]);
    exit;
}

$stallId = intval($data['stallId']);
$vendorId = intval($data['vendorId']);
$layoutId = intval($data['layoutId']);
$bookingDate = date('Y-m-d');

// Get Organizer ID from Layout
$query = "
    SELECT o.Organizer_id 
    FROM layout l
    JOIN exhibition e ON l.Exhibition_id = e.Exhibition_id
    JOIN organizer o ON e.Organizer_id = o.Organizer_id
    WHERE l.Layout_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $layoutId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Organizer not found for this layout."]);
    exit;
}
$row = $result->fetch_assoc();
$organizerId = $row['Organizer_id'];

// Prevent booking if already booked
$checkStmt = $conn->prepare("SELECT Status FROM stalls WHERE Stall_id = ?");
$checkStmt->bind_param("i", $stallId);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {
    $row = $checkResult->fetch_assoc();
    if (strtolower($row['Status']) === 'booked') {
        echo json_encode(["success" => false, "message" => "This stall is already booked. Please select a different one."]);
        exit;
    }
}

//  Check if a pending request already exists
$checkPendingBooking = "SELECT * FROM booking WHERE Stall_id = ? AND Status='pending'";
$bookingStmt = $conn->prepare($checkPendingBooking);
$bookingStmt->bind_param("i", $stallId);
$bookingStmt->execute();
$bookingResult = $bookingStmt->get_result();

if ($bookingResult->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Booking already requested and pending approval.']);
    exit();
}

// Insert Booking Request
$stmt = $conn->prepare("
    INSERT INTO booking (Stall_id, Vendor_id, Organizer_id, Status, Booking_date)
    VALUES (?, ?, ?, 'pending', ?)
");
$stmt->bind_param("iiis", $stallId, $vendorId, $organizerId, $bookingDate);

if ($stmt->execute()) {

    //  Get vendor name
    $vendorQuery = $conn->prepare("SELECT User_Name FROM vendor WHERE Vendor_id = ?");
    $vendorQuery->bind_param("i", $vendorId);
    $vendorQuery->execute();
    $vendorResult = $vendorQuery->get_result();
    $vendorName = ($vendorResult->num_rows > 0) ? $vendorResult->fetch_assoc()['User_Name'] : "Vendor $vendorId";

    echo json_encode([
        "success" => true,
        "message" => "Booking request sent. Pending approval.",
        "stallId" => $stallId,
        "vendorName" => $vendorName,
        "provisional" => true
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Booking failed."]);
}
?>
