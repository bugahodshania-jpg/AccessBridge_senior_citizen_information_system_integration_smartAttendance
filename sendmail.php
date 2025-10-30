<?php
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. Connect to your MySQL database
$host = "localhost";
$username = "root"; // Change if you use another DB user
$password = "";     // Change if your DB has a password
$database = "accessbridge_system";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    $title = "Error";
    $message = "❌ Connection failed: " . $conn->connect_error;
    showToast($title, $message);
    exit;
}

// 2. Get the most recent contact query
$sql = "SELECT name, email FROM contact_queries ORDER BY submitted_at DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $contact = $result->fetch_assoc();
    $clientName = $contact['name'];
    $clientEmail = $contact['email'];

    // 3. Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'bugahodshania@gmail.com';     // Your Gmail address
        $mail->Password   = 'ihawrcvylvqcjdeb';            // App password from Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('bugahodshania@gmail.com', 'AccessBridge');
        $mail->addAddress($clientEmail, $clientName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Thank you, $clientName, for contacting us!";
        $mail->Body    = "<p>Hello <strong>$clientName</strong>,<br>Thank you for reaching out to us via AccessBridge. We’ll respond shortly!</p>";
        $mail->AltBody = "Hello $clientName, Thank you for contacting AccessBridge.";

        $mail->send();

        $title = "Success";
        $message = "✅ Email successfully sent to $clientName ($clientEmail)";

    } catch (Exception $e) {
        $title = "Error";
        $message = "❌ Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    $title = "Warning";
    $message = "⚠️ No contact queries found in the database.";
}

$conn->close();

showToast($title, $message);


// Function to output Bootstrap Toast JS to show messages
function showToast($title, $message) {
    echo <<<EOT
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      /* Center the toast vertically and horizontally */
      .toast-container {
        position: fixed;
        top: 10%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1080;
      }
      /* Larger toast size */
      .toast {
        width: 400px;
        max-width: 90vw;
        min-height: 150px;
        background-color: #333542 !important;
        color: white !important;
      }
      .toast-header {
        background-color: #2c2f3b !important;
        color: white !important;
      }
      .btn-close {
        filter: brightness(0) invert(1); /* white close icon */
      }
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