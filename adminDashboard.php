<?php
session_start();
include 'config.php';

if (!isset($_SESSION['adminID'])) {
    header("Location: adminlogin.html");
    exit();
}

$adminID = $_SESSION['adminID'];

$query = $conn->prepare("SELECT * FROM admin WHERE AdminID = ?");
$query->bind_param("i", $adminID);
$query->execute();
$result = $query->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
} else {
    echo "Admin not found!";
    exit();
}

$query->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .dashboard-wrapper {
            flex: 1;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        header h2 {
            color: #333;
        }

        nav ul {
            list-style-type: none;
            display: flex;
            gap: 15px;
        }

        nav a {
            color: #007bff;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .profile-section {
            margin-top: 20px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-section h3 {
            margin-bottom: 15px;
            color: #555;
        }

        .admin-buttons {
            margin-top: 20px;
        }

        .admin-buttons a {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
            transition: background-color 0.3s;
        }

        .edit-button {
            background-color: #28a745;
            color: white;
        }

        .edit-button:hover {
            background-color: #218838;
        }

        .delete-button {
            background-color: #dc3545;
            color: white;
        }

        .delete-button:hover {
            background-color: #c82333;
        }

        .add-admin-button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .add-admin-button:hover {
            background-color: #0056b3;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #007bff;
            color: white;
            margin-top: auto;
            border-top: 1px solid #0056b3;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <header>
            <h2>Welcome, <?php echo htmlspecialchars($admin['AdminName']); ?></h2>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="carlist.html">Car List</a></li>
                    <li><a href="allAdmins.php">View All Admins</a></li>
                    <li><a href="Marketing Executive/mExec.php">View Vehicles</a></li>
                    <li><a href="adminlogin.html">Logout</a></li>
                </ul>
            </nav>
        </header>

        <section class="profile-section">
            <h3>Profile Information</h3>
            <p><strong>Admin Name:</strong> <?php echo htmlspecialchars($admin['AdminName']); ?></p>
            <p><strong>Admin ID:</strong> <?php echo htmlspecialchars($admin['AdminID']); ?></p>

            <div class="admin-buttons">
                <a href="editAdminP.php?id=<?php echo htmlspecialchars($admin['AdminID']); ?>" class="edit-button">Edit</a>
                <a href="deleteAdminP.php?AdminID=<?php echo htmlspecialchars($admin['AdminID']); ?>" class="delete-button"
                onclick="return confirm('Are you sure you want to delete your admin account?');">Delete</a>
            </div>
        </section>

        <a href="addAdmin.html" class="add-admin-button">+ Add Admin</a>
    </div>

    <footer>
        <p>&copy; 2024 Vehicle Rental System. All rights reserved.</p>
    </footer>
</body>
</html>
