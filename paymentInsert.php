<?php
session_start();
include 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cardNumber = $_POST['card_number'];
    $expiryDate = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];
    $city = $_POST['city'];
    $zip_code = $_POST['zip_code'];

    
    if (empty($cardNumber) || empty($expiryDate) || empty($cvv) || empty($city) || empty($zip_code)) {
        echo "All fields are required.";
        exit;
    }

    
    $stmt = $conn->prepare("INSERT INTO payment (card_number, expiry_date, cvv, city, zip_code) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $cardNumber, $expiryDate, $cvv, $city, $zip_code);

    if ($stmt->execute()) {
        echo "<script>alert('Payment processed successfully!'); window.location.href = 'myPayments.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}
?>
