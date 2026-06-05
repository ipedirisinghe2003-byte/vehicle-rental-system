<?php
session_start();
include 'config.php'; // Include your database configuration

// Check if AdminID is set in the URL
if (isset($_GET['AdminID'])) {
    $AdminID = $_GET['AdminID'];

    // Prepare and execute the delete query
    $query = $conn->prepare("DELETE FROM admin WHERE AdminID = ?");
    $query->bind_param("i", $AdminID);

    if ($query->execute()) {
        // Successful deletion, redirect back to admin management page
        header("Location: allAdmins.php");
        exit();
    } else {
        echo "Error deleting admin: " . $conn->error;
    }

    $query->close();
} else {
    echo "Admin ID not specified.";
}

$conn->close();
?>
