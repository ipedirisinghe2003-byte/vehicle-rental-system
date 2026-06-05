<?php
session_start();
include 'config.php'; // Include your database connection configuration

// Check if the user is logged in

/*if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}*/

// Check if the payment ID is provided
if (!isset($_GET['id'])) {
    echo "Payment ID not specified!";
    exit();
}

$paymentID = $_GET['id'];

// Fetch payment details from the database
$query = $conn->prepare("SELECT * FROM payment WHERE id = ?");
$query->bind_param("i", $paymentID);
$query->execute();
$result = $query->get_result();

if ($result->num_rows == 0) {
    echo "Payment not found!";
    exit();
}

$payment = $result->fetch_assoc();

$query->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the updated values from the form
    $cardNumber = $_POST['card_number'];
    $expiryDate = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];
    $city = $_POST['city'];
    $zipCode = $_POST['zip_code'];

    // Update payment details in the database
    $updateQuery = $conn->prepare("UPDATE payment SET card_number = ?, expiry_date = ?, cvv = ?, city = ?, zip_code = ? WHERE id = ?");
    $updateQuery->bind_param("ssissi", $cardNumber, $expiryDate, $cvv, $city, $zipCode, $paymentID);

    if ($updateQuery->execute()) {
        header("Location: myPayments.php");
        exit();
    } else {
        echo "Error updating payment: " . $conn->error;
    }

    $updateQuery->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            max-width: 400px;
        }

        label {
            margin: 10px 0 5px;
        }

        input {
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Edit Payment</h2>
    <form method="POST" action="">
        <label for="card_number">Card Number</label>
        <input type="text" id="card_number" name="card_number" value="<?php echo htmlspecialchars($payment['card_number']); ?>" required>

        <label for="expiry_date">Expiry Date</label>
        <input type="text" id="expiry_date" name="expiry_date" value="<?php echo htmlspecialchars($payment['expiry_date']); ?>" required>

        <label for="cvv">CVV</label>
        <input type="text" id="cvv" name="cvv" value="<?php echo htmlspecialchars($payment['cvv']); ?>" required>

        <label for="city">City</label>
        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($payment['city']); ?>" required>

        <label for="zip_code">Zip Code</label>
        <input type="text" id="zip_code" name="zip_code" value="<?php echo htmlspecialchars($payment['zip_code']); ?>" required>

        <button type="submit">Update Payment</button>
    </form>
</body>
</html>
