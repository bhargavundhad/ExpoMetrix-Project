<?php
include("connection.php"); // if your file includes connection this way

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookingId = $_POST['bookingId'];
    $newStatus = $_POST['newStatus'];

    // Update booking status
    $updateQuery = "UPDATE booking SET Status = ? WHERE Booking_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("si", $newStatus, $bookingId);
    $stmt->execute();

    if ($newStatus === 'Approved') {
        // Fetch the Stall_id for this booking
        $selectQuery = "SELECT Stall_id FROM booking WHERE Booking_id = ?";
        $stmt2 = $conn->prepare($selectQuery);
        $stmt2->bind_param("i", $bookingId);
        $stmt2->execute();
        $result = $stmt2->get_result();

        if ($row = $result->fetch_assoc()) {
            $stallId = $row['Stall_id'];

            // Update the status of the stall to 'booked'
            $updateStall = "UPDATE stalls SET Status = 'booked' WHERE Stall_id = ?";
            $stmt3 = $conn->prepare($updateStall);
            $stmt3->bind_param("i", $stallId);
            $stmt3->execute();
        }
    }
    echo "Booking status updated successfully!";
    $conn->close();
}
