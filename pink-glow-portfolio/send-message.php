<?php
session_start();

function redirectWithError(): never {
    header('Location: index.php?error=1#guestbook');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#guestbook');
    exit;
}

// Basic bot trap: real visitors should leave this hidden field empty.
if (!empty($_POST['website'] ?? '')) {
    header('Location: index.php?sent=1#guestbook');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!isset($_SESSION['guestbook_token']) || !hash_equals($_SESSION['guestbook_token'], $token)) {
    redirectWithError();
}

$name = trim($_POST['name'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' ||
    mb_strlen($name) > 60 || mb_strlen($message) > 500) {
    redirectWithError();
}

try {
    require __DIR__ . '/config/database.php';

    $stmt = $pdo->prepare(
        "INSERT INTO messages (name, message, status)
         VALUES (:name, :message, 'approved')"
    );
    $stmt->execute([
        ':name' => $name,
        ':message' => $message,
    ]);

    // Rotate the token after a successful submission.
    $_SESSION['guestbook_token'] = bin2hex(random_bytes(32));
    header('Location: index.php?sent=1#guestbook');
    exit;
} catch (Throwable $e) {
    // Avoid exposing database details to visitors.
    error_log($e->getMessage());
    redirectWithError();
}
