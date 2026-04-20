<?php
/**
 * POST /api/contact.php
 * Validates and stores a contact form submission.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle CORS pre-flight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

// ── Read & decode JSON body ──────────────────────────────────────
$rawBody = file_get_contents('php://input');
$body    = json_decode($rawBody, true);

// Fallback to $_POST if JSON not sent
if (json_last_error() !== JSON_ERROR_NONE) {
    $body = $_POST;
}

// ── Sanitize inputs ──────────────────────────────────────────────
$name    = trim(strip_tags($body['name']    ?? ''));
$email   = trim(strip_tags($body['email']   ?? ''));
$subject = trim(strip_tags($body['subject'] ?? ''));
$message = trim(strip_tags($body['message'] ?? ''));

// ── Validate ─────────────────────────────────────────────────────
$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $errors['name'] = 'Name must be between 2 and 120 characters.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 180) {
    $errors['email'] = 'Please provide a valid email address.';
}

if (mb_strlen($subject) < 3 || mb_strlen($subject) > 220) {
    $errors['subject'] = 'Subject must be between 3 and 220 characters.';
}

if (mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
    $errors['message'] = 'Message must be between 10 and 5000 characters.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// ── Insert into DB ────────────────────────────────────────────────
try {
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO contacts (name, email, subject, message)
         VALUES (:name, :email, :subject, :message)'
    );
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Thanks for reaching out! I\'ll get back to you within 24 hours.',
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Could not save your message. Please try again.']);
}
