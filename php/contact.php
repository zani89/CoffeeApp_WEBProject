<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method.');
}

// Read and validate input
$name    = clean($_POST['name']    ?? '');
$email   = clean($_POST['email']   ?? '');
$subject = clean($_POST['subject'] ?? '');
$message = clean($_POST['message'] ?? '');

if (!$name)             jsonResponse(false, 'Name is required.');
if (!validEmail($email)) jsonResponse(false, 'Please enter a valid email address.');
if (!$message)          jsonResponse(false, 'Message cannot be empty.');
if (strlen($message) < 10) jsonResponse(false, 'Message must be at least 10 characters.');

$ip = $_SERVER['REMOTE_ADDR'] ?? '';

// Save to database
try {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO contacts (name, email, subject, message, ip_address)
        VALUES (:name, :email, :subject, :message, :ip)
    ");
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':subject' => $subject,
        ':message' => $message,
        ':ip'      => $ip,
    ]);

    // Optional: send notification email to admin
    // Requires PHPMailer or PHP's mail()
    /*
    $to      = ADMIN_EMAIL;
    $headers = "From: noreply@brewnest.pk\r\nReply-To: $email";
    $body    = "New contact from $name ($email)\n\nSubject: $subject\n\n$message";
    mail($to, "New Contact: $subject", $body, $headers);
    */

    jsonResponse(true, 'Message sent! We will reply within 24 hours.');

} catch (PDOException $e) {
    jsonResponse(false, 'Could not save message. Please try again.');
}
?>