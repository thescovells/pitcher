<?php
$app_slug = 'patchwork';
$page_title = 'API Documentation - Patchwork';
require_once __DIR__ . '/header.php';
?>

<main class="flex-grow">
    <section class="px-6 py-16 md:py-24 max-w-5xl mx-auto space-y-12">
        <div class="space-y-4">
            <span class="inline-block bg-brand-orange text-white text-xs font-black uppercase tracking-widest px-3 py-1">JSON API Reference</span>
            <h2 class="font-display font-black text-4xl md:text-6xl tracking-tighter uppercase leading-none">
                API Documentation
            </h2>
            <p class="text-lg text-gray-700 font-medium max-w-3xl">
                Patchwork exposes lightweight JSON endpoints under <code class="bg-gray-200 px-2 py-0.5 text-sm">/patchwork/api/*.php</code> for 1Hz sentiment streaming, live Worm chart polling, pitch state transitions, and slide markers.
            </p>
        </div>

        <div class="bg-brand-dark text-brand-light p-6 md:p-8 messy-border space-y-3">
            <h3 class="font-display font-black text-xl uppercase text-brand-orange">Session &amp; Isolation</h3>
            <ul class="space-y-2 text-sm text-gray-300 list-disc list-inside">
                <li><strong>Session Cookie:</strong> Scoped strictly to <code class="text-white">/patchwork/</code> under <code class="text-white">patchwork_session</code> (HttpOnly, SameSite=Lax).</li>
                <li><strong>Database Prefix:</strong> All 5 tables are prefixed with <code class="text-white">pitcher_</code>.</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 messy-border space-y-2">
                <h4 class="font-display font-black uppercase text-brand-orange">Sentiment Stream</h4>
                <code class="block text-xs bg-gray-100 p-2">POST /patchwork/api/record_sentiment.php</code>
                <p class="text-xs text-gray-600">Logs throttled 0&ndash;100 sentiment scores from the participant&rsquo;s mobile thumb lever.</p>
            </div>
            <div class="bg-white p-6 messy-border space-y-2">
                <h4 class="font-display font-black uppercase text-brand-orange">Live Worm Chart Data</h4>
                <code class="block text-xs bg-gray-100 p-2">GET /patchwork/api/chart_data.php?pitch_id=&lt;id&gt;</code>
                <p class="text-xs text-gray-600">Returns aggregated time-series sentiment averages, active participant counts, and markers.</p>
            </div>
            <div class="bg-white p-6 messy-border space-y-2">
                <h4 class="font-display font-black uppercase text-brand-orange">Pitch Status &amp; Lifecycle</h4>
                <code class="block text-xs bg-gray-100 p-2">GET|POST /patchwork/api/pitch_status.php</code>
                <p class="text-xs text-gray-600">Polls or transitions pitch status between <code class="bg-gray-100 px-1">waiting</code>, <code class="bg-gray-100 px-1">active</code>, and <code class="bg-gray-100 px-1">ended</code>.</p>
            </div>
            <div class="bg-white p-6 messy-border space-y-2">
                <h4 class="font-display font-black uppercase text-brand-orange">Slide / Moment Markers</h4>
                <code class="block text-xs bg-gray-100 p-2">GET|POST /patchwork/api/markers.php</code>
                <p class="text-xs text-gray-600">Drops or lists timestamped annotations (e.g., &ldquo;The Big Reveal&rdquo;) on the sentiment curve.</p>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
