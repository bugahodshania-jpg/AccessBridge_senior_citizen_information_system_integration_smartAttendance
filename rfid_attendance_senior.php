<?php

date_default_timezone_set('Asia/Manila'); // or whatever timezone you're in

file_put_contents("debug_log.txt", "PHP Time: " . date("Y-m-d H:i:s") . "\n", FILE_APPEND);


$host = "localhost";
$user = "root";
$pass = "";
$db = "accessbridge_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$rfid = strtolower(trim($_GET['rfid'] ?? ''));

// Debug log
file_put_contents("debug_log.txt", "Received RFID: " . $rfid . PHP_EOL, FILE_APPEND);

if ($rfid != '') {
    $stmt = $conn->prepare("SELECT id, last_name FROM senior_data WHERE rfid = ?");
    $stmt->bind_param("s", $rfid);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($senior_id, $last_name);
        $stmt->fetch();

        $current_date = date("Y-m-d");
        $current_time = date("H:i:s");
        $timestamp = date("Y-m-d H:i:s");

        $config_result = $conn->query("SELECT present_start, late_start, absent_start FROM attendance_config LIMIT 1");

        if ($config_result && $config_result->num_rows > 0) {
            $config = $config_result->fetch_assoc();
            $present_start = $config['present_start'];
            $late_start = $config['late_start'];
            $absent_start = $config['absent_start'];

            if ($current_time <= $present_start) {
                $status = "Present";
            } elseif ($current_time <= $late_start) {
                $status = "Late";
            } else {
                $status = "Absent";
            }

            $insert = $conn->prepare("INSERT INTO attendance (rfid, senior_id, surname, date, time, timestamp, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert->bind_param("sisssss", $rfid, $senior_id, $last_name, $current_date, $current_time, $timestamp, $status);
            $insert->execute();

            // Format response for Arduino LCD
            echo "$last_name,$status,$timestamp";
        } else {
            echo "Attendance config not found.";
        }
    } else {
        echo "RFID not found.";
    }

    $stmt->close();
} else {
    echo "No RFID provided.";
}

$conn->close();
?>
