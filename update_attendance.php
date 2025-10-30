
<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

// Get data from form
$rfid = $_POST['rfid'];
$surname = $_POST['surname'];
$date = $_POST['date'];
$time = $_POST['time'];
$status = $_POST['status'];
$attendance_id = $_POST['attendance_id'] ?? null;

// 🔍 Find student ID from RFID
$studentQuery = $conn->query("SELECT id FROM student_data WHERE rfid = '$rfid'");
$studentRow = $studentQuery->fetch_assoc();
$student_id = $studentRow ? $studentRow['id'] : null;

// ✅ Now insert or update attendance
if ($attendance_id) {
    // Update
    $stmt = $conn->prepare("UPDATE attendance SET rfid=?, surname=?, date=?, time=?, status=?, student_id=? WHERE id=?");
    $stmt->bind_param("ssssssi", $rfid, $surname, $date, $time, $status, $student_id, $attendance_id);
} else {
    // Insert
    $stmt = $conn->prepare("INSERT INTO attendance (rfid, surname, date, time, status, student_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $rfid, $surname, $date, $time, $status, $student_id);
}
$stmt->execute();
header("Location: attendance_section.php");
?>
