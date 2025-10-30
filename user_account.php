<?php
session_start();
$conn = new mysqli("localhost", "root", "", "accessbridge_system");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = $conn->query("SELECT * FROM senior_data WHERE user_id = $user_id LIMIT 1");
$senior = $query->fetch_assoc();

// Handle Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'last_name' => $_POST['last_name'],
        'name_ext' => $_POST['name_ext'],
        'birth_date' => $_POST['birth_date'],
        'sex' => $_POST['sex'],
        'civil_status' => $_POST['civil_status'],
        'nationality' => $_POST['nationality'],
        'address' => $_POST['address'],
        'phone_number' => $_POST['phone_number'],
        'guardian_contact' => $_POST['guardian_contact'],
        'profile_picture' => '', // Placeholder, you can add image upload here
        'osca_id_number' => $_POST['osca_id_number'],
        'rfid' => $_POST['rfid'],
        'barangay' => $_POST['barangay'],
        'life_status' => $_POST['life_status']
    ];

    $updateQuery = "UPDATE senior_data SET ";
    foreach ($fields as $key => $value) {
        $updateQuery .= "$key='$value', ";
    }
    $updateQuery = rtrim($updateQuery, ", ") . " WHERE user_id=$user_id";

    $conn->query($updateQuery);
    $_SESSION['message'] = 'Your profile has been updated successfully.';
    $_SESSION['message_type'] = 'success'; // Success alert for edit
    header("Location: user_account.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Account</title>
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
<body class="p-4">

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
  <div class="container">
    <h2 class="mb-4">Welcome, <?= htmlspecialchars($senior['first_name']) ?>!</h2>

    <!-- Display Success/Alert Message -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <!-- Profile Card -->
    <div class="card shadow-lg">
        <div class="card-body row">
            <div class="col-md-4 text-center">
                <?php if (!empty($senior['profile_picture'])): ?>
                    <img src="<?= $senior['profile_picture'] ?>" class="img-thumbnail" width="200">
                <?php else: ?>
                    <img src="default-avatar.png" class="img-thumbnail" width="200">
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th>Full Name</th><td><?= $senior['first_name'] . ' ' . $senior['middle_name'] . ' ' . $senior['last_name'] . ' ' . $senior['name_ext'] ?></td></tr>
                    <tr><th>OSCA ID Number</th><td><?= $senior['osca_id_number'] ?></td></tr>
                    <tr><th>RFID</th><td><?= $senior['rfid'] ?></td></tr>
                    <tr><th>Birth Date</th><td><?= $senior['birth_date'] ?></td></tr>
                    <tr><th>Sex</th><td><?= $senior['sex'] ?></td></tr>
                    <tr><th>Civil Status</th><td><?= $senior['civil_status'] ?></td></tr>
                    <tr><th>Nationality</th><td><?= $senior['nationality'] ?></td></tr>
                    <tr><th>Address</th><td><?= $senior['address'] ?></td></tr>
                    <tr><th>Phone Number</th><td><?= $senior['phone_number'] ?></td></tr>
                    <tr><th>Guardian Contact</th><td><?= $senior['guardian_contact'] ?></td></tr>
                    <tr><th>Barangay</th><td><?= $senior['barangay'] ?></td></tr>
                    <tr><th>Life Status</th><td><?= $senior['life_status'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Action -->
    <div class="mt-3">
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal" style="background-color: #010918; border-color: white; color: white;">Edit Profile</button>

    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php
                $fields = [
                    'first_name', 'middle_name', 'last_name', 'name_ext', 'birth_date', 'sex', 'civil_status', 
                    'nationality', 'address', 'phone_number', 'guardian_contact', 'osca_id_number', 'rfid', 
                    'barangay', 'life_status'
                ];

                foreach ($fields as $field):
                ?>
                    <div class="mb-3">
                        <label class="form-label"><?= ucwords(str_replace("_", " ", $field)) ?></label>
                        <input type="text" name="<?= $field ?>" class="form-control" value="<?= $senior[$field] ?>" required>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Changes</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>
<br><hr><br>
  
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function toggleSidebar() { 
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>
