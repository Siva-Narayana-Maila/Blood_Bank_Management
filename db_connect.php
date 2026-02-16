<?php
$servername = "localhost:3307";
$username = "root";       // Default XAMPP user
$password = "";           // Default is empty
$dbname = "project"; // CHANGE THIS if you named your DB differently

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>