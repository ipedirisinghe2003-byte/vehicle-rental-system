<?php
session_start();


include 'config.php';

$userid = $_SESSION['userid'];

$query = $conn->prepare("SELECT * FROM users WHERE userid = ?");
$query->bind_param("i", $userid);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found!";
    exit();
}

$query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing Executive Dashboard</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            color: #333;
        }

        .dashboard-wrapper {
            width: 80%;
            margin-top: 100%;
            margin: 0 auto;
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        header {
            background-color: #003366; 
            color: #fff;
            padding: 10px;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin-left: 15px;
        }

        nav ul {
            list-style-type: none;
            display: flex;
        }

        nav ul li {
            margin-right: 15px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        nav ul li a:hover {
            text-decoration: underline;
        }

        .profile-section {
            padding: 20px;
            margin-top: 20px;
        }

        .profile-section h3 {
            color: #003366;
            border-bottom: 2px solid #003366;
            display: inline-block;
            margin-bottom: 15px;
        }

        .profile-section p {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .profile-section p strong {
            color: #003366;
        }

        .profile-actions {
            margin-top: 20px;
        }

         
    .btn {
        display: inline-block;
        background-color: #003366; 
        color: #fff;               
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    
    .edit-button {
        margin-right: 10px; 
    }

    .delete-button {
        background-color: #DC3545; 
    }

    
    .btn:hover {
        background-color: #00509E; 
    }

    .delete-button:hover {
        background-color: #C82333; 
    }

        footer {
            text-align: center;
            margin-top: 44.5%;
            padding: 20px;
            background-color: #003366;
            color: #fff;
            border-radius: 0 0 8px 8px;
        }
        .add-v-button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .add-v-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <header>
            <h2>Welcome to the Marketing Executive Dashboard <?php echo htmlspecialchars($user['username']); ?></h2>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="carlist.html">Car List</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <a href="Marketing Executive/mExec.php" class="add-v-button">+ Add Vehicles </a>

        <section class="profile-section">
            <h3>Profile Information</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            

            <div class="profile-actions">
            <a href="editMExec.php?userid=<?php echo $userid; ?>" class="btn edit-button">Edit Profile</a>
            <a href="deleteMExec.php?userid=<?php echo $userid; ?>" 
             class="btn delete-button" 
             onclick="return confirm('Are you sure you want to delete your account?');">
              Delete Profile
             </a>
</div>
        </section>
    </div>

    <footer>
        <p>&copy; 2024 Vehicle Rental System. All rights reserved.</p>
    </footer>
</body>
</html>



<?php
$conn->close();
?>
