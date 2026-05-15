<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method.');
}

$email = clean($_POST['email'] ?? '');

if (!$email)             jsonResponse(false, 'Email is required.');
if (!validEmail($email)) jsonResponse(false, 'Please enter a valid email address.');

try {
    $db = getDB();

    // Check if already subscribed
    $check = $db->prepare("SELECT id, active FROM newsletter WHERE email = :email");
    $check->execute([':email' => $email]);
    $existing = $check->fetch();

    if ($existing) {
        if ($existing['active']) {
            jsonResponse(false, 'This email is already subscribed!');
        } else {
            // Re-activate unsubscribed email
            $db->prepare("UPDATE newsletter SET active = 1 WHERE email = :email")
               ->execute([':email' => $email]);
            jsonResponse(true, 'Welcome back! You have been re-subscribed.');
        }
    }

    $stmt = $db->prepare("INSERT INTO newsletter (email) VALUES (:email)");
    $stmt->execute([':email' => $email]);

    jsonResponse(true, 'Subscribed! Welcome to Brewnest.');

} catch (PDOException $e) {
    jsonResponse(false, 'Could not subscribe. Please try again.');
}
?>