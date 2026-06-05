<?php
session_start(); // Start the session
include 'config.php'; // Include your database configuration



// Fetch user information from the database
$user_id = $_SESSION['userid'];
$sql = "SELECT username, phone, email, role FROM users WHERE userid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "No user found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
}

.wrapper {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

/* Header Styles */
header {
    background-color: #1E2A38; /* Dark Blue */
    color: #fff;
    padding: 20px;
    text-align: center;
    border-radius: 10px 10px 0 0;
}

header h1 {
    margin: 0;
    font-size: 2rem;
}

nav ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
}

nav ul li {
    display: inline;
    margin-right: 15px;
}

nav ul li a {
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1rem;
}

nav ul li a:hover {
    text-decoration: underline;
}

/* Profile Section */
.profile-section {
    padding: 20px;
}

.profile-section h2 {
    color: #1E2A38;
    font-size: 1.8rem;
    border-bottom: 2px solid #1E2A38;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.profile-section p {
    font-size: 1.2rem;
    margin: 10px 0;
    color: #333;
}

.profile-section strong {
    color: #1E2A38;
}

/* Buttons */
.buttons {
    margin-top: 20px;
}

.edit-button, .delete-button {
    background-color: #007BFF; /* Blue */
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    text-decoration: none;
    display: inline-block;
}

.edit-button {
    background-color: #007BFF; /* Blue */
    margin-right: 10px;
}

.delete-button {
    background-color: #DC3545; /* Red */
}

.edit-button:hover, .delete-button:hover {
    opacity: 0.8;
}

form {
    display: inline-block;
}

/* Footer */
footer {
    background-color: #1E2A38;
    color: white;
    text-align: center;
    padding: 10px;
    border-radius: 0 0 10px 10px;
    margin-top: 40px;
}

    </style>
</head>
<body>
    <div class="wrapper">
        <header>
            <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>
            <nav>
                <ul>
                    <li><a href="index.html">Home |</a></li>
                    <li><a href="about.html">About |</a></li>
                    <li><a href="contact.html">Contact |</a></li>
                    <li><a href="carlist.html">Car List |</a></li>
                    <li><a href="login.html">Logout</a></li>
                </ul>
            </nav>
        </header>

        <section class="profile-section">
            <h2>Your Profile Information</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>

            <div class="buttons">
                <a href="editProfile.php?userid=<?php echo $user_id; ?>" class="edit-button">Edit Profile</a>
                <a href="deleteProfile.php?userid=<?php echo $user_id; ?>" 
                 class="delete-button" 
                 onclick="return confirm('Are you sure you want to delete your account?');">
                 Delete Profile
                </a>

                <!-- <form action="deleteProfile.php" method="POST" style="display:inline;">
                    <input type="hidden" name="userid" value="<?php echo $user_id; ?>">
                    <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete your account?');">Delete Account</button>
                </form> -->
            </div>
        </section>
    </div>
</body>
</html>
