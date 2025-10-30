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

  <section id="attendance" class="section-content">

                <?php
                $conn = new mysqli("localhost", "root", "", "accessbridge_system");

                $search = $_GET['search'] ?? '';

                $sql = "SELECT * FROM attendance";
                if (!empty($search)) {
                    $search = $conn->real_escape_string($search);
                    $sql .= " WHERE rfid LIKE '%$search%' OR surname LIKE '%$search%' OR date LIKE '%$search%'";
                }
                $sql .= " ORDER BY timestamp DESC";

                $result = $conn->query($sql);
                $modals = '';
                ?>
                <!DOCTYPE html>
                <html lang="en">
                <head>
                <meta charset="UTF-8">
                <title>Attendance Records</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                </head>
                <body class="bg-light">
                <div class="container py-4">
                <h2 class="mb-4">🗂 Attendance Records</h2>

                <form class="d-flex mb-3" method="GET">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search RFID, Surname, or Date" value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-primary">Search</button>
                </form>

                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-success" style="background-color: #003366; color: white; border-color: #003366;" data-bs-toggle="modal"  data-bs-target="#addAttendanceModal">➕ Add Attendance</button>
                </div>

                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>RFID</th>
                        <th>Surname</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['rfid']) ?></td>
                        <td><?= htmlspecialchars($row['surname']) ?></td>
                        <td><?= $row['date'] ?></td>
                        <td><?= $row['time'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td>
                        <a href="delete_attendance.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" style="background-color: #003366; color: white; border-color: #003366;" onclick="return confirm('Delete this record?')">Delete</a>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAttendanceModal<?= $row['id'] ?>">Edit</button>
                        </td>
                    </tr>
                    <?php
                    $modals .= '
                    <div class="modal fade" id="editAttendanceModal' . $row['id'] . '" tabindex="-1">
                        <div class="modal-dialog">
                        <form action="update_attendance.php" method="POST" class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Edit Attendance</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                            <input type="hidden" name="attendance_id" value="' . $row['id'] . '">
                            <div class="mb-3">
                                <label>RFID</label>
                                <input type="text" name="rfid" class="form-control" value="' . htmlspecialchars($row['rfid']) . '" required>
                            </div>
                            <div class="mb-3">
                                <label>Surname</label>
                                <input type="text" name="surname" class="form-control" value="' . htmlspecialchars($row['surname']) . '" required>
                            </div>
                            <div class="mb-3">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control" value="' . $row['date'] . '" required>
                            </div>
                            <div class="mb-3">
                                <label>Time</label>
                                <input type="time" name="time" class="form-control" value="' . $row['time'] . '" required>
                            </div>
                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select" required>
                                <option' . ($row['status'] == 'Present' ? ' selected' : '') . '>Present</option>
                                <option' . ($row['status'] == 'Late' ? ' selected' : '') . '>Late</option>
                                <option' . ($row['status'] == 'Absent' ? ' selected' : '') . '>Absent</option>
                                </select>
                            </div>
                            </div>
                            <div class="modal-footer">
                            <button class="btn btn-primary">Save</button>
                            </div>
                        </form>
                        </div>
                    </div>';
                    endwhile;
                    ?>
                    </tbody>
                </table>

                <!-- Render Modals AFTER the table -->
                <?= $modals ?>
                </div>

                <!-- Add Modal -->
                <div class="modal fade" id="addAttendanceModal" tabindex="-1">
                <div class="modal-dialog">
                    <form action="update_attendance.php" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Attendance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                        <label>RFID</label>
                        <input type="text" name="rfid" class="form-control" required>
                        </div>
                        <div class="mb-3">
                        <label>Surname</label>
                        <input type="text" name="surname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                        <label>Time</label>
                        <input type="time" name="time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option>Present</option>
                            <option>Late</option>
                            <option>Absent</option>
                        </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success">Add</button>
                    </div>
                    </form>
                </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                </body>
                </html>
                    

        </section>
        



        <section id="time_configuration" class="section-content">
            <h2>Time Configuration</h2>
            <p>
            </p>
            <?php
            // Fetch current attendance config (assuming there's only one row)
            $config = $conn->query("SELECT * FROM attendance_config LIMIT 1")->fetch_assoc();
            ?>

            <div class="card shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">⚙️ Attendance Configuration</div>
            <div class="card-body">
                <form action="update_config.php" method="POST">
                <input type="hidden" name="id" value="<?= $config['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Present Start Time</label>
                    <input type="time" name="present_start" class="form-control" value="<?= $config['present_start'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Late Start Time</label>
                    <input type="time" name="late_start" class="form-control" value="<?= $config['late_start'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Absent Start Time</label>
                    <input type="time" name="absent_start" class="form-control" value="<?= $config['absent_start'] ?>" required>
                </div>

                <button type="submit" class="btn btn-primary" style="background-color: #003366; color: white; border-color: #003366;">💾 Save Configuration</button>
                </form>
            </div>
            </div>

        </section>

    
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>
