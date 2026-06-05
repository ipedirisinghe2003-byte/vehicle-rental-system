<?php
session_start();
include 'config.php';

if (!isset($_SESSION['adminID'])) {
    header("Location: adminlogin.html");
    exit();
}

$adminID = $_GET['AdminID'];

$query = $conn->prepare("DELETE FROM admin WHERE AdminID = ?");
$query->bind_param("i", $adminID);

if ($query->execute()) {
    header("Location: index.html"); 
    exit();
} else {
    echo "Error deleting admin: " . $conn->error;
}

$query->close();
$conn->close();
?>
