<?php
include 'db_connection.php';

// Default sort column and direction
$sort_column = 'id';  // Default to sorting by ID
$sort_direction = 'DESC';  // Default to descending order

// If sorting parameters are provided via GET, set the sort column and direction
if (isset($_GET['sort_column']) && in_array($_GET['sort_column'], ['id', 'first_name', 'last_name', 'rfid'])) {
    $sort_column = $_GET['sort_column'];
}

if (isset($_GET['sort_direction']) && in_array($_GET['sort_direction'], ['ASC', 'DESC'])) {
    $sort_direction = $_GET['sort_direction'];
}

// Default query (select all seniors with sorting)
$sql = "SELECT * FROM senior_data ORDER BY $sort_column $sort_direction";

// If a search keyword is provided, modify the query
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM senior_data WHERE 
            first_name LIKE '%$search%' OR 
            last_name LIKE '%$search%' OR 
            rfid LIKE '%$search%' 
            ORDER BY $sort_column $sort_direction";
}

$seniors = $conn->query($sql);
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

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
  <div class="container py-4">

<?php if (isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_GET['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Back to Dashboard Button -->

<h2 class="mb-4">Registered Senior Citizens</h2>

<!-- Search Form -->
<form action="user_management_section.php" method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by name, RFID..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit" style="background-color: #003366; color: white; border-color: #003366;" class="btn btn-primary" >Search</button>
    </div>
</form>
<hr>

<button class="btn btn-danger mb-4" onclick="downloadPDF()">Download as PDF</button>


<table class="table table-bordered table-striped">
<div style="display: flex; justify-content: right;">
  <a href="users_E_account.php" class="btn btn-primary mb-4">Users Accounts</a>&nbsp;&nbsp;
  <a href="users_medication.php" class="btn btn-primary mb-4">Users Medication Information</a>

</div>


    <thead class="table-dark">
    <tr>
        <th>
            <a href="?sort_column=id&sort_direction=<?= $sort_direction === 'ASC' ? 'DESC' : 'ASC' ?>">ID</a>
        </th>
        <th>
            <a href="?sort_column=first_name&sort_direction=<?= $sort_direction === 'ASC' ? 'DESC' : 'ASC' ?>">Name</a>
        </th>
        <th>Sex</th>
        <th>Civil Status</th>
        <th>Nationality</th>
        <th>OSCA ID.</th>
        <th>Birth Date</th>
        <th>Phone Number</th>
        <th>Address</th>
        <th>
            <a href="?sort_column=rfid&sort_direction=<?= $sort_direction === 'ASC' ? 'DESC' : 'ASC' ?>">RFID</a>
        </th>
        <th>
            <a href="?sort_column=life_status&sort_direction=<?= $sort_direction === 'ASC' ? 'DESC' : 'ASC' ?>">Life Status</a>
        </th>
        
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $modals = '';
    while ($row = $seniors->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['last_name'] ?>, <?= $row['first_name'] ?> <?= $row['middle_name'] ?> <?= $row['name_ext'] ?></td>
        <td><?= $row['sex'] ?></td>
        <td><?= $row['civil_status'] ?></td>
        <td><?= $row['nationality'] ?></td>
        <td><?= $row['osca_id_number'] ?></td>
        <td><?= $row['birth_date'] ?></td>
        <td><?= $row['phone_number'] ?></td>
        <td><?= $row['address'] ?></td>
        <td><?= $row['rfid'] ?></td>
        <td><?= $row['life_status'] ?></td>
        <td>
            <a href="delete_senior.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" style="background-color: #003366; color: white; border-color: white;" onclick="return confirm('Delete this record?')">Delete</a>
            <button class="btn btn-sm btn-warning" style="background-color: #003366; color: white; border-color: white;" data-bs-toggle="modal" data-bs-target="#editSenior<?= $row['id'] ?>">Edit</button>
        </td>
    </tr>
    <?php
        $modals .= '
        <div class="modal fade" id="editSenior' . $row['id'] . '" tabindex="-1">
            <div class="modal-dialog">
            <form action="update_senior.php" method="POST" class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Edit Senior</h5></div>
                <div class="modal-body">
                <input type="hidden" name="id" value="' . $row['id'] . '">
                <div class="row g-2">
                <div class="col-md-6">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" value="' . $row['first_name'] . '" required>
                </div>
                <div class="col-md-6">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" class="form-control" value="' . $row['middle_name'] . '">
                    </div>
                </div>
                <label>Surname</label>
                <input type="text" name="last_name" class="form-control" value="' . $row['last_name'] . '" required>
                <label>Name Ext.</label>
                <input type="text" name="name_ext" class="form-control" value="' . $row['name_ext'] . '">
                <label>Sex</label>
                <select name="sex" class="form-select" required>
                    <option ' . ($row['sex'] == 'Male' ? 'selected' : '') . '>Male</option>
                    <option ' . ($row['sex'] == 'Female' ? 'selected' : '') . '>Female</option>
                </select>
                <label>Civil Status</label>
                <input type="text" name="civil_status" class="form-control" value="' . $row['civil_status'] . '" required>
                <label>Nationality</label>
                <input type="text" name="nationality" class="form-control" value="' . $row['nationality'] . '" required>
                <label>Osca ID</label>
                <input type="text" name="osca_id_number" class="form-control" value="' . $row['osca_id_number'] . '" required>
                <label>Birth Date</label>
                <input type="date" name="birth_date" class="form-control" value="' . $row['birth_date'] . '">
                <label>Phone Number</label>
                <input type="text" name="phone_number" class="form-control" value="' . $row['phone_number'] . '">
                <label>Address</label>
                <input type="text" name="address" class="form-control" value="' . $row['address'] . '">
                <label>RFID</label>
                <input type="text" name="rfid" class="form-control" value="' . $row['rfid'] . '" required>
                </div>
                <select name="life_status" class="form-select" required>
                    <option ' . ($row['life_status'] == 'Alive' ? 'selected' : '') . '>Alive</option>
                    <option ' . ($row['life_status'] == 'Decease' ? 'selected' : '') . '>Decease</option>
                </select>

                <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Changes</button>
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

<a href="dashboard_admin.php" class="btn btn-primary mb-4">Back to Dashboard</a>


</div>

</div>

<script>
function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const element = document.querySelector('.table');

    html2canvas(element).then((canvas) => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF({
            orientation: 'landscape',
            unit: 'pt',
            format: 'a4'
        });

        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 10, 10, pdfWidth - 20, pdfHeight);
        pdf.save('senior_data.pdf');
    });
}
</script>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) {
        alert.classList.remove('show');
        alert.classList.add('fade');
    }
}, 7000);
</script>


    
  

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>