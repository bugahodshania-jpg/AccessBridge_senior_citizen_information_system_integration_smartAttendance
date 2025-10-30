<?php
// Include PHPMailer
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// DB config
$host = 'localhost';
$dbname = 'accessbridge_system';
$username = 'root';
$password = '';

// Connect to database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    showModal("Database Error", "❌ Could not connect: " . $e->getMessage());
    exit;
}

// Check form submission
if (isset($_POST['submit_queries'])) {
    // Sanitize input
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $contact_number = htmlspecialchars($_POST['contact_number']);
    $subject = htmlspecialchars($_POST['subject']);
    $reason_contact = htmlspecialchars($_POST['reason_contact']);
    $area_interest = htmlspecialchars($_POST['area_interest']);
    $urgency_request = htmlspecialchars($_POST['urgency_request']);
    $message = htmlspecialchars($_POST['message']);

    // Insert query
    $sql = "INSERT INTO contact_queries (name, email, contact_number, subject, reason_contact, area_interest, urgency_request, message)
            VALUES (:name, :email, :contact_number, :subject, :reason_contact, :area_interest, :urgency_request, :message)";
    $stmt = $pdo->prepare($sql);

    // Bind
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':contact_number', $contact_number);
    $stmt->bindParam(':subject', $subject);
    $stmt->bindParam(':reason_contact', $reason_contact);
    $stmt->bindParam(':area_interest', $area_interest);
    $stmt->bindParam(':urgency_request', $urgency_request);
    $stmt->bindParam(':message', $message);

    // Execute and respond
    if ($stmt->execute()) {
        showModal("Submission Successful", "Your query has been submitted successfully!");
        sendThankYouEmail($name, $email);
    } else {
        showModal("Submission Failed", "There was an error submitting your query. Please try again later.");
    }
}

// -------- Modal Function --------
function showModal($title, $message) {
    echo <<<HTML
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
      .modal-content {
        background-color: #030811 !important;
        color: white;
      }
      .modal-header {
        border-bottom: 1px solid #1a1a1a;
      }
      .modal-footer {
        border-top: 1px solid #1a1a1a;
      }
      .btn-primary {
        background-color: #f5f6f8;
        border-color: #f5f6f8;
        color: black;
        
      }
      .btn-close {
        filter: brightness(0) invert(1); /* white close button */
      }
    </style>

    <div class="modal fade" id="customAlert" tabindex="-1" aria-labelledby="alertTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow">
          <div class="modal-header">
            <h5 class="modal-title" id="alertTitle">$title</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" id="alertBody">$message</div>
          <div class="modal-footer">
            <a href="webpage.php" class="btn btn-primary">OK</a>
          </div>
        </div>
      </div>
    </div>

    <script>
      const modal = new bootstrap.Modal(document.getElementById('customAlert'));
      modal.show();
    </script>
HTML;
}


// -------- Email + Toast Function --------
function sendThankYouEmail($clientName, $clientEmail) {
    $mail = new PHPMailer(true);
    try {
        // SMTP config
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'bugahodshania@gmail.com';
        $mail->Password   = 'ihawrcvylvqcjdeb'; // App password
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
        //showToast("Success", "Email successfully sent to $clientName ($clientEmail)");

    } catch (Exception $e) {
        //showToast("Error", "Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
}

// -------- Toast Function --------
function showToast($title, $message) {
    echo <<<EOT
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      .toast-container {
        position: fixed;
        top: 10%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1080;
      }
      .toast {
        width: 400px;
        background-color: #070E19 !important;
        color: white !important;
      }
      .toast-header {
        background-color: #2c2f3b !important;
        color: white !important;
      }
      .btn-close {
        filter: brightness(0) invert(1);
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
