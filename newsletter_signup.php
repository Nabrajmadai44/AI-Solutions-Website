<?php
/**
 * newsletter_signup.php
 * AI-Solutions — Newsletter Signup AJAX Endpoint
 * Returns JSON. Called via fetch() POST from footer.
 */

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit();
}

require_once __DIR__ . '/config/db.php';

$email = trim($_POST['email'] ?? '');

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Please enter your email address.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit();
}

if (strlen($email) > 150) {
    echo json_encode(['success' => false, 'message' => 'Email address is too long.']);
    exit();
}

try {
    $pdo = getDBConnection();

    // Check if already subscribed
    $stmt = $pdo->prepare("SELECT id, is_active FROM newsletter_subscribers WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $existing = $stmt->fetch();

    if ($existing) {
        if ($existing['is_active']) {
            echo json_encode(['success' => false, 'message' => 'You are already subscribed to our newsletter!']);
        } else {
            // Reactivate
            $pdo->prepare("UPDATE newsletter_subscribers SET is_active = true WHERE id = :id")
                ->execute([':id' => $existing['id']]);
            echo json_encode(['success' => true, 'message' => 'Welcome back! Your subscription has been reactivated.']);
        }
        exit();
    }

    // New subscriber
    $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)")
        ->execute([':email' => $email]);

    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing! You will receive our latest AI insights.']);

} catch (PDOException $e) {
    // error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
}
exit();
