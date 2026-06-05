<?php
session_start();
include 'config.php';

if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}

$query = $conn->prepare("SELECT * FROM contactUs ORDER BY created_at DESC");
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 20px;
        }

        .card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            width: 300px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card-header {
            font-size: 1.2em;
            margin-bottom: 10px;
            color: #343a40;
        }

        .card-body {
            margin-bottom: 15px;
        }

        .card-actions {
            text-align: right;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .edit-btn {
            background-color: #007bff;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .edit-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <header>
            <h2>Contact Messages</h2>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <section class="messages-section">
            <h3>Messages</h3>
            <div class="card-container">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <div class="card-header">
                            <?php echo htmlspecialchars($row['name']); ?>
                        </div>
                        <div class="card-body">
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                            <p><strong>Message:</strong> <?php echo htmlspecialchars($row['message']); ?></p>
                            <p><strong>Date:</strong> <?php echo htmlspecialchars($row['created_at']); ?></p>
                        </div>
                        <div class="card-actions">
                            <a href="editContact.php?id=<?php echo $row['cid']; ?>" class="edit-btn">Edit</a>
                            <a href="deleteContact.php?id=<?php echo $row['cid']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this message?');">Delete</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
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
