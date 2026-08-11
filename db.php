<?php
// Database connection details
$servername = "sql210.byetcluster.com";
$username = "b24_41136349";
$password = "SHOP123456789SHOP";
$dbname = "b24_41136349_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
