<?php
include 'db_connection.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id']; // Cast to integer for safety

    $stmt = $conn->prepare("DELETE FROM senior_data WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: user_management_section.php?message=Record+Deleted+Successfully");
        exit();
    } else {
        header("Location: user_management_section.php?message=Error+deleting+record");
        exit();
    }

    $stmt->close();
} else {
    header("Location: user_management_section.php?message=Invalid+ID");
    exit();
}
?>
