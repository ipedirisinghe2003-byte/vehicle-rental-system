<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $AdminName = $_POST['AdminName'];
    $password = $_POST['password'];

    // Check for empty fields
    if (empty($AdminName) || empty($password)) {
        echo "All fields are required.";
        exit;
    }

    // Fetch admin from database
    $checkStmt = $conn->prepare("SELECT * FROM admin WHERE AdminName = ?");
    $checkStmt->bind_param("s", $AdminName);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        // Admin exists, verify password
        $admin = $checkResult->fetch_assoc();
        
        if (password_verify($password, $admin['password'])) {
            // Set session variables
            $_SESSION['adminID'] = $admin['AdminID'];
            $_SESSION['adminName'] = $admin['AdminName'];
            header("Location: adminDashboard.php");
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Admin not found.";
    }

    $checkStmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
