<?php
session_start();
$conn = new mysqli("localhost", "root", "", "accessbridge_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: webpage.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get senior_id from user_id
$sql_senior = "SELECT id FROM senior_data WHERE user_id = ?";
$stmt = $conn->prepare($sql_senior);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Senior ID not found for this user.");
}

$row = $result->fetch_assoc();
$senior_id = $row['id'];

// Handle adding medicine (optional)
if (isset($_POST['add_medicine'])) {
    $medicine_name = $_POST['medicine_name'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 0);
    $date_received = $_POST['date_received'] ?? '';
    $notes = $_POST['notes'] ?? '';

    // Basic validation (add more if needed)
    if ($medicine_name && $quantity > 0 && $date_received) {
        $stmt_add = $conn->prepare("INSERT INTO medicine_inventory (senior_id, medicine_name, quantity, date_received, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt_add->bind_param("isiss", $senior_id, $medicine_name, $quantity, $date_received, $notes);
        $stmt_add->execute();

        $_SESSION['message'] = "Medicine added successfully.";
        header("Location: user_medicine.php");
        exit;
    } else {
        $error = "Please fill in all required fields with valid data.";
    }
}

// Get all medicines for this senior
$sql_medicines = "SELECT * FROM medicine_inventory WHERE senior_id = ? ORDER BY date_received DESC";
$stmt = $conn->prepare($sql_medicines);
$stmt->bind_param("i", $senior_id);
$stmt->execute();
$result_medicines = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Message</title>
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
<a href="user_change_pass.php"><span class="nav-icon"><i class="bi bi-gear-fill"></i></span><span class="nav-text">Settings</span></a>
<a href="logout.php"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span class="nav-text">Log Out</span></a>
  
  </div>

  <div class="main-content" id="mainContent">

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Medicine Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body>
  <div class="container mt-4">
    <h1>Medicine Inventory</h1><hr><br>

    <?php if (!empty($_SESSION['message'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_SESSION['message']); ?></div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="mb-4">
      <h5>Add New Medicine</h5><br>
      <div class="mb-3">
        <label for="medicine_name" class="form-label">Medicine Name *</label>
        <input type="text" class="form-control" id="medicine_name" name="medicine_name" required />
      </div>
      <div class="mb-3">
        <label for="quantity" class="form-label">Quantity *</label>
        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required />
      </div>
      <div class="mb-3">
        <label for="date_received" class="form-label">Date Received *</label>
        <input type="date" class="form-control" id="date_received" name="date_received" required />
      </div>
      <div class="mb-3">
        <label for="notes" class="form-label">Notes</label>
        <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
      </div>
      <button type="submit" name="add_medicine" class="btn btn-primary" style="background-color: #010918; border-color: white;">Add Medicine</button>
    </form>

    <hr />

    <h3>Existing Medicines</h3>
    <?php if ($result_medicines->num_rows === 0): ?>
      <p>No medicines found.</p>
    <?php else: ?>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Medicine Name</th>
            <th>Quantity</th>
            <th>Date Received</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($med = $result_medicines->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($med['medicine_name']) ?></td>
              <td><?= htmlspecialchars($med['quantity']) ?></td>
              <td><?= htmlspecialchars($med['date_received']) ?></td>
              <td><?= htmlspecialchars($med['notes']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <a href="user_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
  </div>
  </body>
  </html>


  <script>
    document.getElementById('messagesModal').addEventListener('shown.bs.modal', () => {
      fetch('mark_as_read.php');
    });
  </script>

  <script>
    function toggleSidebar() { 
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>