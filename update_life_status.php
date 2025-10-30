<?php
session_start();
include 'db_connection.php';

if ($_SESSION['role'] === 'admin' && isset($_POST['update'])) {
    $id = $_POST['senior_id'];
    $life_status = $_POST['life_status'];

    $stmt = $conn->prepare("UPDATE senior_data SET life_status = ? WHERE id = ?");
    $stmt->bind_param("si", $life_status, $id);
    
    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?success=Life status updated");
    } else {
        echo "Failed to update.";
    }
} else {
    echo "Unauthorized access.";
}
?>
