<?php
$host = "localhost";   
$db   = "eventmaster";
$user = "root";        
$pass = "";            

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8mb4");
?>