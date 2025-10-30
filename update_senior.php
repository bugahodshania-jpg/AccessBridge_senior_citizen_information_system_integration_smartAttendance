<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure all inputs are sanitized
    $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : null;
    $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
    $middle_name = isset($_POST['middle_name']) ? $_POST['middle_name'] : '';
    $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
    $name_ext = isset($_POST['name_ext']) ? $_POST['name_ext'] : '';
    $sex = isset($_POST['sex']) ? $_POST['sex'] : '';
    $civil_status = isset($_POST['civil_status']) ? $_POST['civil_status'] : '';
    $nationality = isset($_POST['nationality']) ? $_POST['nationality'] : '';
    $osca_id_number = isset($_POST['osca_id_number']) ? $_POST['osca_id_number'] : '';
    $birth_date = isset($_POST['birth_date']) ? $_POST['birth_date'] : '';
    $phone_number = isset($_POST['phone_number']) ? $_POST['phone_number'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $rfid = isset($_POST['rfid']) ? $_POST['rfid'] : '';

    // Validate ID
    if ($id === null) {
        header("Location: user_management_section.php?message=Invalid+ID");
        exit();
    }

    // Prepare the SQL update statement
    $stmt = $conn->prepare("UPDATE senior_data SET 
                first_name = ?, 
                middle_name = ?, 
                last_name = ?, 
                name_ext = ?, 
                sex = ?, 
                civil_status = ?, 
                nationality = ?, 
                osca_id_number = ?, 
                birth_date = ?, 
                phone_number = ?, 
                address = ?, 
                rfid = ? 
            WHERE id = ?");
    
    // Bind parameters
    $stmt->bind_param("ssssssssssssi", $first_name, $middle_name, $last_name, $name_ext, $sex, $civil_status, 
                        $nationality, $osca_id_number, $birth_date, $phone_number, $address, $rfid, $id);

    // Execute the query and check for success
    if ($stmt->execute()) {
        header("Location: user_management_section.php?message=Updated+Successfully");
    } else {
        header("Location: user_management_section.php?message=Error+Updating+Record");
    }

    $stmt->close();
}
?>
