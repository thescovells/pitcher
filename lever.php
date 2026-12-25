<?php
// lever.php - The "No-Look" voting interface
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

if (!isset($_SESSION['part_pitch_id'])) {
    header("Location: join_pitch.php");
    exit;
}

// Status check 
$stmt = $pdo->prepare("SELECT status FROM pitcher_pitches WHERE id = ?");
$stmt->execute([$_SESSION['part_pitch_id']]);
$pitch = $stmt->fetch();

if (!$pitch || $pitch['status'] !== 'active') {
    if ($pitch && $pitch['status'] === 'ended') {
        header("Location: rate.php");
    } else {
        header("Location: waiting.php");
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- Keep the screen on if supported -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Patchwork - Voting</title>
    <style>
        /* CSS reset & base styles */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body, html {
            height: 100%;
            width: 100%;
            overflow: hidden;
            /* Critical for "no-look" UI - prevents pull-to-refresh on mobile */
            overscroll-behavior-y: none;
            touch-action: none;
            /* Base neutral color */
            background-color: hsl(60, 80%, 25%); 
            transition: background-color 0.15s ease-out;
        }

        /* Subtle center line for reference */
        .midline {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            pointer-events: none;
        }

        /* Subtle indicators text */
        .indicator {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, 0.2);
            font-family: system-ui, -apple-system, sans-serif;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            pointer-events: none;
            font-size: 0.8rem;
        }
        
        .indicator-top { top: 2rem; }
        .indicator-bottom { bottom: 2rem; }
        
        /* Interactive thumb indicator (optional, mostly rely on BG color) */
        #thumb-indicator {
            position: absolute;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.4);
            top: 50%;
            pointer-events: none;
            transition: opacity 0.3s;
            opacity: 0; /* hidden until touched */
            box-shadow: 0 0 20px rgba(255,255,255,0.2);
        }

        /* 
         * No other text or UI elements should go here to maintain the 
         * zero-distraction "no-look" requirement.
         */
    </style>
</head>
<body>
    
    <div class="indicator indicator-top">Interested</div>
    <div class="midline"></div>
    <div class="indicator indicator-bottom">Bored</div>
    
    <div id="thumb-indicator"></div>

    <script>
        window.CSRF_TOKEN = <?php echo json_encode(csrf_token()); ?>;
    </script>
    <script src="assets/js/lever.js"></script>
</body>
</html>
