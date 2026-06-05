<?php
session_start();
include 'config.php';

if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $cid = $_GET['id'];

    $query = $conn->prepare("DELETE FROM contactUs WHERE cid = ?");
    $query->bind_param("i", $cid);

    if ($query->execute()) {
        header("Location: myMessages.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$query->close();
$conn->close();
?>
