<?php
// auth_request.php - Handle magic link generation
require_once __DIR__ . '/includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

if (!verify_csrf_token()) {
    $_SESSION['error'] = "Invalid or expired form session. Please try again.";
    header("Location: login.php");
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Please enter a valid email address.";
    header("Location: login.php");
    exit;
}

// 1. Check if host exists, if not, create them.
try {
    $stmt = $pdo->prepare("SELECT id FROM pitcher_hosts WHERE email = ?");
    $stmt->execute([$email]);
    $host = $stmt->fetch();

    if (!$host) {
        $stmt = $pdo->prepare("INSERT INTO pitcher_hosts (email) VALUES (?)");
        $stmt->execute([$email]);
        $host_id = $pdo->lastInsertId();
    } else {
        $host_id = $host['id'];
    }

    // 2. Generate a secure random token
    $token = bin2hex(random_bytes(32)); // 64 char string
    
    // 3. Set expiration (e.g., 15 minutes from now)
    $expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    // 4. Update the host record with token
    $stmt = $pdo->prepare("UPDATE pitcher_hosts SET magic_token = ?, token_expires_at = ? WHERE id = ?");
    $stmt->execute([$token, $expires_at, $host_id]);

    // 5. Construct the magic link
    // We assume the site is running on HTTPS based on standard configs
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $domain = $_SERVER['HTTP_HOST'];
    // Construct the base URL dynamically based on where this script is located
    $base_dir = dirname($_SERVER['PHP_SELF']);
    $magic_link = $protocol . "://" . $domain . $base_dir . "/verify.php?token=" . $token;

    // 6. "Send" the email
    // In a real app we'd use a mail service. Here we use basic mail() but also output for dev.
    $subject = "Patchwork - Your Magic Login Link";
    $message = "Hello,\n\nClick the link below to securely log in to Patchwork on scovell.xyz:\n\n$magic_link\n\nThis link will expire in 15 minutes.\n\n- TheScovells / Patchwork";
    $headers = 'From: noreply@scovell.xyz' . "\r\n" .
               'Reply-To: noreply@scovell.xyz' . "\r\n" .
               'X-Mailer: PHP/' . phpversion();

    @mail($email, $subject, $message, $headers);

    $_SESSION['msg'] = "Magic link sent to $email. Please check your inbox (and spam folder).";

    header("Location: login.php");
    exit;

} catch (PDOException $e) {
    // Log real error internally if needed, show friendly error.
    $_SESSION['error'] = "A database error occurred while preparing your login.";
    header("Location: login.php");
    exit;
}
?>
