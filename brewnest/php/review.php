<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: fetch approved reviews ──────────────────────────────
if ($method === 'GET') {
    try {
        $db   = getDB();
        $stmt = $db->query("
            SELECT name, city, stars, review, created_at
            FROM reviews
            WHERE approved = 1
            ORDER BY created_at DESC
            LIMIT 50
        ");
        $rows = $stmt->fetchAll();
        echo json_encode(['success' => true, 'reviews' => $rows]);
    } catch (PDOException $e) {
        jsonResponse(false, 'Could not load reviews.');
    }
    exit;
}

// ── POST: submit a new review ────────────────────────────────
if ($method === 'POST') {
    $name   = clean($_POST['name']   ?? '');
    $city   = clean($_POST['city']   ?? '');
    $stars  = (int)($_POST['stars']  ?? 0);
    $review = clean($_POST['review'] ?? '');

    if (!$name)                    jsonResponse(false, 'Name is required.');
    if ($stars < 1 || $stars > 5) jsonResponse(false, 'Rating must be between 1 and 5.');
    if (strlen($review) < 10)     jsonResponse(false, 'Review must be at least 10 characters.');

    try {
        $db = getDB();
        $stmt = $db->prepare("
            INSERT INTO reviews (name, city, stars, review, approved)
            VALUES (:name, :city, :stars, :review, 0)
        ");
        // approved = 0 by default; admin approves in DB or admin panel
        $stmt->execute([
            ':name'   => $name,
            ':city'   => $city,
            ':stars'  => $stars,
            ':review' => $review,
        ]);

        jsonResponse(true, 'Review submitted! It will appear after approval. Thank you.');

    } catch (PDOException $e) {
        jsonResponse(false, 'Could not save review. Please try again.');
    }
    exit;
}

jsonResponse(false, 'Invalid request method.');
?>