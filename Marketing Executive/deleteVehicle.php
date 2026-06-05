<?php
include 'config.php';

if (isset($_GET['id'])) {
    $vehicleId = $_GET['id'];

    $deleteQuery = $conn->prepare("DELETE FROM vehicle WHERE vid = ?");
    $deleteQuery->bind_param("i", $vehicleId);

    if ($deleteQuery->execute()) {
        header("Location:mExec.php");
        exit();
    } else {
        echo "Error deleting vehicle: " . $conn->error;
    }
} else {
    echo "No vehicle ID provided.";
}

$conn->close();
?>
