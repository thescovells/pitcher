<?php
// api/pitch_status.php
header('Content-Type: application/json');
require_once '../includes/db_connect.php';

$pitch_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$pitch_id) {
    echo json_encode(['error' => 'Missing ID', 'status' => 'unknown']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT status FROM pitcher_pitches WHERE id = ?");
    $stmt->execute([$pitch_id]);
    $res = $stmt->fetch();
    
    if ($res) {
        echo json_encode(['status' => $res['status']]);
    } else {
        echo json_encode(['status' => 'unknown']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB Error']);
}
?>
