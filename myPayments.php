<?php
session_start();
include 'config.php'; // Include your database connection configuration

// Check if the user is logged in


/*if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}*/

// Fetch payment records from the database
$query = $conn->prepare("SELECT * FROM payment");
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Dashboard</title>
    <style>
        
/* Reset some default styles */
html, body {
    height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
}

.dashboard-wrapper {
    display: flex;
    flex-direction: column;
    min-height: 100vh; 
}

header {
    background-color: #f8f9fa; 
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); 
}

header nav ul {
    list-style: none; 
    padding: 0;
}

header nav ul li {
    display: inline; 
    margin-right: 15px; 
}

header nav ul li a {
    text-decoration: none;
    color: #007bff; 
}

.payment-section {
    flex: 1; 
    padding: 20px;
    overflow: auto; 
}

.payment-section h3 {
    margin-top: 0; 
}

table {
    width: 100%; 
    border-collapse: collapse; 
}

table th, table td {
    border: 1px solid #ddd; 
    padding: 12px; 
    text-align: left; 
}

table th {
    background-color: #f2f2f2; 
}

table tr:hover {
    background-color: #f5f5f5; 
}

.edit-btn, .delete-btn {
    display: inline-block; 
    margin: 5px 0; 
    padding: 8px 12px; 
    text-decoration: none; 
    border-radius: 4px; 
}

.edit-btn {
    background-color: #007bff; 
    color: white; 
}

.delete-btn {
    background-color: #dc3545; 
    color: white;
}

footer {
    background-color: #343a40; 
    color: white;
    text-align: center;
    padding: 10px 0;
}


    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <header>
            <h2>Payment Dashboard</h2>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="login.html">Logout</a></li>
                </ul>
            </nav>
        </header>

        <section class="payment-section">
            <h3>Payments</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Card Number</th>
                        <th>Expiry Date</th>
                        <th>CVV</th>
                        <th>City</th>
                        <th>Zip Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['card_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['expiry_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['cvv']); ?></td>
                            <td><?php echo htmlspecialchars($row['city']); ?></td>
                            <td><?php echo htmlspecialchars($row['zip_code']); ?></td>
                            <td>
                                <a href="edit_payment.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                                <a href="delete_payment.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this payment?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>

    <footer>
        <p>&copy; 2024 Vehicle Rental System. All rights reserved.</p>
    </footer>
</body>
</html>

<?php
$query->close();
$conn->close();
?>
