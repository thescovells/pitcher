<?php
// pitch_admin.php - Live control room
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

// Auth check
if (!isset($_SESSION['host_id'])) {
    header("Location: login.php");
    exit;
}

$host_id = $_SESSION['host_id'];
$pitch_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$pitch_id) {
    die("Invalid Pitch ID");
}

// Fetch Pitch Details & Verify ownership
$stmt = $pdo->prepare("SELECT * FROM pitcher_pitches WHERE id = ? AND host_id = ?");
$stmt->execute([$pitch_id, $host_id]);
$pitch = $stmt->fetch();

if (!$pitch) {
    die("Pitch not found or unauthorized.");
}

// Handle State Change (Start/End)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_status'])) {
    if (!verify_csrf_token()) {
        http_response_code(403);
        die("Invalid CSRF token.");
    }
    $new_status = $_POST['new_status'];
    if (in_array($new_status, ['waiting', 'active', 'ended'])) {
        $stmt = $pdo->prepare("UPDATE pitcher_pitches SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $pitch_id]);
        $pitch['status'] = $new_status; // Update local variable
        $_SESSION['msg'] = "Pitch status changed to " . strtoupper($new_status);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patchwork - <?php echo htmlspecialchars($pitch['name']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
    <!-- Hidden input to pass pitch_id and status to JS -->
    <script>
        window.PITCH_ID = <?php echo $pitch_id; ?>;
        window.PITCH_STATUS = '<?php echo $pitch['status']; ?>';
    </script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-slate-800 border-b border-slate-700 px-6 py-4 flex justify-between items-center shrink-0">
        <div class="flex items-center gap-4">
            <a href="dashboard.php" class="text-slate-400 hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold"><?php echo htmlspecialchars($pitch['name']); ?></h1>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-xs text-slate-400 uppercase tracking-widest font-semibold">Code:</span>
                    <span class="bg-indigo-900 text-indigo-200 px-2 py-0.5 rounded text-xs font-mono font-bold tracking-widest">
                        <?php echo htmlspecialchars($pitch['access_code']); ?>
                    </span>
                    
                    <?php 
                        $status_colors = [
                            'waiting' => 'bg-amber-900 text-amber-200',
                            'active' => 'bg-emerald-900 text-emerald-200 animate-pulse',
                            'ended' => 'bg-slate-700 text-slate-300'
                        ];
                        $badge_class = $status_colors[$pitch['status']];
                    ?>
                    <span class="ml-2 px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider <?php echo $badge_class; ?>">
                        <?php echo $pitch['status']; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <form action="pitch_admin.php?id=<?php echo $pitch_id; ?>" method="POST" class="inline-block">
                <?php echo csrf_field(); ?>
                <?php if ($pitch['status'] === 'waiting'): ?>
                    <input type="hidden" name="new_status" value="active">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Start Pitch
                    </button>
                <?php elseif ($pitch['status'] === 'active'): ?>
                    <input type="hidden" name="new_status" value="ended">
                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                        </svg>
                        End Pitch
                    </button>
                <?php else: ?>
                    <input type="hidden" name="new_status" value="waiting">
                    <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                        Re-open (Reset to Waiting)
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow p-6 flex flex-col overflow-hidden">
        
        <!-- Ratings Area (only shows if ended and has ratings) -->
        <div id="ratingsArea" class="hidden mb-6 bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-center gap-4">
            <h3 class="text-slate-400 font-semibold uppercase tracking-wider text-sm">Audience Rating</h3>
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span id="avgRating" class="text-2xl font-bold">--</span>
                <span class="text-slate-500 text-sm">/ 5 (<span id="ratingCount">0</span> votes)</span>
            </div>
        </div>

        <!-- The Chart -->
        <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex-grow relative min-h-[400px]">
            <?php if ($pitch['status'] === 'waiting'): ?>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-500 z-10 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <p class="text-lg">Waiting for pitch to start.</p>
                    <p class="text-sm mt-2 max-w-sm text-center">Have your audience go to <strong><?php echo htmlspecialchars($_SERVER['HTTP_HOST']); ?>/patchwork/</strong> and enter code <strong><?php echo $pitch['access_code']; ?></strong></p>
                </div>
            <?php endif; ?>
            
            <canvas id="wormChart" class="<?php echo $pitch['status'] === 'waiting' ? 'opacity-20' : ''; ?>"></canvas>
        </div>
    </main>

    <script src="assets/js/dashboard.js"></script>
</body>
</html>
