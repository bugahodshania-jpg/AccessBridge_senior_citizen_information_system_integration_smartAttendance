<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get submitted names
    $submittedFirstName = trim(strtolower($_POST['first_name']));
    $submittedLastName = trim(strtolower($_POST['last_name']));

    // Check if user exists in `users` table
    $checkUserQuery = "SELECT id FROM users WHERE LOWER(first_name) = ? AND LOWER(last_name) = ?";
    $checkUserStmt = $conn->prepare($checkUserQuery);
    $checkUserStmt->bind_param("ss", $submittedFirstName, $submittedLastName);
    $checkUserStmt->execute();
    $userResult = $checkUserStmt->get_result();

    if ($userResult->num_rows === 0) {
        echo "<script>alert('This person does not have a registered account. Please register first.'); window.history.back();</script>";
        exit;
    }

    // Get user ID from matching user
    $user = $userResult->fetch_assoc();
    $user_id = $user['id'];

    // Check if senior profile already exists for this user
    $checkSeniorQuery = "SELECT id FROM senior_data WHERE user_id = ?";
    $checkSeniorStmt = $conn->prepare($checkSeniorQuery);
    $checkSeniorStmt->bind_param("i", $user_id);
    $checkSeniorStmt->execute();
    $seniorResult = $checkSeniorStmt->get_result();

    if ($seniorResult->num_rows > 0) {
        echo "<script>alert('A senior profile already exists for this user.'); window.history.back();</script>";
        exit;
    }

    // Get other form data
    $middle_name = $_POST['middle_name'];
    $name_ext = $_POST['name_ext'];
    $birth_date = $_POST['birth_date'];
    $sex = $_POST['sex'];
    $civil_status = $_POST['civil_status'];
    $nationality = $_POST['nationality'];
    $address = $_POST['address'];
    $phone_number = $_POST['phone_number'];
    $guardian_contact = $_POST['guardian_contact'];
    $osca_id_number = $_POST['osca_id_number'];
    $rfid = $_POST['rfid'];
    $barangay = $_POST['barangay'];

    // Profile picture handling
    $profile_picture = "";
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $target_file = $target_dir . basename($_FILES['profile_picture']['name']);
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
            $profile_picture = $target_file;
        } else {
            echo "<script>alert('Error uploading file.'); window.history.back();</script>";
            exit;
        }
    }

    // Insert into senior_data
    $insertQuery = "INSERT INTO senior_data (
        user_id, first_name, middle_name, last_name, name_ext, birth_date, sex, civil_status, 
        nationality, address, phone_number, guardian_contact, profile_picture, osca_id_number, 
        rfid, barangay
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param(
        "isssssssssssssss",
        $user_id, $_POST['first_name'], $middle_name, $_POST['last_name'], $name_ext,
        $birth_date, $sex, $civil_status, $nationality, $address,
        $phone_number, $guardian_contact, $profile_picture,
        $osca_id_number, $rfid, $barangay
    );

    if ($insertStmt->execute()) {
        echo "<script>alert('Senior data saved successfully.'); window.location.href='form_health_info.php';</script>";
    } else {
        echo "Error: " . $insertStmt->error;
    }

    $insertStmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}
?>
