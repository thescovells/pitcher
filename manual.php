<?php
$app_slug = 'patchwork';
$page_title = 'Host Manual - Patchwork';
require_once __DIR__ . '/header.php';
?>

<main class="flex-grow">
    <section class="px-6 py-16 md:py-24 max-w-5xl mx-auto space-y-12">
        <div class="space-y-4">
            <span class="inline-block bg-brand-dark text-brand-orange text-xs font-black uppercase tracking-widest px-3 py-1">Host &amp; Audience Guide</span>
            <h2 class="font-display font-black text-4xl md:text-6xl tracking-tighter uppercase leading-none">
                Host Manual
            </h2>
            <p class="text-xl text-gray-700 font-medium max-w-3xl">
                How to run a live Patchwork rehearsal session, capture second-by-second sentiment, and analyze where your story landed.
            </p>
        </div>

        <div class="bg-white p-8 messy-border space-y-4">
            <div class="flex items-center gap-4">
                <span class="bg-brand-orange text-white font-display font-black text-xl px-3 py-1">01</span>
                <h3 class="font-display font-black text-2xl uppercase">Create a Pitch Session</h3>
            </div>
            <ul class="space-y-2.5 text-gray-700 text-sm leading-relaxed list-disc list-inside">
                <li><strong>Sign In via Magic Link:</strong> Visit <a href="/patchwork/login.php" class="text-brand-orange underline font-semibold">/patchwork/login.php</a> and enter your email for a passwordless 15-minute login link.</li>
                <li><strong>Generate an Access Code:</strong> Create a new pitch in your Dashboard to get a short access code for the rehearsal room.</li>
            </ul>
        </div>

        <div class="bg-white p-8 messy-border-alt space-y-4">
            <div class="flex items-center gap-4">
                <span class="bg-brand-dark text-brand-orange font-display font-black text-xl px-3 py-1">02</span>
                <h3 class="font-display font-black text-2xl uppercase">Onboard the Room &amp; Go Live</h3>
            </div>
            <ul class="space-y-2.5 text-gray-700 text-sm leading-relaxed list-disc list-inside">
                <li><strong>Audience Join:</strong> Listeners open <a href="/patchwork/join_pitch.php" class="text-brand-orange underline font-semibold">/patchwork/join_pitch.php</a> on their phone, enter their name and access code, and wait on the instructional screen.</li>
                <li><strong>Start Pitch &amp; Drop Markers:</strong> Click <em>Start Pitch</em> on your Host Admin panel. Audience phones auto-advance to the full-screen thumb lever. Drop named markers whenever the presenter hits a key slide or transition.</li>
            </ul>
        </div>

        <div class="bg-white p-8 messy-border space-y-4">
            <div class="flex items-center gap-4">
                <span class="bg-brand-orange text-white font-display font-black text-xl px-3 py-1">03</span>
                <h3 class="font-display font-black text-2xl uppercase">End Pitch &amp; Review Analysis</h3>
            </div>
            <ul class="space-y-2.5 text-gray-700 text-sm leading-relaxed list-disc list-inside">
                <li><strong>Final Star Rating:</strong> Clicking <em>End Pitch</em> automatically prompts every participant for a 1&ndash;5 star final verdict.</li>
                <li><strong>Post-Pitch Debrief:</strong> Open the Analysis view from your Dashboard to inspect exact peaks, troughs, slide markers, and average star ratings.</li>
            </ul>
        </div>

        <div class="pt-4 flex flex-wrap gap-4">
            <a href="/patchwork/" class="bg-brand-dark text-brand-light px-8 py-4 font-bold text-sm uppercase tracking-widest messy-border hover:bg-brand-orange transition-colors">
                Open Patchwork &rarr;
            </a>
            <a href="/patchwork/api.php" class="bg-white text-brand-dark px-8 py-4 font-bold text-sm uppercase tracking-widest messy-border-alt hover:bg-gray-100 transition-colors">
                API Docs
            </a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
