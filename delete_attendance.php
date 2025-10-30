<?php
$conn = new mysqli("localhost", "root", "", "accessbridge_system");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: attendance_section.php");
exit();
?>
