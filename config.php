<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$database = "vehicle-rental";

// Create connection using mysqli
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    
    die("Connection failed: " . $conn->connect_error);
}

?>
