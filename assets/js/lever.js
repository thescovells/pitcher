// assets/js/lever.js

let currentScore = 50; // Start neutral
let intervalId = null;
let isTouching = false;
const thumbIndicator = document.getElementById('thumb-indicator');

// Update Visuals based on Score
function updateVisuals(score, yPos = null) {
    // Map score 0 (bottom) to 100 (top)
    // Map Hue: 0 (Red) to 120 (Green)
    const hue = Math.floor((score / 100) * 120);
    
    // We adjust brightness slightly to keep it legible (darker)
    document.body.style.backgroundColor = `hsl(${hue}, 80%, 30%)`;

    if (yPos !== null) {
        thumbIndicator.style.top = `${yPos}px`;
    }
}

// Calculate Score from Touch Event
function calculateScoreFromEvent(e) {
    // Get the first touch point
    const touch = e.touches[0] || e.changedTouches[0];
    const y = touch.clientY;
    
    // Total height of the view
    const h = window.innerHeight;
    
    // Inverse standard coordinates so top is 100, bottom is 0
    let rawScore = ((h - y) / h) * 100;
    
    // Clamp to 0-100
    rawScore = Math.max(0, Math.min(100, rawScore));
    
    currentScore = Math.round(rawScore);
    updateVisuals(currentScore, y);
}

// Touch Event Listeners applied to entire document
document.addEventListener('touchstart', (e) => {
    // e.preventDefault(); // Sometimes needed strictly, but touch-action:none handles most CSS-sided scrolling
    isTouching = true;
    thumbIndicator.style.opacity = '1';
    calculateScoreFromEvent(e);
}, { passive: false });

document.addEventListener('touchmove', (e) => {
    e.preventDefault(); // Prevent standard swipe logic
    if (isTouching) {
        calculateScoreFromEvent(e);
    }
}, { passive: false });

document.addEventListener('touchend', () => {
    // We keep the score where they left it, but hide the thumb line
    isTouching = false;
    thumbIndicator.style.opacity = '0';
});

// Network Sync loop - 1Hz Frequency
async function syncSentiment() {
    try {
        const payload = { score: currentScore };
        const res = await fetch('api/record_sentiment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': window.CSRF_TOKEN || ''
            },
            body: JSON.stringify(payload)
        });
        
        if (!res.ok) return;
        
        const json = await res.json();
        
        // Check if pitch ended via the aggregated response
        if (json.status !== 'active') {
            clearInterval(intervalId);
            window.location.href = 'rate.php';
        }
        
    } catch (e) {
        console.error('Error syncing data');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    // Set initial visual state to neutral
    updateVisuals(50, window.innerHeight / 2);
    
    // Start syncing loop every 1 second
    intervalId = setInterval(syncSentiment, 1000);
});
