<?php
// Database connection file
$host = "studentdb-maria.gl.umbc.edu";
$user = "xl90213";
$pass = "xl90213";
$dbname = "xl90213";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
