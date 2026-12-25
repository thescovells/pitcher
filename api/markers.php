<?php
// api/markers.php
require_once dirname(__DIR__) . '/includes/session.php';
require_once '../includes/db_connect.php';

header('Content-Type: application/json');

// Only logged in hosts can manage markers
if (!isset($_SESSION['host_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$host_id = $_SESSION['host_id'];
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET: Fetch markers for a pitch
if ($method === 'GET') {
    $pitch_id = filter_input(INPUT_GET, 'pitch_id', FILTER_VALIDATE_INT);
    if (!$pitch_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid pitch ID']);
        exit;
    }

    // Auth check
    $stmt = $pdo->prepare("SELECT id FROM pitcher_pitches WHERE id = ? AND host_id = ?");
    $stmt->execute([$pitch_id, $host_id]);
    if (!$stmt->fetch()) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM pitcher_run_markers WHERE pitch_id = ? ORDER BY offset_seconds ASC");
    $stmt->execute([$pitch_id]);
    echo json_encode(['markers' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    exit;
}

// Handle POST: Create/Delete a marker
if ($method === 'POST') {
    if (!verify_csrf_token()) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid CSRF token']);
        exit;
    }
    // We expect JSON payload
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    
    if ($action === 'create') {
        $pitch_id = filter_var($input['pitch_id'] ?? 0, FILTER_VALIDATE_INT);
        $label = filter_var($input['label'] ?? '', FILTER_SANITIZE_STRING);
        $offset = filter_var($input['offset_seconds'] ?? 0, FILTER_VALIDATE_INT);

        if (!$pitch_id || empty($label) || $offset === false) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing valid parameters']);
            exit;
        }

        // Auth check
        $stmt = $pdo->prepare("SELECT id FROM pitcher_pitches WHERE id = ? AND host_id = ?");
        $stmt->execute([$pitch_id, $host_id]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO pitcher_run_markers (pitch_id, label, offset_seconds) VALUES (?, ?, ?)");
        if ($stmt->execute([$pitch_id, $label, $offset])) {
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
        exit;
    }

    if ($action === 'delete') {
        $marker_id = filter_var($input['marker_id'] ?? 0, FILTER_VALIDATE_INT);
        if (!$marker_id) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing marker ID']);
            exit;
        }

        // Complex auth check: insure the marker belongs to a pitch owned by the host
        $stmt = $pdo->prepare("
            DELETE m FROM pitcher_run_markers m 
            JOIN pitcher_pitches p ON m.pitch_id = p.id
            WHERE m.id = ? AND p.host_id = ?
        ");
        if ($stmt->execute([$marker_id, $host_id])) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
        exit;
    }

    http_response_code(400);
    echo json_encode(['error' => 'Invalid action']);
}
