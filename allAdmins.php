<?php
session_start();
include 'config.php'; // Include your database configuration

// Fetch all admins from the database
$query = $conn->prepare("SELECT AdminID, AdminName FROM admin");
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management</title>
    <style>
        .dashboard-wrapper a{
            background-color:green;
            color:white;
            text-decoration:none;
            padding:10px 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #003366;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        .delete-button {
            background-color: #dc3545; /* Red color */
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .delete-button:hover {
            background-color: #c82333;
        }

        .action-cell {
            text-align: center;
        }

        .wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            color: #003366;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
        <header>
            
            <nav>
                <ul>
                    <li><a href="adminDashboard.php">Back to Profile</a></li>
                </ul>
            </nav>
        </header>
       </div>
    <div class="wrapper">
        <h2>Admin Users</h2>
        <table>
            <thead>
                <tr>
                    <th>Admin ID</th>
                    <th>Admin Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($admin = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($admin['AdminID']); ?></td>
                    <td><?php echo htmlspecialchars($admin['AdminName']); ?></td>
                    <td class="action-cell">
                        <a href="deleteAdmins.php?AdminID=<?php echo $admin['AdminID']; ?>" 
                           class="btn delete-button" 
                           onclick="return confirm('Are you sure you want to delete this admin?');">
                            Remove Admin
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
$query->close();
$conn->close();
?>
