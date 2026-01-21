<?php
$servername = "localhost";
$username = "root";     // Replace with your database username
$password = "123456";         // Replace with your database password
$dbname = "food_order_system"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname , 3306);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
