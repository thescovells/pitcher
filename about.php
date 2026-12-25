<?php
$app_slug = 'patchwork';
$page_title = 'About Patchwork';
require_once __DIR__ . '/header.php';
?>

<main class="flex-grow">
    <section class="px-6 py-16 md:py-24 max-w-5xl mx-auto space-y-16">
        <div class="space-y-4">
            <span class="inline-block bg-brand-orange text-white text-xs font-black uppercase tracking-widest px-3 py-1">Unscrapable Insights &middot; Live Pitch Telemetry</span>
            <h2 class="font-display font-black text-4xl md:text-6xl tracking-tighter uppercase leading-none">
                Read the room. <span class="text-brand-orange">Literally.</span>
            </h2>
            <p class="text-xl text-gray-700 font-medium max-w-3xl">
                Patchwork turns a rehearsal room&rsquo;s unspoken gut feeling into a live, timestamped engagement curve (&ldquo;the Worm&rdquo;) using a no-look mobile thumb lever, slide markers, and post-pitch analysis.
            </p>
        </div>

        <!-- The Unscrapable Insight -->
        <div class="bg-brand-dark text-brand-light p-8 md:p-10 messy-border space-y-4">
            <h3 class="text-xs font-black uppercase tracking-[0.2em] text-brand-orange">The Unscrapable Insight</h3>
            <p class="text-2xl md:text-3xl font-display font-bold leading-snug">
                &ldquo;After a pitch rehearsal, people only remember the opening and the ending—and polite feedback hides the exact 90 seconds where you lost the room. A no-look thumb lever captures honest, second-by-second resonance without taking anyone&rsquo;s eyes off the presenter.&rdquo;
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-6 messy-border space-y-3">
                <div class="text-brand-orange font-display font-black text-4xl">01</div>
                <h4 class="font-display font-bold text-xl uppercase">No-Look Mobile Thumb Lever</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Audience members join with a short access code—no login required. Sliding a thumb up or down logs 0&ndash;100 sentiment at 1Hz while peripheral screen color shifts quietly confirm their position.
                </p>
            </div>

            <div class="bg-white p-6 messy-border-alt space-y-3">
                <div class="text-brand-orange font-display font-black text-4xl">02</div>
                <h4 class="font-display font-bold text-xl uppercase">Live Sentiment Worm &amp; Markers</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Hosts watch the live Chart.js engagement curve, drop timestamped Slide / Chapter Markers (e.g., <em>&ldquo;The Big Reveal&rdquo;</em>) in real time, and monitor kill-threshold dips.
                </p>
            </div>

            <div class="bg-white p-6 messy-border space-y-3">
                <div class="text-brand-orange font-display font-black text-4xl">03</div>
                <h4 class="font-display font-bold text-xl uppercase">Reflective 1&ndash;5 Star Verdict</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    When the host ends the pitch, every participant&rsquo;s phone automatically transitions to a 1&ndash;5 star final verdict screen so you can compare moment-by-moment resonance against overall impression.
                </p>
            </div>

            <div class="bg-white p-6 messy-border-alt space-y-3">
                <div class="text-brand-orange font-display font-black text-4xl">04</div>
                <h4 class="font-display font-bold text-xl uppercase">Post-Pitch Analysis View</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Review concluded pitches with overlaid markers, peak/trough breakdowns, and viewer metrics to tighten storytelling before the real room.
                </p>
            </div>
        </div>

        <div class="pt-4 flex flex-wrap gap-4">
            <a href="/patchwork/" class="bg-brand-dark text-brand-light px-8 py-4 font-bold text-sm uppercase tracking-widest messy-border hover:bg-brand-orange transition-colors">
                Open Patchwork &rarr;
            </a>
            <a href="/patchwork/manual.php" class="bg-white text-brand-dark px-8 py-4 font-bold text-sm uppercase tracking-widest messy-border-alt hover:bg-gray-100 transition-colors">
                Read Host Manual
            </a>
            <a href="https://github.com/thescovells/patchwork" target="_blank" rel="noopener noreferrer" class="bg-white text-brand-dark px-8 py-4 font-bold text-sm uppercase tracking-widest border-2 border-brand-dark hover:bg-brand-dark hover:text-white transition-colors">
                View Source on GitHub
            </a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
