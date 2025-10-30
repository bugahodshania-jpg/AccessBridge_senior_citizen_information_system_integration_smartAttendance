<?php
// Start the session
session_start();

include 'db_connection.php';

// Retrieve form data
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validate input
$errors = [];

// Check if passwords match
if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

// Check if email already exists
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $errors[] = "Email already taken.";
}

if (empty($errors)) {
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user data into the database
    $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);
    
    if ($stmt->execute()) {
        // Store session variables
        $_SESSION['user_email'] = $email;

        // Show alert and redirect
        echo "<script>
            alert('Registration successful! Please complete your profile by filling out the Senior Information Form.');
            window.location.href = 'form_senior_data.php';
        </script>";
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
}

// Close the connection
$stmt->close();
$conn->close();
?>
