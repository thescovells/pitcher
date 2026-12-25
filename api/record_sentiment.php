<?php
// api/record_sentiment.php - Fast insert endpoint for participant voting
require_once dirname(__DIR__) . '/includes/session.php';
header('Content-Type: application/json');
require_once '../includes/db_connect.php';

// Auth check (participant must have a session)
if (!isset($_SESSION['part_pitch_id']) || !isset($_SESSION['part_name'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$pitch_id = $_SESSION['part_pitch_id'];
$user_name = $_SESSION['part_name'];

// We first quickly check if the pitch is strictly still 'active' to return status info
// It's more efficient to just read it first to prevent unneeded writes if ended
try {
    $stmt = $pdo->prepare("SELECT status FROM pitcher_pitches WHERE id = ?");
    $stmt->execute([$pitch_id]);
    $pitch = $stmt->fetch();

    if (!$pitch || $pitch['status'] !== 'active') {
        // Pitch ended or doesn't exist
        echo json_encode(['status' => $pitch ? $pitch['status'] : 'ended']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf_token()) {
            http_response_code(403);
            echo json_encode(['error' => 'Invalid CSRF token']);
            exit;
        }
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (isset($data['score']) && is_numeric($data['score'])) {
            $score = max(0, min(100, (int)$data['score'])); // clamp 0-100

            // Insert sentiment
            $stmt = $pdo->prepare("INSERT INTO pitcher_sentiment_stream (pitch_id, user_name, score) VALUES (?, ?, ?)");
            $stmt->execute([$pitch_id, $user_name, $score]);

            // Return success and current status
            echo json_encode(['success' => true, 'status' => 'active']);
            exit;
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid score', 'status' => 'active']);
            exit;
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        exit;
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}
?>
