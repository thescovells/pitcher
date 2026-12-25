<?php
// contact.php - Enquiry Form
require_once __DIR__ . '/includes/session.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = "Invalid or expired form session. Please try again.";
    } else {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

        if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please fill out all fields with a valid email address.";
        } else {
            // Send email to admin (read from env/config or generic fallback)
            $admin_email = getenv('CONTACT_EMAIL') ?: (defined('CONTACT_EMAIL') ? CONTACT_EMAIL : 'hello@scovell.xyz');
            $subject = "Patchwork Enquiry from $name";
            $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
            $headers = "From: noreply@scovell.xyz\r\nReply-To: $email\r\n";

            if (@mail($admin_email, $subject, $body, $headers)) {
                $success = true;
            } else {
                $error = "Sorry, there was a problem sending your message. Please try again later.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Patchwork</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-extrabold tracking-tight text-white">Patch<span class="text-indigo-500">work</span></a>
            <div class="space-x-4">
                <a href="index.php" class="text-slate-300 hover:text-white transition-colors text-sm font-semibold">Home</a>
                <a href="login.php" class="text-slate-300 hover:text-white transition-colors text-sm font-semibold">Host Login</a>
                <a href="join_pitch.php" class="bg-indigo-600 hover:bg-indigo-500 text-white transition-colors text-sm font-bold px-4 py-2 rounded-lg">Join Pitch</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-grow flex items-center justify-center p-6">
        <div class="max-w-xl w-full">
            <div class="text-center mb-10">
                <h1 class="text-4xl font-black mb-4 text-white tracking-tight">Get in Touch</h1>
                <p class="text-lg text-slate-400">Have questions about Patchwork or want to request custom features for your agency? Drop us a line.</p>
            </div>

            <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8 shadow-xl">
                <?php if ($success): ?>
                    <div class="bg-emerald-900/50 border border-emerald-500 text-emerald-200 px-6 py-8 rounded-xl text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h2 class="text-2xl font-bold mb-2">Message Sent!</h2>
                        <p>Thanks for reaching out. We'll get back to you shortly.</p>
                        <a href="index.php" class="inline-block mt-6 px-6 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg font-semibold transition-colors">Return Home</a>
                    </div>
                <?php else: ?>
                    
                    <?php if ($error): ?>
                        <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6 text-sm">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST" class="space-y-6">
                        <?php echo csrf_field(); ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Name</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-slate-900 border border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white transition-colors" placeholder="Jane Doe">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-slate-900 border border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white transition-colors" placeholder="jane@agency.com">
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-300 mb-1">Message</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 bg-slate-900 border border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white transition-colors" placeholder="How can we help?"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-6 rounded-xl transition-colors text-lg shadow-lg shadow-indigo-500/30">
                            Send Message
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-8 text-center mt-auto">
        <p class="text-slate-500 text-sm">&copy; <?php echo date('Y'); ?> Patchwork. All rights reserved.</p>
    </footer>

</body>
</html>
