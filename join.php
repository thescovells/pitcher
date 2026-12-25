<?php
// join.php - Process joining
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: join_pitch.php");
    exit;
}

if (!verify_csrf_token()) {
    $_SESSION['part_error'] = "Invalid or expired form session. Please try again.";
    header("Location: join_pitch.php");
    exit;
}

$code = trim(filter_input(INPUT_POST, 'code', FILTER_SANITIZE_STRING));
$name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING));

$_SESSION['part_last_code'] = $code; // Remember for UX

if (empty($code) || empty($name)) {
    $_SESSION['part_error'] = "Both fields are required.";
    header("Location: join_pitch.php");
    exit;
}

try {
    // Find the pitch
    $stmt = $pdo->prepare("SELECT id, status FROM pitcher_pitches WHERE access_code = ?");
    $stmt->execute([$code]);
    $pitch = $stmt->fetch();

    if ($pitch) {
        
        // Setup participant session
        $_SESSION['part_pitch_id'] = $pitch['id'];
        $_SESSION['part_name'] = $name;

        // Redirect based on pitch state
        if ($pitch['status'] === 'waiting') {
            header("Location: waiting.php");
        } elseif ($pitch['status'] === 'active') {
            header("Location: lever.php");
        } else {
            // Already ended
            header("Location: rate.php");
        }
        exit;

    } else {
        $_SESSION['part_error'] = "Pitch not found. Please check your Access Code.";
        header("Location: join_pitch.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['part_error'] = "A server error occurred.";
    header("Location: join_pitch.php");
    exit;
}
?>
