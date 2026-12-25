<?php
// verify.php - Verify the magic token
require_once __DIR__ . '/includes/db_connect.php';

$token = trim((string)($_GET['token'] ?? ''));

if (!$token) {
    $_SESSION['error'] = "Invalid or missing token.";
    header("Location: login.php");
    exit;
}

try {
    // Look up the token in the database
    $stmt = $pdo->prepare("SELECT id, token_expires_at FROM pitcher_hosts WHERE magic_token = ?");
    $stmt->execute([$token]);
    $host = $stmt->fetch();

    if ($host) {
        $now = date('Y-m-d H:i:s');
        
        // Check expiration
        if ($now <= $host['token_expires_at']) {
            // Valid token!
            
            // 1. Clear the token so it can't be reused
            $update_stmt = $pdo->prepare("UPDATE pitcher_hosts SET magic_token = NULL, token_expires_at = NULL WHERE id = ?");
            $update_stmt->execute([$host['id']]);

            // 2. Set the session variables
            $_SESSION['host_id'] = $host['id'];
            
            // 3. Redirect to dashboard
            header("Location: dashboard.php");
            exit;

        } else {
            $_SESSION['error'] = "This magic link has expired. Please request a new one.";
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Invalid magic link. Please request a new one.";
        header("Location: login.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['error'] = "A database error occurred while verifying your login.";
    header("Location: login.php");
    exit;
}
?>
