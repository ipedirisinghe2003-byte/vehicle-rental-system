<?php
session_start();
include 'config.php'; 

/*
if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}*/


if (!isset($_GET['id'])) {
    echo "Payment ID not specified!";
    exit();
}

$paymentID = $_GET['id'];


$query = $conn->prepare("DELETE FROM payment WHERE id = ?");
$query->bind_param("i", $paymentID);

if ($query->execute()) {
    header("Location: myPayments.php");
    exit();
} else {
    echo "Error deleting payment: " . $conn->error;
}

$query->close();
$conn->close();
?>
