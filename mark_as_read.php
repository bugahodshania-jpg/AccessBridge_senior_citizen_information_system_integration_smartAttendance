<?php
session_start();
$conn = new mysqli("localhost", "root", "", "accessbridge_system");
$user_email = $_SESSION['email'] ?? '';
$conn->query("UPDATE messages SET is_read = 1 WHERE receiver_email = '$user_email'");
