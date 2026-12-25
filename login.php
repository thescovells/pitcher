<?php
// login.php - Request a magic link
require_once __DIR__ . '/includes/session.php';

// If already logged in, go to dashboard
if (isset($_SESSION['host_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patchwork - Host Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">
    <?php $app_slug = 'patchwork'; require_once __DIR__ . '/../components/brand-bar.php'; ?>
    <div class="flex-grow flex flex-col items-center justify-center p-4">

    <div class="max-w-md w-full bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700">
        <div class="p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Patch<span class="text-indigo-500">work</span></h1>
                <p class="text-slate-400 mt-2 text-sm">Real-time Emotional Resonance Tracking</p>
            </div>
            
            <h2 class="text-xl font-semibold mb-6 text-center">Host Access</h2>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="bg-indigo-900/50 border border-indigo-500 text-indigo-200 px-4 py-3 rounded mb-6 text-sm">
                    <?php echo htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded mb-6 text-sm">
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="auth_request.php" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required 
                        class="w-full px-4 py-3 bg-slate-900 border border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white placeholder-slate-500 transition-colors"
                        placeholder="you@agency.com">
                </div>
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors focus:ring-4 focus:ring-indigo-500/50 mt-2">
                    Send Magic Link
                </button>
            </form>
        </div>
        <div class="bg-slate-800 border-t border-slate-700 p-4 text-center space-y-2">
            <p class="text-xs text-slate-500">No password required. We'll email you a secure login link.</p>
            <div class="text-[11px] text-slate-400">
                <a href="/patchwork/about.php" class="text-indigo-400 hover:underline">About</a> &bull;
                <a href="/patchwork/manual.php" class="text-indigo-400 hover:underline">Manual</a> &bull;
                <a href="/patchwork/api.php" class="text-indigo-400 hover:underline">API</a> &bull;
                <a href="/tools-database/" class="hover:underline">All Tools</a> &bull;
                <a href="/help.php?app=patchwork" class="hover:underline">Get Help</a>
            </div>
        </div>
    </div>
    </div>
</body>
</html>
