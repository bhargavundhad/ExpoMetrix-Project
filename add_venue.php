<?php
session_start(); // Start the session at the top of the script

// Database connection parameters
$servername = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASS');
$dbname =  getenv('DB_NAME');

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize inputs
    $venue_name = $conn->real_escape_string($_POST['venue_name']);
    $location = $conn->real_escape_string($_POST['location']);

    // Validate inputs
    $errors = [];

    if (empty($venue_name)) {
        $errors[] = "Venue name is required";
    }

    if (empty($location)) {
        $errors[] = "Location is required";
    }

    // If no errors, insert data into database
    if (empty($errors)) {
        $sql = "INSERT INTO venues (venue_name, location) VALUES ('$venue_name', '$location')";
        
        if ($conn->query($sql) === TRUE) {
            $venue_id = $conn->insert_id; // Get the last inserted venue_id

            // Store venue_id in session
            $_SESSION['venue_id'] = $venue_id;

            // Set success message
            $success = "New venue added successfully";

            // Redirect to the next step or page
            header("Location: add_exhibition.php?success=" . urlencode($success));
            exit();
        } else {
            $error = "Error: " . $sql . "<br>" . $conn->error;
            header("Location: organizer_dashboard.php?error=" . urlencode($error));
            exit();
        }
    } else {
        // Redirect back with error messages
        $error_string = implode(", ", $errors);
        header("Location: organizer_dashboard.php?error=" . urlencode($error_string));
        exit();
    }
}

// Close the database connection
$conn->close();
?>
