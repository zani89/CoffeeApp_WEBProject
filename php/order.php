<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method.');
}

$itemsRaw     = $_POST['items']          ?? '';
$total        = (float)($_POST['total']  ?? 0);
$custName     = clean($_POST['customer_name']  ?? '');
$custEmail    = clean($_POST['customer_email'] ?? '');
$notes        = clean($_POST['notes']          ?? '');

// Validate
if (!$itemsRaw)   jsonResponse(false, 'Cart is empty.');
if ($total <= 0)  jsonResponse(false, 'Invalid order total.');

// Decode and re-encode to ensure valid JSON
$items = json_decode($itemsRaw, true);
if (!$items || !is_array($items)) jsonResponse(false, 'Invalid cart data.');

// Sanitize each cart item
$safeItems = array_map(function($item) {
    return [
        'name'   => clean($item['name']   ?? 'Unknown'),
        'price'  => round((float)($item['price'] ?? 0), 2),
        'detail' => clean($item['detail'] ?? ''),
    ];
}, $items);

// Generate unique order reference: BRW-YYYYMMDD-XXXXX
$orderRef = 'BRW-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

try {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO orders (order_ref, customer_name, customer_email, items, total, notes)
        VALUES (:ref, :cname, :cemail, :items, :total, :notes)
    ");
    $stmt->execute([
        ':ref'    => $orderRef,
        ':cname'  => $custName,
        ':cemail' => $custEmail,
        ':items'  => json_encode($safeItems, JSON_UNESCAPED_UNICODE),
        ':total'  => $total,
        ':notes'  => $notes,
    ]);

    $orderId = $db->lastInsertId();

    // Optional: email confirmation
    /*
    if ($custEmail && validEmail($custEmail)) {
        $subject = "Order Confirmed — $orderRef";
        $body    = "Hi $custName,\n\nYour order $orderRef has been received!\nTotal: $$total\n\nThank you for choosing Brewnest.";
        $headers = "From: " . CONTACT_EMAIL;
        mail($custEmail, $subject, $body, $headers);
    }
    */

    jsonResponse(true, 'Order placed successfully!', [
        'order_id'  => $orderId,
        'order_ref' => $orderRef,
    ]);

} catch (PDOException $e) {
    jsonResponse(false, 'Could not place order. Please try again.');
}
?>