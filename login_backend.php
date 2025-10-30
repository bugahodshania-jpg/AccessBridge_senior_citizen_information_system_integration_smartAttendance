<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $selected_role = $_POST['role'];

    // Prepare and execute the query
    $stmt = $conn->prepare("SELECT id, first_name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if user exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $first_name, $hashed_password, $user_role);
        $stmt->fetch();

        // Check password and role
        if (password_verify($password, $hashed_password) && $user_role === $selected_role) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['first_name'] = $first_name; // ✅ Store first name
            $_SESSION['role'] = $user_role;

            // Redirect based on role
            if ($user_role === 'admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password or role.";
            header("Location: webpage.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email not found.";
        header("Location: webpage.php");
        exit();
    }
} else {
    header("Location: webpage.php");
    exit();
}
?>
