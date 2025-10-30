<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Add these inside the <head> or before your custom script -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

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
    include('db_connection.php');

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_inventory'])) {
        $osca_id_number = $_POST['osca_id_number'];
        $medicine_name = $_POST['medicine_name'];
        $quantity = $_POST['quantity'];
        $date_received = $_POST['date_received'];
        $notes = $_POST['notes'];

        // Find senior ID from OSCA ID
        $sql = "SELECT id FROM senior_data WHERE osca_id_number = '$osca_id_number'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $senior = $result->fetch_assoc();
            $senior_id = $senior['id'];

            $sql = "INSERT INTO medicine_inventory (senior_id, medicine_name, quantity, date_received, notes)
                    VALUES ('$senior_id', '$medicine_name', '$quantity', '$date_received', '$notes')";
            $conn->query($sql);
        } else {
            echo "Invalid OSCA ID Number.";
        }
    }

    // Fetch inventory
    $inventory = $conn->query("SELECT * FROM medicine_inventory");
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Medicine Inventory</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    </head>
    <body>
    <div class="container mt-4">
        <h2>Medicine Inventory</h2>

        <form method="POST" class="mb-4">
            <div class="mb-3">
                <label>OSCA ID Number</label>
                <input type="text" name="osca_id_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Medicine Name</label>
                <input type="text" name="medicine_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Date Received</label>
                <input type="date" name="date_received" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>
            <button type="submit" name="add_inventory" class="btn btn-success" style="background-color: #003366; color: white; border-color: #003366;">Add Record</button>
        </form>

      <hr>
      <button class="btn btn-primary mb-3" onclick="downloadPDF()">Download PDF</button>
      <div id="inventoryTable">
        <h4>Inventory List</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Senior ID</th>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Date Received</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $inventory->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['senior_id'] ?></td>
                        <td><?= $row['medicine_name'] ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= $row['date_received'] ?></td>
                        <td><?= $row['notes'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    </body>

    <script>
      function downloadPDF() {
        const element = document.querySelector('.table');
        const { jsPDF } = window.jspdf;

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
          pdf.save('medicine_inventory.pdf');
        });
      }
    </script>


    </html>

    <?php $conn->close(); ?>

  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


</body>
</html>
























