<?php
session_start();
include 'config.php';

if (!isset($_SESSION['adminID'])) {
    header("Location: adminlogin.html");
    exit();
}

$adminID = $_GET['id'];

$query = $conn->prepare("SELECT * FROM admin WHERE AdminID = ?");
$query->bind_param("i", $adminID);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "Admin not found!";
    exit();
}

$admin = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminName = $_POST['adminName'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateQuery = $conn->prepare("UPDATE admin SET AdminName = ?, password = ? WHERE AdminID = ?");
        $updateQuery->bind_param("ssi", $adminName, $hashedPassword, $adminID);
    } else {
        $updateQuery = $conn->prepare("UPDATE admin SET AdminName = ? WHERE AdminID = ?");
        $updateQuery->bind_param("si", $adminName, $adminID);
    }

    if ($updateQuery->execute()) {
        header("Location: allAdmins.php");
        exit();
    } else {
        echo "Error updating admin: " . $conn->error;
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
    <title>Edit Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .edit-admin-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            margin-bottom: 5px;
            display: block;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="edit-admin-form">
        <h2>Edit Admin</h2>
        <form method="POST">
            <label for="adminName">Admin Name:</label>
            <input type="text" id="adminName" name="adminName" value="<?php echo htmlspecialchars($admin['AdminName']); ?>" required>
            
            <label for="password">New Password (leave blank to keep current password):</label>
            <input type="password" id="password" name="password">
            
            <button type="submit">Save Changes</button>
        </form>
        <a href="allAdmins.php">Cancel</a>
    </div>
</body>
</html>
