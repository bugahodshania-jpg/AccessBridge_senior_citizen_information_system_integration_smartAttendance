<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer or manual autoload
require 'vendor/autoload.php'; // or use require 'PHPMailer/src/PHPMailer.php'; if manual

// 1. Connect to MySQL
$conn = new mysqli("localhost", "root", "", "accessbridge_system");

// 2. Get form values
$name = $_POST['name'];
$email = $_POST['email'];
$contact = $_POST['contact_number'];
$subject = $_POST['subject'];
$reason = $_POST['reason_contact'];
$interest = $_POST['area_interest'];
$urgency = $_POST['urgency_request'];
$message = $_POST['message'];

// 3. Save to database
$stmt = $conn->prepare("INSERT INTO contact_queries (name, email, contact_number, subject, reason_contact, area_interest, urgency_request, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $name, $email, $contact, $subject, $reason, $interest, $urgency, $message);
$stmt->execute();

// 4. Send Email using PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'francinekayebayang39@gmail.com';          // 🔒 Your Gmail
    $mail->Password = 'odfo bzgi ydzx acgr';            // 🔒 App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('yourgmail@gmail.com', 'Support Bot');
    $mail->addAddress($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "We've received your request: $subject";
    $mail->Body    = "
        <p>Hi <strong>$name</strong>,</p>
        <p>Thanks for contacting us! We received your message:</p>
        <blockquote>$message</blockquote>
        <p><strong>Urgency:</strong> $urgency</p>
        <p>Our team will reach out shortly.</p>
        <br><p>– Your Support Bot</p>
    ";

    $mail->AltBody = "Hi $name,\nThanks for contacting us. Message: $message\nUrgency: $urgency\n– Your Support Bot";

    $mail->send();
    echo "Contact submitted and email sent.";
} catch (Exception $e) {
    echo "Email failed: {$mail->ErrorInfo}";
}
?>
