<?php
// api/chart_data.php - Read-only endpoint for sentiment data
require_once dirname(__DIR__) . '/includes/session.php';
header('Content-Type: application/json');
require_once '../includes/db_connect.php';

// Auth check
if (!isset($_SESSION['host_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$pitch_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$pitch_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing Pitch ID']);
    exit;
}

try {
    // Security: Verify host owns pitch
    $stmt = $pdo->prepare("SELECT id FROM pitcher_pitches WHERE id = ? AND host_id = ?");
    $stmt->execute([$pitch_id, $_SESSION['host_id']]);
    if (!$stmt->fetch()) {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized for this pitch']);
        exit;
    }

    // Average sentiment per second across all users for this pitch
    // We group by the UNIX_TIMESTAMP to get 1 datapoint per second
    $sql = "
        SELECT 
            UNIX_TIMESTAMP(timestamp) * 1000 as time_ms,
            ROUND(AVG(score)) as avg_score
        FROM pitcher_sentiment_stream
        WHERE pitch_id = ?
        GROUP BY UNIX_TIMESTAMP(timestamp)
        ORDER BY time_ms ASC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$pitch_id]);
    $data = $stmt->fetchAll();
    
    // Also fetch final ratings if available (stars)
    $stmt = $pdo->prepare("SELECT AVG(stars) as avg_rating, COUNT(id) as count FROM pitcher_final_ratings WHERE pitch_id = ?");
    $stmt->execute([$pitch_id]);
    $rating = $stmt->fetch();

    echo json_encode([
        'success' => true, 
        'data' => $data,
        'rating' => [
            'average' => $rating['avg_rating'] ? round($rating['avg_rating'], 1) : null,
            'count' => $rating['count']
        ]
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>
