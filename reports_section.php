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
    .logo {
      font-size: .7cm;
      color: #fcfcf9;
      user-select: none;
      margin-right: auto;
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
    <div class="name">ADMIN</div>
  </div>
  <a href="dashboard_admin.php"><span class="nav-icon"><i class="bi bi-speedometer2"></i></span><span class="nav-text">Dashboard</span></a>
  <a href="user_management_section.php"><span class="nav-icon"><i class="bi bi-people-fill"></i></span><span class="nav-text">Users</span></a>
  <a href="reports_section.php"><span class="nav-icon"><i class="bi bi-bar-chart-line-fill"></i></span><span class="nav-text">Reports</span></a>
  <a href="attendance_section.php"><span class="nav-icon"><i class="bi bi-person-check-fill"></i></span><span class="nav-text">Attendance</span></a>
  <a href="medicine_inventory.php"><span class="nav-icon"><i class="bi bi-capsule"></i></span><span class="nav-text">Medicine Inventory</span></a>
  <a href="cash_assistance_inventory.php"><span class="nav-icon"><i class="bi bi-wallet2"></i></span><span class="nav-text">Cash Assistance Inventory</span></a>
  <a href="message_section.php"><span class="nav-icon"><i class="bi bi-envelope-fill"></i></span><span class="nav-text">Message</span></a>
  <a href="logout.php"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span class="nav-text">Log Out</span></a>
</div>

<div class="main-content" id="mainContent">
  <div class="container">
    <?php
      include('db_connection.php');

      // Medicine Inventory
      $medicines = [];
      $quantities = [];
      $result = $conn->query("SELECT medicine_name, SUM(quantity) AS total_quantity FROM medicine_inventory GROUP BY medicine_name");
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $medicines[] = $row['medicine_name'];
              $quantities[] = $row['total_quantity'];
          }
      }

      // Cash Assistance
      $monthlyTotals = [];
      $result = $conn->query("SELECT DATE_FORMAT(date_given, '%Y-%m') AS month, SUM(amount) AS total FROM cash_assistance_inventory GROUP BY month ORDER BY month ASC");
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $monthlyTotals[] = $row;
          }
      }
                
      $total_amount = 0;
      $result = $conn->query("SELECT SUM(amount) AS total FROM cash_assistance_inventory");
      if ($row = $result->fetch_assoc()) {
      $total_amount = $row['total'] ?? 0;
      }

      
      $conn->close();
    ?>

    <!-- SECTION: Medicine Inventory -->
    <section id="medicine-inventory" class="mb-5">
      <h3>💊 Medicine Inventory</h3>
      <table class="table table-bordered mt-3">
        <thead class="table-dark">
          <tr>
            <th>Medicine Name</th>
            <th>Total Quantity</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($medicines as $index => $name): ?>
            <tr>
              <td><?= htmlspecialchars($name) ?></td>
              <td><?= htmlspecialchars($quantities[$index]) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <canvas id="inventoryChart" height="100"></canvas>
    </section>

    <!-- SECTION: Cash Assistance -->
<hr><br>
    <section id="cash-assistance">
      <h3>💰 Cash Assistance Summary</h3>
      <br>
      <div class="row mb-4">
            <br>
                <div class="col-md-6">
                    <div class="card text-white" style="background-color: #010918;">
                        <div class="card-body">
                            <h5 class="card-title">Total Assistance Received</h5>
                            <p class="card-text h4">₱<?php echo number_format($total_amount, 2); ?></p>
                        </div>
                    </div>
                </div>
            </div>
      <br>
      <canvas id="cashChart" height="100" class="mt-4"></canvas>
    </section>

  </div>
</div>

<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.getElementById('mainContent').classList.toggle('collapsed');
  }

  // Medicine Inventory Chart
  const inventoryCtx = document.getElementById('inventoryChart').getContext('2d');
  new Chart(inventoryCtx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($medicines); ?>,
      datasets: [{
        label: 'Total Quantity',
        data: <?= json_encode($quantities); ?>,
        backgroundColor: 'rgba(54, 162, 235, 0.5)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  // Cash Assistance Chart
  const cashCtx = document.getElementById('cashChart').getContext('2d');
  new Chart(cashCtx, {
    type: 'bar',
    data: {
      labels: <?= json_encode(array_column($monthlyTotals, 'month')); ?>,
      datasets: [{
        label: 'Total Assistance (PHP)',
        data: <?= json_encode(array_column($monthlyTotals, 'total')); ?>,
        backgroundColor: 'rgba(75, 192, 192, 0.5)',
        borderColor: 'rgba(75, 192, 192, 1)',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: 'Amount (PHP)'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Month'
          }
        }
      }
    }
  });
</script>

</body>
</html>
