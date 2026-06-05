<?php
session_start();
include 'config.php';

if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid = $_POST['cid'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $query = $conn->prepare("UPDATE contactUs SET name = ?, phone = ?, email = ?, message = ? WHERE cid = ?");
    $query->bind_param("ssssi", $name, $phone, $email, $message, $cid);
    
    if ($query->execute()) {
        header("Location: myMessages.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$cid = $_GET['id'];
$query = $conn->prepare("SELECT * FROM contactUs WHERE cid = ?");
$query->bind_param("i", $cid);
$query->execute();
$result = $query->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: auto;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Edit Your Message Here...</h2>
    <form action="editContact.php" method="post">
        <input type="hidden" name="cid" value="<?php echo htmlspecialchars($row['cid']); ?>">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="4" required><?php echo htmlspecialchars($row['message']); ?></textarea>

        <button type="submit">Update</button>
    </form>
</body>
</html>

<?php
$query->close();
$conn->close();
?>
