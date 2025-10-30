<?php
$mysqli = new mysqli("localhost", "root", "", "accessbridge_system");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$queries = $mysqli->query("SELECT id, name, email, subject, message, submitted_at, is_replied FROM contact_queries ORDER BY submitted_at DESC");


// Toast on successful reply
if (isset($_GET['status']) && $_GET['status'] == 'success' && isset($_GET['name'])) {
    $client = htmlspecialchars($_GET['name']);
    echo <<<EOT
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      .toast-container { position: fixed; top: 10%; left: 50%; transform: translate(-50%, -50%); z-index: 1080; }
      .toast { width: 400px; background-color: #333542 !important; color: white !important; }
      .toast-header { background-color: #2c2f3b !important; color: white !important; }
      .btn-close { filter: brightness(0) invert(1); }
    </style>
    <div class="toast-container">
      <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
        <div class="toast-header">
          <strong class="me-auto">Success</strong>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">✅ Reply successfully sent to $client</div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      var toastEl = document.getElementById('liveToast');
      var toast = new bootstrap.Toast(toastEl);
      toast.show();
    </script>
    EOT;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Contact Replies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <div class="container">
    <h2 class="mb-4">Contact Queries</h2>
    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Subject</th>
          <th>Message</th>
          <th>Submitted At</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $queries->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['subject']) ?></td>
          <td><?= htmlspecialchars($row['message']) ?></td>
          <td><?= $row['submitted_at'] ?></td>
          <td>
            <?php if ($row['is_replied']): ?>
                <span class="badge bg-success">Replied</span>
            <?php else: ?>
                <span class="badge bg-warning text-dark">Pending</span>
            <?php endif; ?>
            </td>
          <td>
            <a href="send_reply.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Reply</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>