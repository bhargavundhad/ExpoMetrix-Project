<?php
session_start();
include("connection.php"); // Make sure this connects to your DB

$venue_id = $_SESSION['venue_id'] ?? null;
$org_id = $_SESSION['organizer_id'] ?? null;


if (!$venue_id) {
  echo "Venue ID not found. Please add a venue first.";
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $exhibition_name = $_POST['exhibition_name'];
  $types = $_POST['types'];
  $from_date = $_POST['from_date'];
  $to_date = $_POST['to_date'];


  $sql = "INSERT INTO Exhibition (Venue_id, Organizer_id, Exhibition_Name, Types, From_date, To_date)
            VALUES (?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("iissss", $venue_id, $org_id, $exhibition_name, $types, $from_date, $to_date);

  if ($stmt->execute()) {
    echo "Exhibition added successfully!";
    header("Location: organizer_dashboard.html");
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Add Exhibition</title>
  <link rel="shortcut icon" href="logowebsite.jpeg">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: rgba(0, 0, 0, 0.4);
      /* for modal backdrop */
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .modal {
      background-color: #fff;
      border-radius: 12px;
      padding: 30px 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      width: 500px;
      position: relative;
    }

    .modal h2 {
      color: #315343;
      margin-top: 0;
      font-size: 22px;
    }

    .modal label {
      display: block;
      margin: 16px 0 6px;
      color: #333;
      font-weight: 600;
    }

    .modal input[type="text"],
    .modal input[type="number"] {
      width: 100%;
      padding: 10px 12px;
      font-size: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }

    .modal .buttons {
      display: flex;
      justify-content: flex-end;
      margin-top: 25px;
      gap: 10px;
    }

    .cancel-btn {
      background-color: #F5C01E;
      color: #1d1d1d;
      border: none;
      padding: 10px 20px;
      font-size: 15px;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
    }

    .save-btn {
      background-color: #315343;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 15px;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
    }

    .close-btn {
      position: absolute;
      right: 20px;
      top: 15px;
      font-size: 20px;
      cursor: pointer;
      color: #999;
    }

    .close-btn:hover {
      color: #000;
    }
  </style>
</head>

<body>

  <div class="modal">
    <span class="close-btn" onclick="window.history.back()">×</span>
    <h2>Add Exhibition</h2>
    <form method="POST" action="add_exhibition.php">
      <label for="exhibition_name">Exhibition Name:</label>
      <input type="text" name="exhibition_name" required>

      <label for="types">Types:</label>
      <input type="text" name="types" required>

      <label for="from_date">From Date (YYYY-MM-DD HH:MM:SS):</label>
      <input type="date" name="from_date" id="from_date" required>

      <label for="to_date">To Date (YYYY-MM-DD HH:MM:SS):</label>
      <input type="date" name="to_date" id="to_date" required disabled>

      <div class="buttons">
        <button type="button" class="cancel-btn" onclick="window.history.back()">Cancel</button>
        <button type="submit" class="save-btn">Save Exhibition</button>
      </div>
    </form>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const fromDateInput = document.getElementById("from_date");
      const toDateInput = document.getElementById("to_date");

      const today = new Date();
      today.setHours(0, 0, 0, 0);

      // Minimum from_date = tomorrow
      const minFromDate = new Date(today);
      minFromDate.setDate(minFromDate.getDate() + 1);
      const formattedMinFromDate = minFromDate.toISOString().split('T')[0];

      fromDateInput.setAttribute("min", formattedMinFromDate);
      toDateInput.disabled = true;

      fromDateInput.addEventListener("change", function() {
        if (this.value) {
          const selectedFromDate = new Date(this.value);
          selectedFromDate.setDate(selectedFromDate.getDate() + 1);
          const minToDate = selectedFromDate.toISOString().split('T')[0];

          toDateInput.disabled = false;
          toDateInput.value = "";
          toDateInput.setAttribute("min", minToDate);
        } else {
          toDateInput.disabled = true;
        }
      });

      document.querySelector("form").addEventListener("submit", function(e) {
        const fromDate = new Date(fromDateInput.value);
        const toDate = new Date(toDateInput.value);

        const minAllowedFromDate = new Date(today);
        minAllowedFromDate.setDate(minAllowedFromDate.getDate() + 1);

        if (fromDate < minAllowedFromDate) {
          alert("From Date must be after today's date.");
          e.preventDefault();
        } else if (toDate <= fromDate) {
          alert("To Date must be after From Date.");
          e.preventDefault();
        }
      });
    });
  </script>



</body>

</html>