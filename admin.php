<?php
if (isset($_GET['fetch'])) {
    $host = getenv('DB_HOST');
    $user = getenv('DB_USER'); // your database username
    $pass = getenv('DB_PASS');     // your database password
    $dbname =  getenv('DB_NAME'); // your database name

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit;
    }

    $tableName = '';

    if ($_GET['fetch'] == 'organizer') 
    {
        $tableName = 'organizer';
    } 
    elseif ($_GET['fetch'] == 'vendor') 
    {
        $tableName = 'vendor';
    } 
    elseif ($_GET['fetch'] == 'exhibition') 
    {
      $tableName = 'exhibition';
    } 
    elseif ($_GET['fetch'] == 'layout') 
    {
      $tableName = 'layout';
    }
    elseif ($_GET['fetch'] == 'booking') 
    {
      $tableName = 'booking';
    }
    elseif ($_GET['fetch'] == 'stalls') 
    {
      $tableName = 'stalls';
    }
    elseif ($_GET['fetch'] == 'venues') 
    {
      $tableName = 'venues';
    }

    else 
    {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid table name']);
        exit;
    }

    $sql = "SELECT * FROM `$tableName`"; // Fetch data dynamically
    $result = $conn->query($sql);

    $tableData = [];

    if ($result && $result->num_rows > 0) {
        $tableData['columns'] = [];
        $tableData['rows'] = [];

        while ($fieldinfo = $result->fetch_field()) {
            $tableData['columns'][] = $fieldinfo->name;
        }

        while ($row = $result->fetch_assoc()) {
            $tableData['rows'][] = $row;
        }
    } else {
        $tableData['error'] = "No data found.";
    }

    $conn->close();

    header('Content-Type: application/json');
    echo json_encode($tableData);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ExpoMatrix Admin Panel</title>
  <link rel="shortcut icon" href="logowebsite.jpeg">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #ffffff;
    }
    header {
      background-color: #355f51;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .nav-items {
      display: flex;
      gap: 10px;
    }
    .nav-button {
      background-color: white;
      color: #333;
      padding: 8px 16px;
      border: none;
      border-radius: 12px;
      font-weight: bold;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s, color 0.3s;
    }
    .nav-button:hover {
      background-color: #f4b722;
      color: #000;
    }
    .logo {
      color: white;
      font-size: 24px;
      font-weight: bold;
    }
    main {
      padding: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #355f51;
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #355f51;
      color: white;
    }
    td {
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>

<header>
  <div class="logo">ExpoMatrix Admin Panel</div>
  <div class="nav-items" id="table-names">
    <!-- Buttons will come here -->
  </div>
</header>

<main id="content-area">
  <h1>Welcome to Admin Panel</h1>
</main>

<script>
  const tables = ["organizer", "booking", "exhibition", "layout", "stalls", "vendor", "venues"];

  const nav = document.getElementById('table-names');
  const contentArea = document.getElementById('content-area');

  tables.forEach(table => {
    const button = document.createElement('button');
    button.className = 'nav-button';
    button.textContent = table.charAt(0).toUpperCase() + table.slice(1);
    button.addEventListener('click', () => {
      if (table === "organizer") {
        loadTableData('organizer');
      } else if (table === "vendor") {
        loadTableData('vendor');
      }else if (table === "exhibition") {
        loadTableData('exhibition');
      } 
      else if (table === "venues")
      {
        loadTableData('venues');
      } 
      else if (table === "booking") {
        loadTableData('booking');
      } else if (table === "stalls") {
        loadTableData('stalls');
      } else if (table === "layout") {
        loadTableData('layout');
      }  else {
        contentArea.innerHTML = `<h2>${table.charAt(0).toUpperCase() + table.slice(1)} Management Coming Soon</h2>`;
      }
    });
    nav.appendChild(button);
  });

  async function loadTableData(tableName) {
    contentArea.innerHTML = `<p>Loading ${tableName} Data...</p>`;

    try {
      const response = await fetch(`?fetch=${tableName}`);
      const data = await response.json();

      if (data.error) {
        contentArea.innerHTML = `<p>${data.error}</p>`;
        return;
      }

      renderTable(data.columns, data.rows);

    } catch (error) {
      console.error(error);
      contentArea.innerHTML = `<p>Failed to load data.</p>`;
    }
  }

  function renderTable(columns, rows) {
    const table = document.createElement('table');
    let thead = '<thead><tr>';
    columns.forEach(col => {
      thead += `<th>${col}</th>`;
    });
    thead += '</tr></thead>';

    let tbody = '<tbody>';
    rows.forEach(row => {
      tbody += '<tr>';
      columns.forEach(col => {
        tbody += `<td>${row[col]}</td>`;
      });
      tbody += '</tr>';
    });
    tbody += '</tbody>';

    table.innerHTML = thead + tbody;
    contentArea.innerHTML = '';
    contentArea.appendChild(table);
  }
</script>

</body>
</html>
