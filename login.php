<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        echo "Please fill in both fields.";
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['userid'] = $user['userid'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'user') {
                header("Location: userDashboard.php");
                exit();
            } elseif ($user['role'] =='marketing_executive' ) {
                header("Location: marketingDashboard.php");
                exit();
            } else {
                header("Location: error.php");
                exit();
            }
        } else {
            echo "<script>alert('Invalid Password!'); window.location.href = 'login.html';</script>";
            exit; 
        }
    } else {
        echo "No account found with that email.";
    }

    $stmt->close();
    $conn->close();
}
?>
