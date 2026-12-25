<?php
// rate.php - Final rating screen
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

// Support returning here even if session expired slightly, but best effort.
$pitch_id = $_SESSION['part_pitch_id'] ?? null;
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pitch_id) {
    if (!verify_csrf_token()) {
        http_response_code(403);
        die("Invalid CSRF token.");
    }
    $stars = filter_input(INPUT_POST, 'stars', FILTER_VALIDATE_INT);
    if ($stars >= 1 && $stars <= 5) {
        $stmt = $pdo->prepare("INSERT INTO pitcher_final_ratings (pitch_id, stars) VALUES (?, ?)");
        $stmt->execute([$pitch_id, $stars]);
        
        $submitted = true;
        // Clear session so they can join a new one
        unset($_SESSION['part_pitch_id']);
        unset($_SESSION['part_name']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pitch Completed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-[100dvh] flex flex-col items-center justify-center p-6 text-center">

    <div class="max-w-md w-full">
        <?php if ($submitted): ?>
            
            <div class="animate-bounce mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold text-white mb-4 tracking-tight">Got it!</h1>
            <p class="text-slate-400 text-lg">Thank you for participating.</p>
            <div class="mt-8 flex flex-col gap-3">
                <a href="join_pitch.php" class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 px-8 rounded-xl transition-colors shadow-lg shadow-indigo-500/30">Join Another Pitch</a>
                <a href="index.php" class="inline-block bg-slate-800 border border-slate-700 hover:bg-slate-700 text-white font-semibold py-3 px-8 rounded-xl transition-colors">Return to Homepage</a>
            </div>

        <?php elseif (!$pitch_id): ?>
            <h1 class="text-2xl font-bold text-white mb-4">No Active Session</h1>
            <a href="join_pitch.php" class="text-indigo-400 hover:underline">Join a Pitch</a>
            <span class="text-slate-500 mx-2">|</span>
            <a href="index.php" class="text-slate-400 hover:underline">Homepage</a>

        <?php else: ?>

            <div class="mb-10">
                <p class="text-indigo-400 font-bold tracking-widest uppercase text-sm mb-2">The Pitch Is Over</p>
                <h1 class="text-3xl font-extrabold text-white leading-tight">Overall, how would you rate that presentation?</h1>
            </div>

            <form action="rate.php" method="POST" class="flex flex-row flex-row-reverse justify-center gap-2" id="star-rating">
                <?php echo csrf_field(); ?>
                
                <!-- We use flex-row-reverse + sibling selectors to handle hover states purely in CSS if desired, 
                     but standard styling is fine too. Let's do a simple interactive block set. -->
                
                <style>
                    .star-radio { display: none; }
                    .star-label {
                        cursor: pointer;
                        color: #475569; /* slate-600 */
                        transition: color 0.15s ease-in-out, transform 0.1s;
                    }
                    .star-label:hover, .star-label:hover ~ .star-label {
                        color: #facc15; /* yellow-400 */
                        transform: scale(1.1);
                    }
                </style>
                
                <input class="star-radio" type="radio" id="star5" name="stars" value="5" onchange="this.form.submit()"/>
                <label class="star-label" for="star5">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </label>
                
                <input class="star-radio" type="radio" id="star4" name="stars" value="4" onchange="this.form.submit()"/>
                <label class="star-label" for="star4">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </label>
                
                <input class="star-radio" type="radio" id="star3" name="stars" value="3" onchange="this.form.submit()"/>
                <label class="star-label" for="star3">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </label>
                
                <input class="star-radio" type="radio" id="star2" name="stars" value="2" onchange="this.form.submit()"/>
                <label class="star-label" for="star2">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </label>
                
                <input class="star-radio" type="radio" id="star1" name="stars" value="1" onchange="this.form.submit()"/>
                <label class="star-label" for="star1">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </label>
            </form>
            
            <p class="mt-8 mb-4 text-xs font-semibold text-slate-500 uppercase tracking-widest">(Tap a star to submit)</p>

            <!-- Script to handle touch interactions gracefully for the reverse CSS logic -->
            <script>
                const labels = document.querySelectorAll('.star-label');
                labels.forEach(label => {
                    label.addEventListener('click', function(e) {
                        e.preventDefault(); // allow radio to process
                        document.getElementById(this.getAttribute('for')).checked = true;
                        document.getElementById('star-rating').submit(); // submit form immediately
                    });
                });
            </script>

        <?php endif; ?>
    </div>

</body>
</html>
