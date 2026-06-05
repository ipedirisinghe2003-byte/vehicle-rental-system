<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = trim($_POST['category-input']);
    $brand = trim($_POST['brand-input']);
    $transmission = trim($_POST['transmission-input']);

    if (empty($category) || empty($brand) || empty($transmission)) {
        echo "All fields are required.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO vehicle (cat, brand, transmission) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $category, $brand, $transmission);

    if ($stmt->execute()) {
        echo "<script>alert('Data inserted successfully!'); window.location.href='your_redirect_page.php';</script>";
        header("Location: mExec.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
