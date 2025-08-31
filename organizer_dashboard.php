<?php
session_start();
include 'connection.php'; // your DB connection file

$organizer_id = $_SESSION['organizer_id'] ?? null;

if (!$organizer_id) {
  header("Location: login.php");
  exit;
}

// Check if organizer has at least one venue and exhibition
$hasData = false;
$query = "SELECT e.Exhibition_id 
          FROM exhibition e 
          JOIN venues v ON e.Venue_id = v.Venue_id 
          WHERE e.Organizer_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $organizer_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  $hasData = true;
}
$stmt->close();

// Handle redirect
if (isset($_GET['redirect']) && $_GET['redirect'] === 'layout') {
  if ($hasData) {
    header("Location: organizer_dashboard.html");
  } else {
    echo "<script>alert('Please add at least one venue and exhibition before creating a layout.');
              window.location.href='organizer_dashboard.php';</script>";
  }
  exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ExpoMetrix Organizer Dashboard</title>
  <link rel="shortcut icon" href="logowebsite.jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    /* Global Styles */
    body {
      margin: 0;
      font-family: "Inter", sans-serif;
      background-color: #eff2f1;
      color: #6a6a6a;
      overflow-x: hidden;
    }

    a {
      text-decoration: none;
      transition: 0.3s all ease;
      color: #2f2f2f;
    }

    a:hover {
      text-decoration: none;
    }

    /* Dashboard Container */
    .dashboard {
      display: flex;
      min-height: 100vh;
      overflow: hidden;
    }

    /* Sidebar */
    .sidebar {
      background-color: #3b5d50;
      width: 250px;
      flex-shrink: 0;
      padding: 20px;
      color: #fff;
      position: relative;
      transition: width 0.3s ease;
    }

    .sidebar:hover {
      width: 300px;
    }

    .sidebar h2 {
      margin: 0;
      padding-bottom: 20px;
      font-size: 24px;
      font-weight: 700;
    }

    .menu {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .menu li {
      margin-bottom: 15px;
      overflow: hidden;
    }

    .menu li a {
      display: block;
      padding: 10px 15px;
      border-radius: 5px;
      font-weight: 500;
      color: #ffffff;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .menu li a:hover {
      background-color: #314d43;
      transform: scale(1.05);
    }

    /* Generate Layout Button */
    .generate-btn {
      display: block;
      text-align: center;
      margin-top: 30px;
      padding: 12px 20px;
      border-radius: 30px;
      background-color: #f9bf29;
      color: #2f2f2f;
      font-weight: 600;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .generate-btn:hover {
      background-color: #f8b810;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* Content Area */
    .content {
      flex-grow: 1;
      background: #ffffff;
      padding: 40px;
      overflow-y: auto;
      animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Header */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
      border-bottom: 1px solid #dce5e4;
      background-color: #ffffff;
    }

    .header .logo {
      font-size: 28px;
      font-weight: 700;
      color: #3b5d50;
    }

    .header nav a {
      margin-left: 15px;
      font-weight: 500;
      color: #3b5d50;
      transition: color 0.3s ease;
    }

    .header nav a:hover {
      color: #314d43;
    }

    /* Animated Dashboard Cards */
    .card-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      flex: 1;
      min-width: 250px;
      padding: 20px;
      border-radius: 10px;
      transition: transform 0.3s ease;
      cursor: pointer;
    }

    .card:hover {
      transform: translateY(-10px);
    }

    .card h3 {
      margin-top: 0;
      font-weight: 600;
    }

    /* Color variations for cards */
    .card.upcoming {
      background: #f9bf29;
      color: #2f2f2f;
    }

    .card.active {
      background: #3b5d50;
      color: #ffffff;
    }

    .card.pending {
      background: #eff2f1;
      border: 2px solid #3b5d50;
      color: #3b5d50;
    }

    /* Venue Form Modal Styles */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .modal-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      position: relative;
      transform: translateY(20px);
      opacity: 0;
      transition: transform 0.3s ease, opacity 0.3s ease;
      display: flex;
      flex-direction: column;
      max-height: 90vh;
    }

    .modal-overlay.active .modal-content {
      transform: translateY(0);
      opacity: 1;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      border-bottom: 1px solid #dce5e4;
      padding-bottom: 15px;
      flex-shrink: 0;
    }

    .modal-header h2 {
      margin: 0;
      color: #3b5d50;
      font-weight: 700;
    }

    .close-modal {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #6a6a6a;
      transition: color 0.3s ease;
    }

    .close-modal:hover {
      color: #3b5d50;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #3b5d50;
    }

    .form-group input {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #dce5e4;
      border-radius: 5px;
      font-family: "Inter", sans-serif;
      font-size: 16px;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-group input:focus {
      outline: none;
      border-color: #3b5d50;
      box-shadow: 0 0 0 2px rgba(59, 93, 80, 0.2);
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 30px;
    }

    .btn {
      padding: 12px 20px;
      border: none;
      border-radius: 30px;
      font-family: "Inter", sans-serif;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .btn-primary {
      background-color: #3b5d50;
      color: white;
    }

    .btn-primary:hover {
      background-color: #314d43;
      transform: translateY(-2px);
    }

    .btn-secondary {
      background-color: #f9bf29;
      color: #2f2f2f;
    }

    .btn-secondary:hover {
      background-color: #f8b810;
      transform: translateY(-2px);
    }

    /* Alert Messages */
    .alert {
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
      position: relative;
      animation: fadeAlert 0.5s ease-in-out;
    }

    @keyframes fadeAlert {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .alert-success {
      background-color: rgba(59, 93, 80, 0.1);
      border-left: 4px solid #3b5d50;
      color: #3b5d50;
    }

    .alert-error {
      background-color: rgba(220, 53, 69, 0.1);
      border-left: 4px solid #dc3545;
      color: #dc3545;
    }

    .alert-close {
      position: absolute;
      top: 10px;
      right: 10px;
      background: none;
      border: none;
      font-size: 18px;
      cursor: pointer;
      color: inherit;
    }

    #layout-cards,
    #layout-viewer {
      flex-grow: 1;
      /* This area will scroll */
      overflow-y: auto;
      padding: 20px;
    }
  </style>
</head>

<body>
  <div class="dashboard">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
      <h2>ExpoMetrix</h2>
      <ul class="menu">
        <li><a href="organizer_dashboard.php?redirect=layout">Dashboard Overview</a></li>
        <li><a href="venue_existing_layouts.php">New/Existing Exhibition</a></li>

      </ul>
    </aside>

    <!-- Main Content Area -->
    <div class="content">
      <!-- Header with logo and top navigation -->
      <div class="header">
        <div class="logo">Organizer Dashboard</div>
        <nav>
          <a href="organizer_profile.php">Profile</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>

      <?php
      // Display success message if any
      if (isset($_GET['success'])) {
        echo '<div class="alert alert-success" id="success-alert">
                  ' . htmlspecialchars($_GET['success']) . '
                  <button class="alert-close" onclick="this.parentElement.style.display=\'none\'">&times;</button>
                </div>';
      }

      // Display error message if any
      if (isset($_GET['error'])) {
        echo '<div class="alert alert-error" id="error-alert">
                  ' . htmlspecialchars($_GET['error']) . '
                  <button class="alert-close" onclick="this.parentElement.style.display=\'none\'">&times;</button>
                </div>';
      }
      ?>

      <!-- Dashboard Overview Section -->
      <section id="overview">
        <h1 style="color:#3b5d50; font-weight:700;">Welcome to ExpoMetrix Organizer</h1>
        <p>Manage your events, projects, and more with an intuitive dashboard that adapts to your workflow.</p>
        <!-- Animated Dashboard Cards -->
        <div class="card-container">
          <div class="card upcoming" id="upcoming-events-card">
            <h3>Organize New Exhibition </h3>
            <!-- <p>5 events scheduled this month</p> -->
          </div>
          <div class="card active" id="existingExhibition">
            <h3>Existing Exhibition</h3>
            <p>Click to view layout</p>
          </div>


        </div>
      </section>

    </div>
  </div>

  <!-- Venue Form Modal -->
  <div class="modal-overlay" id="venue-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Add New Venue</h2>
        <button class="close-modal" id="close-modal">&times;</button>
      </div>
      <form id="venue-form" action="add_venue.php" method="POST">
        <div class="form-group">
          <label for="venue-name">Venue Name</label>
          <input type="text" id="venue-name" name="venue_name" required placeholder="Enter venue name">
        </div>
        <div class="form-group">
          <label for="venue-location">Location</label>
          <input type="text" id="venue-location" name="location" required placeholder="Enter venue location">
        </div>
        <div class="form-actions">
          <button type="button" class="btn btn-secondary" id="cancel-btn">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Venue</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Organizer Layout Modal -->
  <div class="modal-overlay" id="layout-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Organizer Layout Viewer</h2>
        <button class="close-modal" id="close-layout-modal">&times;</button> <!-- corrected -->
      </div>

      <!-- Layout Cards Container -->
      <div id="layout-cards" style="margin-top:20px;"></div>

      <!-- Layout Viewer Canvas -->
      <div id="layout-viewer" style="margin-top:20px;"></div>
    </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const upcomingEventsCard = document.getElementById('upcoming-events-card');
      const venueModal = document.getElementById('venue-modal');
      const closeVenueModalBtn = document.getElementById('close-modal'); // corrected
      const cancelVenueBtn = document.getElementById('cancel-btn'); // corrected

      const existingExhibitionCard = document.getElementById('existingExhibition');
      const layoutModal = document.getElementById('layout-modal');
      const layoutCards = document.getElementById('layout-cards'); // corrected
      const layoutViewer = document.getElementById('layout-viewer');
      const closeLayoutModalBtn = document.getElementById('close-layout-modal');

      // Open venue modal
      upcomingEventsCard.addEventListener('click', () => {
        venueModal.classList.add('active');
      });

      closeVenueModalBtn.addEventListener('click', () => {
        venueModal.classList.remove('active');
      });

      cancelVenueBtn.addEventListener('click', () => {
        venueModal.classList.remove('active');
      });

      // Open layout modal and fetch layouts
      existingExhibitionCard.addEventListener('click', async () => {
        layoutModal.classList.add('active');
        layoutCards.innerHTML = '<p>Loading layouts...</p>';
        layoutViewer.innerHTML = ''; // Clear old viewer

        try {
          const response = await fetch('fetch_organizer_layouts.php');
          const data = await response.json();

          if (data.success) {
            if (data.layouts.length > 0) {
              layoutCards.innerHTML = '';
              data.layouts.forEach(layout => {
                const layoutCard = document.createElement('div');
                layoutCard.className = 'layout-card';
                layoutCard.style.margin = '10px';
                layoutCard.style.padding = '15px';
                layoutCard.style.border = '1px solid #ccc';
                layoutCard.style.borderRadius = '10px';
                layoutCard.style.cursor = 'pointer';
                layoutCard.style.backgroundColor = '#eff2f1';

                layoutCard.innerHTML = `
              <h3>Layout ID: ${layout.Layout_id}</h3>
              <p>Click to View Layout</p>
            `;

                layoutCard.addEventListener('click', () => {
                  viewLayout(layout.layout_json);
                });

                layoutCards.appendChild(layoutCard);
              });
            } else {
              layoutCards.innerHTML = '<p>No layouts found.</p>';
            }
          } else {
            layoutCards.innerHTML = '<p>Error loading layouts!</p>';
          }
        } catch (error) {
          console.error(error);
          layoutCards.innerHTML = '<p style="color:red;">Server error. Cannot load layouts.</p>';
        }
      });

      closeLayoutModalBtn.addEventListener('click', () => {
        layoutModal.classList.remove('active');
      });

      // Function to render layout
      function viewLayout(layoutJson) {
        layoutCards.innerHTML = ''; // Clear layout cards
        layoutViewer.innerHTML = ''; // Clear old canvas

        const data = typeof layoutJson === "string" ? JSON.parse(layoutJson) : layoutJson;

        const pixelsPerMeter = 40;
        const container = document.createElement('div');
        container.style.position = 'relative';
        container.style.border = '2px solid #3b5d50';
        container.style.margin = '20px auto';
        container.style.background = '#fff';
        container.style.width = `${data.dimensions.width * pixelsPerMeter}px`;
        container.style.height = `${data.dimensions.height * pixelsPerMeter}px`;
        container.style.overflow = 'auto';

        const stalls = data.elements?.stalls || data.stalls || [];
        const gates = data.elements?.gates || [];

        stalls.forEach(stall => {
          const el = document.createElement('div');
          el.style.position = 'absolute';
          el.style.left = `${stall.position.left * pixelsPerMeter}px`;
          el.style.top = `${stall.position.top * pixelsPerMeter}px`;
          el.style.width = `${stall.position.width * pixelsPerMeter}px`;
          el.style.height = `${stall.position.height * pixelsPerMeter}px`;
          el.style.backgroundColor = '#d0f0ff';
          el.style.border = '1px solid #333';
          el.style.fontSize = '10px';
          el.style.display = 'flex';
          el.style.alignItems = 'center';
          el.style.justifyContent = 'center';
          el.textContent = stall.name || 'Stall';
          container.appendChild(el);
        });

        gates.forEach(gate => {
          const el = document.createElement('div');
          const x = gate.x !== undefined ? gate.x : gate.position?.left || 0;
          const y = gate.y !== undefined ? gate.y : gate.position?.top || 0;
          const width = gate.width !== undefined ? gate.width : gate.position?.width || 1;
          const height = gate.height !== undefined ? gate.height : gate.position?.height || 1;

          el.className = 'gate';
          el.style.position = 'absolute';
          el.style.left = `${x * pixelsPerMeter}px`;
          el.style.top = `${y * pixelsPerMeter}px`;
          el.style.width = `${width * pixelsPerMeter}px`;
          el.style.height = `${height * pixelsPerMeter}px`;
          el.style.backgroundColor = gate.type && gate.type.includes('ENTRY') ? '#00b894' : '#d63031';
          el.style.color = '#fff';
          el.style.fontSize = '10px';
          el.style.display = 'flex';
          el.style.alignItems = 'center';
          el.style.justifyContent = 'center';
          el.textContent = gate.type || 'GATE';
          container.appendChild(el);
        });

        layoutViewer.appendChild(container);
      }
    });
  </script>

</body>

</html>