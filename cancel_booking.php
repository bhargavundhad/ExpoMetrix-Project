<?php
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bookingId'])) {
    $bookingId = (int) $_POST['bookingId'];

    // First, get the stall ID related to the booking
    $getStall = $conn->query("SELECT Stall_id FROM booking WHERE Booking_id = $bookingId");
    
    if ($getStall && $getStall->num_rows > 0) {
        $row = $getStall->fetch_assoc();
        $stallId = (int) $row['Stall_id'];

        // Delete the booking
        $conn->query("DELETE FROM booking WHERE Booking_id = $bookingId");

        // Set the stall status back to 'available'
        $conn->query("UPDATE stalls SET Status = 'available' WHERE Stall_id = $stallId");

        header("Location: notifications.php");
        exit();
    } else {
        echo "Invalid booking ID.";
    }
}
?>
