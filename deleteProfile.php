<?php
session_start(); // Start the session
include 'config.php'; 


if (!isset($_SESSION['userid'])) {
    header("Location: login.html"); 
    exit;
}


if (isset($_GET['userid'])) {
    $user_id = $_GET['userid'];

    
    if ($user_id == $_SESSION['userid']) {
        
        $sql = "DELETE FROM users WHERE userid = ?";
        $stmt = $conn->prepare($sql);

        
        if ($stmt === false) {
            die("Error preparing SQL statement: " . $conn->error);
        }

        
        $stmt->bind_param("i", $user_id);

        
        if ($stmt->execute()) {
            
            $stmt->close();

            
            session_destroy();
            header("Location: index.html"); 
            exit;
        } else {
            echo "Error deleting account: " . $stmt->error;
        }
    } else {
        echo "You are not authorized to delete this account.";
    }
} else {
    echo "No user ID specified.";
}

// Close the connection
$conn->close();
?>
