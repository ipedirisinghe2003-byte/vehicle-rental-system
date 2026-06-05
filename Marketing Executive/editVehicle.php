<?php
include 'config.php';

if (isset($_GET['id'])) {
    $vehicleId = $_GET['id'];

    $query = $conn->prepare("SELECT * FROM vehicle WHERE vid = ?");
    $query->bind_param("i", $vehicleId);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 1) {
        $vehicle = $result->fetch_assoc();
    } else {
        echo "Vehicle not found.";
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $category = $_POST['category'];
        $brand = $_POST['brand'];
        $transmission = $_POST['transmission'];

        $updateQuery = $conn->prepare("UPDATE vehicle SET cat = ?, brand = ?, transmission = ? WHERE vid = ?");
        $updateQuery->bind_param("sssi", $category, $brand, $transmission, $vehicleId);

        if ($updateQuery->execute()) {
            header("Location:mExec.php");
            exit();
        } else {
            echo "Error updating vehicle: " . $conn->error;
        }
    }
} else {
    echo "No vehicle ID provided.";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Vehicle</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background-color: #f4f4f4;
}

h1 {
    text-align: center;
    color: #333;
}

form {
    max-width: 500px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
}

input[type="text"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
}

button {
    padding: 10px 15px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
}

button:hover {
    background-color: #45a049;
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
    <h1>Edit Vehicle Details</h1>
    <form action="" method="POST">
        <label for="category">Category:</label>
        <input type="text" name="category" value="<?php echo htmlspecialchars($vehicle['cat']); ?>" required>

        <label for="brand">Brand:</label>
        <input type="text" name="brand" value="<?php echo htmlspecialchars($vehicle['brand']); ?>" required>

        <label for="transmission">Transmission:</label>
        <input type="text" name="transmission" value="<?php echo htmlspecialchars($vehicle['transmission']); ?>" required>

        <button type="submit">Update Vehicle</button>
    </form>
    <a href="/Vehicle Rental System/carlist.html">Cancel</a>
</body>
</html>
