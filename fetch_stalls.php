<?php
header('Content-Type: application/json');
include("connection.php"); // adjust if needed

try {
  $sql = "
    SELECT 
      s.Stall_id,
      s.Layout_id,
      s.Stall_type,
      s.Size,
      s.Price,
      s.Status,
      l.Exhibition_id,
      e.From_date,
      e.To_date
    FROM stalls s
    JOIN layout l ON s.Layout_id = l.Layout_id
    JOIN exhibition e ON l.Exhibition_id = e.Exhibition_id
  ";

  $result = $conn->query($sql);

  $stalls = [];
  while ($row = $result->fetch_assoc()) {
    $stalls[] = $row;
  }

  echo json_encode(["success" => true, "stalls" => $stalls]);
} catch (Exception $e) {
  echo json_encode(["success" => false, "message" => "Server error"]);
}
?>
