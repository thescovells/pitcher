<?php
// index.php - Participant joining page
require_once __DIR__ . '/includes/session.php';

// Pre-fill if they came back
$last_name = $_SESSION['part_name'] ?? '';
$last_code = $_SESSION['part_last_code'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Join Patchwork</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-[100dvh] flex flex-col items-center justify-center p-6">

    <div class="w-full max-w-sm">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-white tracking-tight">Patch<span class="text-indigo-500">work</span></h1>
            <p class="text-slate-400 mt-2 text-lg">Join the Audience</p>
        </div>

        <?php if (isset($_SESSION['part_error'])): ?>
            <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-6 text-sm text-center font-medium">
                <?php echo htmlspecialchars($_SESSION['part_error']); unset($_SESSION['part_error']); ?>
            </div>
        <?php endif; ?>

        <form action="join.php" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <div>
                <label for="code" class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wider">Access Code</label>
                <input type="text" id="code" name="code" required value="<?php echo htmlspecialchars($last_code); ?>"
                    class="w-full px-5 py-4 bg-slate-800 border-2 border-slate-700 rounded-xl focus:ring-0 focus:border-indigo-500 text-white placeholder-slate-500 transition-colors text-center text-3xl font-mono tracking-widest uppercase origin-center"
                    placeholder="0000" maxlength="8" autocomplete="off" autocorrect="off" autocapitalize="none">
            </div>
            
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wider">Your First Name</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($last_name); ?>"
                    class="w-full px-5 py-4 bg-slate-800 border-2 border-slate-700 rounded-xl focus:ring-0 focus:border-indigo-500 text-white placeholder-slate-500 transition-colors text-xl"
                    placeholder="e.g. Thomas" autocomplete="given-name">
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-6 rounded-xl transition-colors text-xl shadow-lg shadow-indigo-500/30 mt-4 active:scale-95 transform transition-transform">
                Join Pitch
            </button>
        </form>
    </div>

</body>
</html>
