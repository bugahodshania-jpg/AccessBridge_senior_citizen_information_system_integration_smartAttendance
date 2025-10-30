<?php
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mysqli = new mysqli("localhost", "root", "", "accessbridge_system");
if ($mysqli->connect_error) {
    showToast("Error", "❌ Connection failed: " . $mysqli->connect_error);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = $mysqli->query("SELECT * FROM contact_queries WHERE id = $id");
$data = $query->fetch_assoc();

if (!$data) {
    showToast("Warning", "⚠️ Contact message not found.");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply = trim($_POST['reply']);
    $to = $data['email'];
    $subject = "RE: " . $data['subject'];
    $clientName = $data['name'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'bugahodshania@gmail.com';
        $mail->Password   = 'ihawrcvylvqcjdeb'; // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('bugahodshania@gmail.com', 'AccessBridge');
        $mail->addAddress($to, $clientName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<p>Dear <strong>$clientName</strong>,</p><p>$reply</p><p>Regards,<br>AccessBridge Team</p>";
        $mail->AltBody = "Dear $clientName,\n\n$reply\n\nRegards,\nAccessBridge Team";

        $mail->send();

        // ✅ Mark as replied
        $mysqli->query("UPDATE contact_queries SET is_replied = 1 WHERE id = $id");

        header("Location: message_section.php?status=success&name=" . urlencode($clientName));
        exit;

    } catch (Exception $e) {
        showToast("Error", "❌ Mailer Error: " . $mail->ErrorInfo);
    }
}
?>

<!-- Form Section -->
<?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
<!DOCTYPE html>
<html>
<head>
    <title>Send Reply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="mb-4">Reply to Contact Message</h2>
    <div class="card p-4">
        <p><strong>Name:</strong> <?= htmlspecialchars($data['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
        <p><strong>Subject:</strong> <?= htmlspecialchars($data['subject']) ?></p>
        <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($data['message'])) ?></p>

        <form method="post">
            <div class="mb-3">
                <label for="reply" class="form-label">Your Reply</label>
                <textarea name="reply" id="reply" rows="5" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Reply</button>
            <a href="message_section.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
</body>
</html>
<?php endif; ?>

<?php
function showToast($title, $message) {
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
          <strong class="me-auto">$title</strong>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">$message</div>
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
