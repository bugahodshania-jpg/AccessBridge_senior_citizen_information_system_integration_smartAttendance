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
  <title>Medicine Inventory</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
  <h1>Medicine Inventory</h1>

  <?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['message']); ?></div>
    <?php unset($_SESSION['message']); ?>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST" class="mb-4">
    <h4>Add New Medicine</h4>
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
    <button type="submit" name="add_medicine" class="btn btn-primary">Add Medicine</button>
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
