<?php
session_start();
include("connection.php");

if (!isset($_SESSION['username12']) || $_SESSION['role'] !== 'vendor') {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username12'];
$result = $conn->query("SELECT * FROM vendor WHERE User_Name='" . $conn->real_escape_string($username) . "'");
if ($result && $result->num_rows > 0) {
  $vendor = $result->fetch_assoc();
  $vendorId = $vendor['Vendor_id'];
} else {
  echo "<script>alert('Vendor info not found.'); window.location.href='login.php';</script>";
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Vendor Notifications</title>
  <link rel="shortcut icon" href="logowebsite.jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      background: #eff2f1;
      color: #333;
    }

    .dashboard {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      background: #3b5d50;
      width: 250px;
      padding: 20px;
      color: white;
    }

    .sidebar h2 {
      margin-bottom: 20px;
    }

    .menu {
      list-style: none;
      padding: 0;
    }

    .menu li {
      margin: 10px 0;
    }

    .menu li a {
      color: white;
      text-decoration: none;
      padding: 10px;
      display: block;
      border-radius: 5px;
    }

    .menu li a:hover {
      background-color: #314d43;
    }

    .content {
      flex: 1;
      background: white;
      padding: 40px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
    }

    .header .logo {
      font-size: 24px;
      font-weight: bold;
      color: #3b5d50;
    }

    .header nav a {
      margin-left: 20px;
      color: #3b5d50;
      font-weight: 500;
      text-decoration: none;
    }

    .notifications-section {
      max-width: 1000px;
      margin: auto;
    }

    .notification-card {
      background: #f8f8f8;
      border-left: 6px solid #f9bf29;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 10px;
    }

    .notification-card.approved {
      border-left-color: #2ecc71;
    }

    .notification-card.rejected {
      border-left-color: #e74c3c;
    }

    .notification-title {
      font-size: 18px;
      font-weight: 600;
      color: #3b5d50;
      margin-bottom: 8px;
    }

    .notification-time {
      font-size: 13px;
      color: #999;
      margin-bottom: 10px;
    }

    .notification-body {
      font-size: 15px;
      line-height: 1.6;
    }

    .cancel-btn {
      background: #e74c3c;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>ExpoMetrix Vendor</h2>
      <ul class="menu">
        <li><a href="vendor_dashboard.html#layout-explorer">Layout Explorer</a></li>
    </aside>
    <div class="content">
      <div class="header">
        <div class="logo">Vendor Dashboard</div>
        <nav>
          <a href="vendor_profile.php">Profile</a>
          <a href="notifications.php">Notifications</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>
      <div class="notifications-section">
        <h1>Notifications</h1>
        <?php
        $query = "
        SELECT b.*, s.Stall_type, s.Size, s.Price, s.Stall_id,
               e.Exhibition_Name, e.From_date, e.To_date,
               v.Venue_name, v.location
        FROM booking b
        JOIN stalls s ON b.Stall_id = s.Stall_id
        JOIN layout l ON s.Layout_id = l.Layout_id
        JOIN exhibition e ON l.Exhibition_id = e.Exhibition_id
        JOIN venues v ON e.Venue_id = v.Venue_id
        WHERE b.Vendor_id = $vendorId
        ORDER BY b.Booking_date DESC";

        $res = $conn->query($query);
        if (!$res) {
          echo "<p style='color:red;'>Query error: " . htmlspecialchars($conn->error) . "</p>";
        } elseif ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {
            $status = strtolower($row['Status']);
            $stallName = "Stall" . $row['Stall_id'];
            $bookingDate = date("d M Y", strtotime($row['Booking_date']));
        ?>
            <div class="notification-card <?= htmlspecialchars($status) ?>">
              <div class="notification-title">
                <?= htmlspecialchars($stallName) ?> — <strong style="text-transform: capitalize;"><?= htmlspecialchars($status) ?></strong>
              </div>
              <div class="notification-time">Requested on <?= $bookingDate ?></div>
              <div class="notification-body">
                <strong>Type:</strong> <?= htmlspecialchars($row['Stall_type']) ?> (<?= htmlspecialchars($row['Size']) ?> m²)<br>
                <strong>Price:</strong> ₹<?= htmlspecialchars($row['Price']) ?><br>
                <strong>Exhibition:</strong> <?= htmlspecialchars($row['Exhibition_Name']) ?><br>
                <strong>Venue:</strong> <?= htmlspecialchars($row['Venue_name']) ?> (<?= htmlspecialchars($row['location']) ?>)<br>
                <strong>Date:</strong> <?= date("d M Y", strtotime($row['From_date'])) ?> to <?= date("d M Y", strtotime($row['To_date'])) ?>
              </div>
              <?php if ($status === 'pending') : ?>
                <form method="POST" action="cancel_booking.php" onsubmit="return confirm('Cancel this request?');">
                  <input type="hidden" name="bookingId" value="<?= (int)$row['Booking_id'] ?>">
                  <button type="submit" class="cancel-btn">Cancel Request</button>
                </form>
              <?php endif; ?>
            </div>
        <?php
          }
        } else {
          echo "<p>You have no booking notifications yet.</p>";
        }
        ?>
      </div>
    </div>
  </div>
</body>

</html>