<?php
session_start();
// Enable detailed error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$host = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASS'); // Change if needed
$database = getenv('DB_NAME'); // Replace with your DB name

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

$organizer_id = $_SESSION['organizer_id'] ?? null;

if (!$organizer_id) {
    die("Organizer not logged in.");
}

// Read raw POST input
$rawData = file_get_contents("php://input");
if (!$rawData) {
    http_response_code(400);
    echo json_encode(["error" => "No input data received."]);
    exit;
}

$data = json_decode($rawData, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(["error" => "JSON decode error: " . json_last_error_msg()]);
    exit;
}

// Required fields check
$required = ['exhibition_id', 'length', 'width', 'entry_point', 'exit_point', 'stalls', 'layout_json', 'grid_size', 'layout_scale'];
foreach ($required as $key) {
    if (!isset($data[$key])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required field: $key"]);
        exit;
    }
}

// Extract layout data
$query = "SELECT Exhibition_id FROM exhibition WHERE Organizer_id = ? ORDER BY Exhibition_id DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $organizer_id);
$stmt->execute();
$stmt->bind_result($exhibition_id);
$stmt->fetch();
$stmt->close();

if (!$exhibition_id) {
    die("No exhibition found. Please add one first.");
}
// $exhibition_id = $conn->real_escape_string($data['exhibition_id']);
$length = (float)$data['length'];
$width = (float)$data['width'];
$area = $length * $width;

// Extract entry and exit gates from the layout JSON
$entryGates = [];
$exitGates = [];

if (isset($data['layout_json']['elements']['gates'])) {
    foreach ($data['layout_json']['elements']['gates'] as $gate) {
        if ($gate['type'] === 'ENTRY' || $gate['type'] === 'ENTRY/EXIT') {
            $entryGates[] = $gate;
        }
        if ($gate['type'] === 'EXIT' || $gate['type'] === 'ENTRY/EXIT') {
            $exitGates[] = $gate;
        }
    }
}

// Store JSON representation of the entry and exit gates
$entry_point = $conn->real_escape_string(json_encode($entryGates));
$exit_point = $conn->real_escape_string(json_encode($exitGates));

$layout_json = $conn->real_escape_string(json_encode($data['layout_json']));
$grid_size = $conn->real_escape_string($data['grid_size']);
$layout_scale = $conn->real_escape_string($data['layout_scale']);

// Insert into layout table
$layout_sql = "INSERT INTO layout (Exhibition_id, Length, Width, Area, Entry_point, Exit_point, layout_json, grid_size, layout_scale)
               VALUES ('$exhibition_id', '$length', '$width', '$area', '$entry_point', '$exit_point', '$layout_json', '$grid_size', '$layout_scale')";

if (!$conn->query($layout_sql)) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to insert layout: " . $conn->error]);
    exit;
}

$layout_id = $conn->insert_id; // Get ID of the inserted layout

// Insert stalls
foreach ($data['stalls'] as $stall) {
    if (!isset($stall['size'], $stall['stall_type'], $stall['price'], $stall['status'])) {
        continue; // Skip incomplete stall data
    }

    $size = $conn->real_escape_string($stall['size']);
    $stall_type = $conn->real_escape_string($stall['stall_type']);
    $price = (float)$stall['price'];
    $status = $conn->real_escape_string($stall['status']);

    $stall_sql = "INSERT INTO stalls (Layout_id, Size, Stall_type, Price, Status)
                  VALUES ('$layout_id', '$size', '$stall_type', '$price', '$status')";

    if (!$conn->query($stall_sql)) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to insert stall: " . $conn->error]);
        exit;
    }
}

$conn->close();
echo json_encode(["success" => true, "message" => "Layout and stalls saved successfully."]);
?>