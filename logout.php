<?php
session_start();
session_destroy(); // Destroy the current session
header("Location: webpage.php"); // Redirect to login page
exit();
?>