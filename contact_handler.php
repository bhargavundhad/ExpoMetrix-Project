<?php
// Database connection parameters
$servername = getenv('DB_HOST');
$username = getenv('DB_USER'); // Change to your MySQL username
$password = getenv('DB_PASS'); // Change to your MySQL password
$dbname = getenv('DB_NAME'); // Change to your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize inputs
    $firstName = mysqli_real_escape_string($conn, $_POST["fname"]);
    $lastName = mysqli_real_escape_string($conn, $_POST["lname"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit();
    }
    
    // SQL query to insert data into feedback table
    $sql = "INSERT INTO feedback (First_Name, Last_Name, Email, Message) 
            VALUES ('$firstName', '$lastName', '$email', '$message')";
    if(mysqli_query($conn,$sql))
    {
        header("Location: contact.html");
    }
    
    // Close connection

    mysqli_close($conn);
} 
?>