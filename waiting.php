<?php
// waiting.php - Instructional buffer screen
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

if (!isset($_SESSION['part_pitch_id'])) {
    header("Location: join_pitch.php");
    exit;
}

// Check initial status
$stmt = $pdo->prepare("SELECT status FROM pitcher_pitches WHERE id = ?");
$stmt->execute([$_SESSION['part_pitch_id']]);
$pitch = $stmt->fetch();

if ($pitch) {
    if ($pitch['status'] === 'active') {
        header("Location: lever.php");
        exit;
    } elseif ($pitch['status'] === 'ended') {
        header("Location: rate.php");
        exit;
    }
} else {
    header("Location: join_pitch.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Waiting for Presenter...</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-indigo-600 text-white min-h-[100dvh] flex flex-col items-center justify-center p-8 text-center relative overflow-hidden">

    <!-- Subtle animated background ring -->
    <div class="absolute w-[150vw] h-[150vw] bg-indigo-500 rounded-full opacity-50 blur-3xl animate-pulse" style="animation-duration: 4s;"></div>

    <div class="relative z-10 max-w-sm space-y-12">
        
        <div class="space-y-4">
            <h1 class="text-4xl font-black tracking-tight leading-tight">Waiting for the pitch to start...</h1>
            <p class="text-indigo-200 text-lg font-medium">Hello <?php echo htmlspecialchars($_SESSION['part_name']); ?>.</p>
        </div>

        <div class="bg-indigo-800/60 backdrop-blur-md border border-indigo-400/30 rounded-3xl p-8 space-y-8 shadow-2xl">
            <div class="flex justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold mb-2">Slide UP</h2>
                <p class="text-indigo-100 text-sm">if you're interested, engaged, or agree.</p>
            </div>
            
            <hr class="border-indigo-400/30">

            <div>
                <h2 class="text-2xl font-bold mb-2">Slide DOWN</h2>
                <p class="text-indigo-100 text-sm">if you're bored, lost, or disagree.</p>
            </div>
            <div class="flex justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17l-4 4m0 0l-4-4m4 4V3" />
                </svg>
            </div>
        </div>

        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-200 bg-indigo-900/40 inline-block px-4 py-2 rounded-full border border-indigo-400/20">Keep your eyes on the presenter</p>
            <p class="text-xs text-indigo-300 mt-3 font-medium">The whole screen is your lever.</p>
        </div>

    </div>

    <script>
        const PITCH_ID = <?php echo $_SESSION['part_pitch_id']; ?>;
        // Poll for pitch status every 2 seconds
        setInterval(async () => {
            try {
                const res = await fetch(`api/pitch_status.php?id=${PITCH_ID}`);
                if (!res.ok) return;
                const json = await res.json();
                
                if (json.status === 'active') {
                    // Smooth transition effect
                    document.body.style.transition = 'opacity 0.5s ease';
                    document.body.style.opacity = '0';
                    setTimeout(() => {
                        window.location.href = 'lever.php';
                    }, 500);
                } else if (json.status === 'ended') {
                    window.location.href = 'rate.php';
                }
            } catch (e) { 
                console.error('Error polling status'); 
            }
        }, 2000);
    </script>
</body>
</html>
