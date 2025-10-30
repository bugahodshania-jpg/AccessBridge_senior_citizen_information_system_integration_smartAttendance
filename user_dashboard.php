<?php
session_start();
$conn = new mysqli("localhost", "root", "", "accessbridge_system");

if (!isset($_SESSION['user_id'])) {
    header("Location: webpage.php");
    exit;
}

$senior_id = $_SESSION['user_id'];

// Handle Add
if (isset($_POST['add_medicine'])) {
    $stmt = $conn->prepare("INSERT INTO medicine_inventory (senior_id, medicine_name, quantity, date_received, notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $senior_id, $_POST['medicine_name'], $_POST['quantity'], $_POST['date_received'], $_POST['notes']);
    $stmt->execute();
    $_SESSION['message'] = "Medicine added successfully.";
    $_SESSION['message_type'] = "success";
    header("Location: user_medicine_inventory.php");
    exit;
}

// Handle Edit
if (isset($_POST['edit_medicine'])) {
    $stmt = $conn->prepare("UPDATE medicine_inventory SET medicine_name=?, quantity=?, date_received=?, notes=? WHERE id=? AND senior_id=?");
    $stmt->bind_param("sissii", $_POST['medicine_name'], $_POST['quantity'], $_POST['date_received'], $_POST['notes'], $_POST['id'], $senior_id);
    $stmt->execute();
    $_SESSION['message'] = "Medicine updated successfully.";
    $_SESSION['message_type'] = "success";
    header("Location: user_medicine_inventory.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    // Future delete handler here
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Dashboard</title>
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

    .logo {
      font-size: .7cm;
      color: #fcfcf9;
      user-select: none;
      margin-right: auto;
      padding: 0%;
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
    <h2 class="logo">AccessBridge</h2>
  </header>

  <div class="sidebar" id="sidebar">
    <br><br><br>
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <div class="profile">
      <div style="font-size: 45px; margin-bottom: 10px;">
        <i class="bi bi-person-circle"></i>
      </div>
      <div class="name">USER</div>
    </div>


    <a href="user_dashboard.php"><span class="nav-icon"><i class="bi bi-house-door-fill"></i></span><span class="nav-text">My Dashboard</span></a>
    <a href="user_account.php"><span class="nav-icon"><i class="bi bi-person-circle"></i></span><span class="nav-text">Account</span></a>
    <a href="user_attendance.php"><span class="nav-icon"><i class="bi bi-calendar-check-fill"></i></span><span class="nav-text">Attendance</span></a>
    <a href="User_medicine.php"><span class="nav-icon"><i class="bi bi-capsule-pill"></i></span><span class="nav-text">Medicine Received</span></a>
    <a href="user_assistance.php"><span class="nav-icon"><i class="bi bi-piggy-bank-fill"></i></span><span class="nav-text">Assistance</span></a>
    <a href="user_change_pass.php">
  <span class="nav-icon"><i class="bi bi-gear-fill"></i></span>
  <span class="nav-text">Settings</span>
</a>
    <a href="logout.php"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span class="nav-text">Log Out</span></a>
      
  </div>

  <div class="main-content" id="mainContent">

<?php

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: webpage.php");  // change to your actual login page
    exit;
}

$conn = new mysqli("localhost", "root", "", "accessbridge_system");
$user_id = $_SESSION['user_id'];

$current_date = date("F j, Y");

// Get senior info for this user
$sql_senior = "SELECT id, first_name, middle_name, last_name, name_ext FROM senior_data WHERE user_id = ?";
$stmt_senior = $conn->prepare($sql_senior);
$stmt_senior->bind_param("i", $user_id);
$stmt_senior->execute();
$result_senior = $stmt_senior->get_result();

if ($result_senior->num_rows == 0) {
    die("No senior record found for this user.");
}

$row_senior = $result_senior->fetch_assoc();
$senior_id = $row_senior['id'];

// Build full name nicely
$full_name = $row_senior['first_name'];
if (!empty($row_senior['middle_name'])) {
    $full_name .= ' ' . $row_senior['middle_name'];
}
$full_name .= ' ' . $row_senior['last_name'];
if (!empty($row_senior['name_ext'])) {
    $full_name .= ' ';
}

// Get attendance records for this senior
$sql_attendance = "SELECT date, time, status FROM attendance WHERE senior_id = ? ORDER BY date DESC, time DESC";
$stmt_attendance = $conn->prepare($sql_attendance);
$stmt_attendance->bind_param("i", $senior_id);
$stmt_attendance->execute();
$result_attendance = $stmt_attendance->get_result();

// Count statuses
$present_count = 0;
$absent_count = 0;
$late_count = 0;

$attendance_rows = [];
while ($row = $result_attendance->fetch_assoc()) {
    $attendance_rows[] = $row;
    switch ($row['status']) {
        case 'Present':
            $present_count++;
            break;
        case 'Absent':
            $absent_count++;
            break;
        case 'Late':
            $late_count++;
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Users Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-3">👋 Welcome, <?= htmlspecialchars($full_name) ?>!</h2>
    <hr><br>
    <div class="row mb-4">
        <div class="col-md-4">
        <div class="card text-white" style="background-color: #010918;"> 
                <div class="card-body">
                    <h5 class="card-title">Present</h5>
                    <p class="card-text" style="font-size: 2em;"><?= $present_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
        <div class="card text-white" style="background-color: #010918;"> 
                <div class="card-body">
                    <h5 class="card-title">Absent</h5>
                    <p class="card-text" style="font-size: 2em;"><?= $absent_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
        <div class="card text-white" style="background-color: #181B21; height: 115px;"> 
                <div class="card-body">
                    <h5 class="card-title">Date</h5>
                    <p class="card-text mb-1" style="font-size: 1.5em;"> <?= $current_date ?></p>
                </div>
            </div>
        </div>
        
    </div><hr>

      <div class="container">
        <h2 class="mb-4">Cash Assistance Summary</h2>
        <div class="row mb-4">
            <?php
            $total_amount = 0;
            $result = $conn->query("SELECT SUM(amount) AS total FROM cash_assistance_inventory WHERE senior_id = $senior_id");
            if ($row = $result->fetch_assoc()) {
                $total_amount = $row['total'] ?? 0;
            }
            ?>
            <div class="col-md-6">
                <div class="card text-white bg-success mb-3" style="background-color: #010918;">
                    <div class="card-body" style="background-color: #010918;">
                        <h5 class="card-title">Total Assistance Received</h5>
                        <p class="card-text h4">₱<?php echo number_format($total_amount, 2); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <canvas id="assistanceChart" height="120"></canvas>

        <?php
        $labels = [];
        $data = [];
        $query = $conn->query("SELECT assistance_type, SUM(amount) as total FROM cash_assistance_inventory WHERE senior_id = $senior_id GROUP BY assistance_type");
        while ($row = $query->fetch_assoc()) {
            $labels[] = $row['assistance_type'];
            $data[] = $row['total'];
        }
        ?>

        <hr class="my-5">

        <h2 class="mb-4">Medicine Inventory Summary</h2>
        <canvas id="medicineChart" height="120"></canvas>

        <?php
        $med_labels = [];
        $med_data = [];
        $query = $conn->query("SELECT medicine_name, SUM(quantity) as total_qty FROM medicine_inventory WHERE senior_id = $senior_id GROUP BY medicine_name");
        while ($row = $query->fetch_assoc()) {
            $med_labels[] = $row['medicine_name'];
            $med_data[] = $row['total_qty'];
        }
        ?>
    </div>

    <script>
    // Cash Assistance Chart
    const ctx1 = document.getElementById('assistanceChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Total Amount by Type',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Amount (₱)'
                    }
                }
            }
        }
    });

    // Medicine Inventory Chart
    const ctx2 = document.getElementById('medicineChart').getContext('2d');
    new Chart(ctx2, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($med_labels); ?>,
            datasets: [{
                label: 'Quantity',
                data: <?php echo json_encode($med_data); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(153, 102, 255, 0.6)',
                    'rgba(255, 159, 64, 0.6)',
                    'rgba(54, 162, 235, 0.6)'
                ],
                borderColor: 'rgba(255, 255, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Medicine Quantity Distribution'
                }
            }
        }
    });
    </script>

</div>

  <script>
    function toggleSidebar() { 
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>
