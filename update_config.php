<?php
$conn = new mysqli("localhost", "root", "", "accessbridge_system");

$id = $_POST['id'];
$present_start = $_POST['present_start'];
$late_start = $_POST['late_start'];
$absent_start = $_POST['absent_start'];

$conn->query("UPDATE attendance_config SET 
  present_start = '$present_start',
  late_start = '$late_start',
  absent_start = '$absent_start'
  WHERE id = $id
");

header("Location: attendance_section.php"); // redirect back to dashboard
exit();
