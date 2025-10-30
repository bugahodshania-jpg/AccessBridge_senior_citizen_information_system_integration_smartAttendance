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
  <?php
    include('db_connection.php');

    // Handling form submission to add cash assistance
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_cash_assistance'])) {
        $osca_id_number = $_POST['osca_id_number'];
        $amount = $_POST['amount'];
        $assistance_type = $_POST['assistance_type'];
        $date_given = $_POST['date_given'];
        $given_by = $_POST['given_by'];
        $remarks = $_POST['remarks'];

        // Find senior ID from OSCA ID
        $sql = "SELECT id FROM senior_data WHERE osca_id_number = '$osca_id_number'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $senior = $result->fetch_assoc();
            $senior_id = $senior['id'];

            // Insert the cash assistance record
            $sql = "INSERT INTO cash_assistance_inventory (senior_id, amount, assistance_type, date_given, given_by, remarks)
                    VALUES ('$senior_id', '$amount', '$assistance_type', '$date_given', '$given_by', '$remarks')";
            $conn->query($sql);
        } else {
            echo "Invalid OSCA ID Number.";
        }
    }

    // Handling record update
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cash_assistance'])) {
        $id = $_POST['id'];
        $amount = $_POST['amount'];
        $assistance_type = $_POST['assistance_type'];
        $date_given = $_POST['date_given'];
        $given_by = $_POST['given_by'];
        $remarks = $_POST['remarks'];

        // Update the record
        $sql = "UPDATE cash_assistance_inventory SET amount='$amount', assistance_type='$assistance_type', date_given='$date_given', given_by='$given_by', remarks='$remarks' WHERE id='$id'";
        $conn->query($sql);
    }

    // Handling record deletion
    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];
        $sql = "DELETE FROM cash_assistance_inventory WHERE id='$delete_id'";
        $conn->query($sql);
    }

    // Fetch cash assistance records
    $assistance_records = $conn->query("SELECT * FROM cash_assistance_inventory");
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cash Assistance Inventory</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>

        
        <div class="container mt-4">

            <h2>Cash Assistance Inventory</h2>

            <!-- Form to Add Cash Assistance -->
            <form method="POST" class="mb-4">
                <div class="mb-3">
                    <label for="osca_id_number" class="form-label">OSCA ID Number</label>
                    <input type="text" name="osca_id_number" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label for="assistance_type" class="form-label">Assistance Type</label>
                    <input type="text" name="assistance_type" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="date_given" class="form-label">Date Given</label>
                    <input type="date" name="date_given" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="given_by" class="form-label">Given By</label>
                    <input type="text" name="given_by" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control"></textarea>
                </div>
                <button type="submit" name="add_cash_assistance" class="btn btn-success" style="background-color: #003366; color: white; border-color: #003366;">Add Cash Assistance</button>

            </form>
            <br><hr>

            <div class="row mb-4">
            <br>
                <?php
                $total_amount = 0;
                $result = $conn->query("SELECT SUM(amount) AS total FROM cash_assistance_inventory");
                if ($row = $result->fetch_assoc()) {
                    $total_amount = $row['total'] ?? 0;
                }
                ?>
                <div class="col-md-6">
                    <div class="card text-white" style="background-color: #010918;">
                        <div class="card-body">
                            <h5 class="card-title">Total Assistance Received</h5>
                            <p class="card-text h4">₱<?php echo number_format($total_amount, 2); ?></p>
                        </div>
                    </div>
                </div>
            </div><hr>


            <!-- Cash Assistance Records Table -->
            <div>
            <h4>Current Cash Assistance Records</h4>
            <button class="btn btn-danger mb-3" style="margin-left: 1050px;"; onclick="downloadPDF()">Download PDF</button>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Senior ID</th>
                        <th>Amount</th>
                        <th>Assistance Type</th>
                        <th>Date Given</th>
                        <th>Given By</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $assistance_records->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['senior_id'] ?></td>
                            <td><?= $row['amount'] ?></td>
                            <td><?= $row['assistance_type'] ?></td>
                            <td><?= $row['date_given'] ?></td>
                            <td><?= $row['given_by'] ?></td>
                            <td><?= $row['remarks'] ?></td>
                            <td>
                                <!-- Edit Button -->
                                <a href="javascript:void(0)" class="btn btn-warning btn-sm"  data-bs-toggle="modal" data-bs-target="#updateModal" data-id="<?= $row['id'] ?>" data-amount="<?= $row['amount'] ?>" data-assistance_type="<?= $row['assistance_type'] ?>" data-date_given="<?= $row['date_given'] ?>" data-given_by="<?= $row['given_by'] ?>" data-remarks="<?= $row['remarks'] ?>">Edit</a>

                                <!-- Delete Button -->
                                <a href="?delete_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" style="background-color: #003366; color: white; border-color: #003366;">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Modal for Updating Cash Assistance -->
        <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateModalLabel">Update Cash Assistance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST">
                            <input type="hidden" name="id" id="updateId">
                            <div class="mb-3">
                                <label for="updateAmount" class="form-label">Amount</label>
                                <input type="number" name="amount" id="updateAmount" class="form-control" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label for="updateAssistanceType" class="form-label">Assistance Type</label>
                                <input type="text" name="assistance_type" id="updateAssistanceType" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="updateDateGiven" class="form-label">Date Given</label>
                                <input type="date" name="date_given" id="updateDateGiven" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="updateGivenBy" class="form-label">Given By</label>
                                <input type="text" name="given_by" id="updateGivenBy" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="updateRemarks" class="form-label">Remarks</label>
                                <textarea name="remarks" id="updateRemarks" class="form-control"></textarea>
                            </div>
                            <button type="submit" name="update_cash_assistance" class="btn btn-primary">Update Record</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>



        <script>
            // Fill the update modal with the selected record data
            const updateModal = document.getElementById('updateModal');
            updateModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                document.getElementById('updateId').value = button.getAttribute('data-id');
                document.getElementById('updateAmount').value = button.getAttribute('data-amount');
                document.getElementById('updateAssistanceType').value = button.getAttribute('data-assistance_type');
                document.getElementById('updateDateGiven').value = button.getAttribute('data-date_given');
                document.getElementById('updateGivenBy').value = button.getAttribute('data-given_by');
                document.getElementById('updateRemarks').value = button.getAttribute('data-remarks');
            });
        </script>
    </body>
    </html>

        
  </div>


  <script>
    async function downloadPDF() {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF('landscape', 'pt', 'a4'); // Landscape A4

      const tableElement = document.querySelector('.table');

      // Clone the table to prevent UI changes
      const clonedTable = tableElement.cloneNode(true);
      clonedTable.style.width = '100%';

      // Create a container to hold only the table
      const tempDiv = document.createElement('div');
      tempDiv.style.padding = '20px';
      tempDiv.appendChild(clonedTable);
      document.body.appendChild(tempDiv);

      await html2canvas(tempDiv, {
        scale: 2,
        useCORS: true
      }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const imgProps = doc.getImageProperties(imgData);
        const pdfWidth = doc.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
        doc.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        doc.save("cash_assistance_records.pdf");
      });

      document.body.removeChild(tempDiv); // Clean up
    }
  </script>


  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
    }

  </script>
</body>
</html>
