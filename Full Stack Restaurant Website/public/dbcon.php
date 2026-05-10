<?php
// Connection
// Enable error reporting (Disable this in production)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "studentdb-maria.gl.umbc.edu";
$username = "xl90213";
$password = "xl90213";
$dbname = "xl90213";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);


// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);  // Log the error
    die("Database connection error. Please try again later."); // Generic message for the user
}

// Set the charset to avoid charset issues
$conn->set_charset("utf8mb4");

?>