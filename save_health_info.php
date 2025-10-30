<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $osca_id_number = $_POST['osca_id_number'];

    // ✅ Check if osca_id_number exists in senior_data and get the senior_id
    $check_sql = "SELECT id FROM senior_data WHERE osca_id_number = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $osca_id_number);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows === 0) {
        echo "<script>alert('Invalid OSCA ID. Please register personal info first.');
              window.location.href='form_senior_data.php';</script>";
        exit;
    }

    // ✅ Fetch the senior_id
    $check_stmt->bind_result($senior_id);
    $check_stmt->fetch();
    $check_stmt->close();

    // ✅ Check if health info already exists
    $check_health_sql = "SELECT id FROM senior_health_info WHERE senior_id = ?";
    $check_health_stmt = $conn->prepare($check_health_sql);
    $check_health_stmt->bind_param("i", $senior_id);
    $check_health_stmt->execute();
    $check_health_stmt->store_result();

    if ($check_health_stmt->num_rows > 0) {
        echo "<script>alert('Health information already exists for this senior.'); window.location.href='webpage.php';</script>";
        exit;
    }

    $check_health_stmt->close();

    // ✅ General health info
    $height_cm = $_POST['height_cm'];
    $weight_kg = $_POST['weight_kg'];
    $blood_type = $_POST['blood_type'];
    $allergies = $_POST['allergies'];
    $disabilities = $_POST['disabilities'];
    $chronic_conditions = $_POST['chronic_conditions'];
    $past_illnesses = $_POST['past_illnesses'];
    $surgical_history = $_POST['surgical_history'];
    $health_remarks = $_POST['health_remarks'];
    $checkup_schedule = $_POST['checkup_schedule'];
    $recent_checkup_date = $_POST['recent_checkup_date'];
    $bp_monitoring_needed = $_POST['bp_monitoring_needed'];
    $glucose_monitoring_needed = $_POST['glucose_monitoring_needed'];
    $mobility_assistance = $_POST['mobility_assistance'];

    // ✅ Insert into senior_health_info
    $sql_health = "INSERT INTO senior_health_info (
        senior_id, height_cm, weight_kg, blood_type, allergies, disabilities,
        chronic_conditions, past_illnesses, surgical_history, 
        health_remarks, checkup_schedule, recent_checkup_date, bp_monitoring_needed,
        glucose_monitoring_needed, mobility_assistance
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql_health);
    $stmt->bind_param("iddsssssssssiss", $senior_id, $height_cm, $weight_kg, $blood_type, $allergies, $disabilities,
        $chronic_conditions, $past_illnesses, $surgical_history,
        $health_remarks, $checkup_schedule, $recent_checkup_date, $bp_monitoring_needed,
        $glucose_monitoring_needed, $mobility_assistance);

    if (!$stmt->execute()) {
        die("Error saving health info: " . $stmt->error);
    }
    $stmt->close();

    // ✅ Insert medication info if provided
    $medication_name = $_POST['medication_name'];
    $dosage = $_POST['dosage'];
    $frequency = $_POST['frequency'];
    $prescribing_doctor = $_POST['prescribing_doctor'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $notes = $_POST['notes'];

    if (!empty($medication_name)) {
        $sql_med = "INSERT INTO senior_medications (
            senior_id, medication_name, dosage, frequency, prescribing_doctor,
            start_date, end_date, notes, osca_id_number
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt2 = $conn->prepare($sql_med);
        $stmt2->bind_param("issssssss", $senior_id, $medication_name, $dosage, $frequency,
            $prescribing_doctor, $start_date, $end_date, $notes, $osca_id_number);

        if (!$stmt2->execute()) {
            die("Error saving medication info: " . $stmt2->error);
        }
        $stmt2->close();
    }

    echo "<script>alert('Health information saved successfully.'); window.location.href='webpage.php';</script>";
} else {
    echo "Invalid request.";
}
?>
