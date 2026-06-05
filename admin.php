<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $AdminName = $_POST['AdminName'];
    $password = $_POST['password'];

    if (empty($AdminName) || empty($password)) {
        echo "All fields are required.";
        exit;
    }

    // Prepare to insert new admin
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin (AdminName, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $AdminName, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Admin added successfully!'); window.location.href = 'adminlogin.html';</script>";
        header("Location: adminDashboard.php"); 
        exit; 
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
