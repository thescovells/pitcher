<?php
// dashboard.php - Host main view
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

// Auth check
if (!isset($_SESSION['host_id'])) {
    header("Location: login.php");
    exit;
}

$host_id = $_SESSION['host_id'];

// Handle Create Pitch
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_pitch') {
    if (!verify_csrf_token()) {
        $_SESSION['msg'] = "Invalid or expired form session. Please try again.";
        header("Location: dashboard.php");
        exit;
    }
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    if (!empty($name)) {
        $max_attempts = 10;
        $code = '';
        // Generate a unique 4-digit code
        for ($i = 0; $i < $max_attempts; $i++) {
            $code = sprintf("%04d", rand(0, 9999));
            $stmt = $pdo->prepare("SELECT id FROM pitcher_pitches WHERE access_code = ?");
            $stmt->execute([$code]);
            if (!$stmt->fetch()) {
                break; // Found unique code
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO pitcher_pitches (host_id, name, access_code, status) VALUES (?, ?, ?, 'waiting')");
        $stmt->execute([$host_id, $name, $code]);
        
        $_SESSION['msg'] = "New Pitch Created!";
        header("Location: dashboard.php");
        exit;
    }
}

// Fetch Host's Pitches
$stmt = $pdo->prepare("SELECT * FROM pitcher_pitches WHERE host_id = ? ORDER BY created_at DESC");
$stmt->execute([$host_id]);
$pitches = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patchwork - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-4 md:p-8">

    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <header class="flex justify-between items-center mb-10 pb-6 border-b border-slate-700">
            <div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Patch<span class="text-indigo-500">work</span></h1>
                <p class="text-slate-400 mt-1 text-sm">Dashboard</p>
            </div>
            <div>
                <a href="logout.php" class="text-sm text-slate-400 hover:text-white transition-colors">Log out</a>
            </div>
        </header>

        <!-- Messages -->
        <?php if (isset($_SESSION['msg'])): ?>
            <div class="bg-indigo-900/50 border border-indigo-500 text-indigo-200 px-4 py-3 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Pitch List -->
            <div class="md:col-span-2">
                <h2 class="text-xl font-semibold mb-4">Your Pitches</h2>
                
                <?php if (empty($pitches)): ?>
                    <div class="bg-slate-800 rounded-xl p-8 text-center border border-slate-700">
                        <p class="text-slate-400">You haven't created any pitches yet.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($pitches as $pitch): ?>
                            <div class="bg-slate-800 rounded-xl p-5 border border-slate-700 flex justify-between items-center hover:border-slate-600 transition-colors">
                                <div>
                                    <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($pitch['name']); ?></h3>
                                    <div class="flex items-center gap-3 mt-1 text-sm">
                                        <span class="bg-indigo-900 text-indigo-200 px-2 py-0.5 rounded font-mono font-bold tracking-widest">
                                            <?php echo htmlspecialchars($pitch['access_code']); ?>
                                        </span>
                                        <span class="text-slate-400">
                                            <?php echo date('M j, Y - g:ia', strtotime($pitch['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <?php if ($pitch['status'] === 'ended'): ?>
                                        <a href="analysis.php?id=<?php echo $pitch['id']; ?>" class="inline-flex items-center bg-slate-700 hover:bg-slate-600 border border-slate-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors">
                                            View Report
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2 opacity-70" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    <?php else: ?>
                                        <a href="pitch_admin.php?id=<?php echo $pitch['id']; ?>" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors">
                                            Manage
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Create New -->
            <div>
                <h2 class="text-xl font-semibold mb-4">New Pitch</h2>
                <div class="bg-slate-800 rounded-xl p-6 border border-slate-700">
                    <form action="dashboard.php" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="create_pitch">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Pitch Name / Project</label>
                            <input type="text" id="name" name="name" required 
                                class="w-full px-4 py-2 bg-slate-900 border border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white placeholder-slate-500 transition-colors"
                                placeholder="e.g. Q3 Acme Corp">
                        </div>
                        <button type="submit" 
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
