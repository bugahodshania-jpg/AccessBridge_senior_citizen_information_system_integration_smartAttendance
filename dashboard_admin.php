<?php
include 'db_connection.php';
date_default_timezone_set('Asia/Manila'); // ✅ Set the correct timezone

$today = date('Y-m-d');

// Total Senior Citizens
$total_seniors = $conn->query("SELECT COUNT(*) AS total FROM senior_data")->fetch_assoc()["total"];

// Meeting Attendance
$present_meeting = $conn->query("SELECT COUNT(DISTINCT rfid) AS total FROM attendance WHERE date = '$today' AND status != 'Absent'")->fetch_assoc()['total'];
$absent_meeting = $conn->query("SELECT COUNT(DISTINCT rfid) AS total FROM attendance WHERE date = '$today' AND status = 'Absent'")->fetch_assoc()['total'];

// Gender Counts
$male_count = $conn->query("SELECT COUNT(*) AS total FROM senior_data WHERE sex = 'Male'")->fetch_assoc()['total'];
$female_count = $conn->query("SELECT COUNT(*) AS total FROM senior_data WHERE sex = 'Female'")->fetch_assoc()['total'];


$total_amount = 0;
$result = $conn->query("SELECT SUM(amount) AS total FROM cash_assistance_inventory");
if ($row = $result->fetch_assoc()) {
$total_amount = $row['total'] ?? 0;
}
               
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 70px;
      padding: 0px 30px;
      background-color: hsl(244, 44.40%, 7.10%);
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 99;
    }


    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: rgb(17, 19, 34);
      color: white;
      transition: all 0.3s;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .sidebar.collapsed {
      width: 70px;
    }

    .toggle-btn {
      background: none;
      border: none;
      color: white;
      font-size: 24px;
      padding: 15px;
      align-self: flex-start;
    }

    .profile {
      padding: 20px 0;
      text-align: center;
    }

    .profile img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
    }

    .profile .name {
      font-size: 1rem;
    }

    .sidebar a {
      color: white;
      padding: 15px;
      display: flex;
      align-items: center;
      width: 100%;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    .nav-icon {
      width: 30px;
      text-align: center;
    }

    .nav-text {
      flex-grow: 1;
    }

    .sidebar.collapsed .nav-text,
    .sidebar.collapsed .profile .name {
      display: none;
    }

    .main-content {
      margin-left: 250px;
      transition: margin-left 0.3s;
      padding: 90px 20px 20px;
    }

    .main-content.collapsed {
      margin-left: 70px;
    }

    .card-hover {
      background-color: white;
      border-color: rgb(221, 222, 230);
      box-shadow: 0 4px 12px rgba(21, 22, 41, 0.349);
      transition: box-shadow 0.3s ease, transform 0.3s ease;
    }

    .card-hover:hover {
      transform: translateY(-5px);
      background-color: rgba(76, 85, 97, 0.6);
    }
  </style>
</head>
<body>

  <header>
    <h2 style="font-size: .7cm; color: #fcfcf9; user-select: none; margin-right: auto; padding: 0%;">AccessBridge</h2>
  </header>

  <div class="sidebar" id="sidebar">
    <br><br><br>
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <div class="profile">
      <div style="font-size: 45px; margin-bottom: 10px;">
        <i class="bi bi-person-circle"></i>
      </div>
      <div class="name">ADMIN</div>
    </div>


    <a href="#dashboard_admin.php"><span class="nav-icon"><i class="bi bi-speedometer2"></i></span><span class="nav-text">Dashboard</span></a>
    <a href="user_management_section.php"><span class="nav-icon"><i class="bi bi-people-fill"></i></span><span class="nav-text">Users</span></a>
    <a href="reports_section.php"><span class="nav-icon"><i class="bi bi-bar-chart-line-fill"></i></span><span class="nav-text">Reports</span></a>
    <a href="attendance_section.php"><span class="nav-icon"><i class="bi bi-person-check-fill"></i></span><span class="nav-text">Attendance</span></a>
    <a href="medicine_inventory.php"><span class="nav-icon"><i class="bi bi-capsule"></i></span><span class="nav-text">Medicine Inventory</span></a>
    <a href="cash_assistance_inventory.php"><span class="nav-icon"><i class="bi bi-wallet2"></i></span><span class="nav-text">Cash Assistance Inventory</span></a>
    <a href="message_section.php"><span class="nav-icon"><i class="bi bi-envelope-fill"></i></span><span class="nav-text">Message</span></a>
    <a href="logout.php"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span class="nav-text">Log Out</span></a>
  
  </div>

  <div class="main-content" id="mainContent">
    <br><h1>Dashboard</h1><br>
    <div class="row mb-4">
      <div class="card text-white" style="background-color: #010918;">
          <div class="card-body">
            <h5 class="card-title">Total Assistance Received</h5>
            <p class="card-text h4">₱<?php echo number_format($total_amount, 2); ?></p>
          </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card card-hover text-black" style="height: 200px !important;">
          <div class="card-body">
            <h5 class="card-title">Total Users</h5><hr>
            <p class="card-text fs-4" style="font-size: 2em !important;"><?= $total_seniors ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card card-hover text-black" style="height: 200px !important;">
          <div class="card-body">
            <h5 class="card-title">Meeting Attendance</h5><hr>
            <p class="card-text fs-5">Present: <?= $present_meeting ?></p>
            <p class="card-text fs-5">Absent: <?= $absent_meeting ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card card-hover text-black"  style="height: 200px !important;">
          <div class="card-body">
            <h5 class="card-title">Date & Time</h5><hr>
            <p class="card-text fs-4"><?= date('F j, Y') ?></p>
            <p class="card-text fs-4"><?= date('h:i A') ?></p> <!-- Replace "BUTNGAN PA" -->
          </div>
        </div>
      </div>
      
      <div class="col-md-12 mb-4">
        <div class="card card-hover text-black">
          <div class="card-body">
            <h5 class="card-title">Gender Distribution</h5><hr>
            <div style="height: 300px;">
              <canvas id="genderChart" style="height: 300px !important; width: 300px !important "></canvas>
            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

    const ctx = document.getElementById('genderChart').getContext('2d');
    const genderChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: ['Male', 'Female'],
        datasets: [{
          data: [<?= $male_count ?>, <?= $female_count ?>],
          backgroundColor: ['#4e73df', '#1cc88a'],
          hoverBackgroundColor: ['#2e59d9', '#17a673'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          },
          tooltip: {
            enabled: true
          }
        }
      }
    });
  </script>
</body>
</html>
