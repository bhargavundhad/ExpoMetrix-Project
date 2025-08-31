<?php
session_start();
include("connection.php"); // your DB connection

$organizerId = $_SESSION['organizer_id'];

// Get pending booking requests directly from the booking table
$query = "SELECT b.Booking_id, b.Stall_id, b.Vendor_id, b.Booking_date, v.User_Name, s.Layout_id 
          FROM booking b 
          JOIN vendor v ON b.Vendor_id = v.Vendor_id 
          JOIN stalls s ON b.Stall_id = s.Stall_id
          JOIN layout l ON s.Layout_id = l.Layout_id
          JOIN exhibition e ON l.Exhibition_id = e.Exhibition_id
          WHERE b.Organizer_id = $organizerId AND b.Status = 'pending' 
          ORDER BY b.Booking_date DESC";

$result = mysqli_query($conn, $query);

$notifications = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Get exhibition name for better context
    $layoutId = $row["Layout_id"];
    $exhibitionQuery = "SELECT e.Exhibition_Name 
                      FROM exhibition e 
                      JOIN layout l ON e.Exhibition_id = l.Exhibition_id 
                      WHERE l.Layout_id = $layoutId";
    $exhibitionResult = mysqli_query($conn, $exhibitionQuery);
    $exhibitionData = mysqli_fetch_assoc($exhibitionResult);
    $exhibitionName = $exhibitionData ? $exhibitionData["Exhibition_Name"] : "Unknown Exhibition";
    
    $notifications[] = [
        "id" => $row["Booking_id"],
        "message" => "New booking request from {$row["User_Name"]} (Vendor ID: {$row["Vendor_id"]}) for Stall {$row["Stall_id"]} in {$exhibitionName}",
        "booking_id" => $row["Booking_id"],
        "created_at" => $row["Booking_date"]
    ];
}

echo json_encode($notifications);
?>