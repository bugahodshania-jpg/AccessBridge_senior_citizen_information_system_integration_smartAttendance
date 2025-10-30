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
      <div class="name">ADMIN</div>
    </div>


    <a href="#"><span class="nav-icon"><i class="bi bi-speedometer2"></i></span><span class="nav-text">Dashboard</span></a>
    <a href="user_management_section.php"><span class="nav-icon"><i class="bi bi-people-fill"></i></span><span class="nav-text">Users</span></a>
    <a href="reports_section.php"><span class="nav-icon"><i class="bi bi-bar-chart-line-fill"></i></span><span class="nav-text">Reports</span></a>
    <a href="attendance_section.php"><span class="nav-icon"><i class="bi bi-person-check-fill"></i></span><span class="nav-text">Attendance</span></a>
    <a href="medicine_inventory.php"><span class="nav-icon"><i class="bi bi-capsule"></i></span><span class="nav-text">Medicine Inventory</span></a>
    <a href="cash_assistance_inventory.php"><span class="nav-icon"><i class="bi bi-wallet2"></i></span><span class="nav-text">Cash Assistance Inventory</span></a>
    <a href="message_section.php"><span class="nav-icon"><i class="bi bi-envelope-fill"></i></span><span class="nav-text">Message</span></a>
    <a href="logout.php"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span class="nav-text">Log Out</span></a>
  
  </div>

  <div class="main-content" id="mainContent">
  <?php
    // Include database connection
    include('db_connection.php');

    // Handle the addition of a new medication record
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_medication'])) {
        $osca_id_number = $_POST['osca_id_number'];
        $medication_name = $_POST['medication_name'];
        $dosage = $_POST['dosage'];
        $frequency = $_POST['frequency'];
        $prescribing_doctor = $_POST['prescribing_doctor'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $notes = $_POST['notes'];

        // Query to get senior_id based on osca_id_number
        $sql = "SELECT id FROM senior_data WHERE osca_id_number = '$osca_id_number'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $senior = $result->fetch_assoc();
            $senior_id = $senior['id'];

            // SQL query to insert the medication record
            $sql = "INSERT INTO senior_medications (senior_id, medication_name, dosage, frequency, prescribing_doctor, start_date, end_date, notes)
                    VALUES ('$senior_id', '$medication_name', '$dosage', '$frequency', '$prescribing_doctor', '$start_date', '$end_date', '$notes')";

            if ($conn->query($sql) === TRUE) {
                echo "New medication added successfully!";
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "Error: OSCA ID not found!";
        }
    }

    // Handle deleting a medication record
    if (isset($_GET['delete'])) {
        $medication_id = $_GET['delete'];
        $sql = "DELETE FROM senior_medications WHERE id = $medication_id";
        
        if ($conn->query($sql) === TRUE) {
            echo "Medication deleted successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }

    // SQL query to fetch all medication records
    $sql = "SELECT * FROM senior_medications";
    $result = $conn->query($sql);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Senior Medications</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-4">

        <div style="display: flex; justify-content: right;">
        <a href="users_E_account.php" class="btn btn-primary mb-4"><-Go Back</a>&nbsp;&nbsp;
        <a href="dashboard_admin.php" class="btn btn-primary mb-4">Dashboard</a>
        </div>

            <h2 class="mb-4">Manage Senior Medications</h2>

            <!-- Form to Add Medication -->
            <form method="POST" class="mb-4">
                <h4>Add New Medication</h4>
                <div class="mb-3">
                    <label for="osca_id_number" class="form-label">OSCA ID Number</label>
                    <input type="text" name="osca_id_number" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="medication_name" class="form-label">Medication Name</label>
                    <input type="text" name="medication_name" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="dosage" class="form-label">Dosage</label>
                    <input type="text" name="dosage" class="form-control" >
                </div>
                <div class="mb-3">
                    <label for="frequency" class="form-label">Frequency</label>
                    <input type="text" name="frequency" class="form-control" >
                </div>
                <div class="mb-3">
                    <label for="prescribing_doctor" class="form-label">Prescribing Doctor</label>
                    <input type="text" name="prescribing_doctor" class="form-control" >
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" >
                </div>
                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" class="form-control"></textarea>
                </div>
                <button type="submit" name="add_medication" class="btn btn-primary">Add Medication</button>
            </form>

            <!-- Medication Table -->
            <h4>Current Medications</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Senior ID</th>
                        <th>Medication Name</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Prescribing Doctor</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['senior_id'] . "</td>";
                            echo "<td>" . $row['medication_name'] . "</td>";
                            echo "<td>" . $row['dosage'] . "</td>";
                            echo "<td>" . $row['frequency'] . "</td>";
                            echo "<td>" . $row['prescribing_doctor'] . "</td>";
                            echo "<td>" . $row['start_date'] . "</td>";
                            echo "<td>" . $row['end_date'] . "</td>";
                            echo "<td>" . $row['notes'] . "</td>";
                            echo "<td>
                                    <a href='?delete=" . $row['id'] . "' class='btn btn-danger'>Delete</a>
                                    <a href='update_medication.php?id=" . $row['id'] . "' class='btn btn-warning'>Edit</a>
                                </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='10' class='text-center'>No medications found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </body>
    </html>

    <?php
    // Close the connection
    $conn->close();
    ?>

  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>
