<?php
// analysis.php - Post-pitch robust analysis view
require_once __DIR__ . '/includes/session.php';
require_once 'includes/db_connect.php';

// Must be logged in host
if (!isset($_SESSION['host_id'])) {
    header("Location: login.php");
    exit;
}

$pitch_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$pitch_id) {
    header("Location: dashboard.php");
    exit;
}

// 1. Fetch Pitch Details & Verify Ownership
$stmt = $pdo->prepare("SELECT * FROM pitcher_pitches WHERE id = ? AND host_id = ?");
$stmt->execute([$pitch_id, $_SESSION['host_id']]);
$pitch = $stmt->fetch();

if (!$pitch) {
    header("Location: dashboard.php");
    exit;
}

// Ensure it's ended for pure analysis, though we could allow mid-flight viewing eventually
if ($pitch['status'] !== 'ended') {
    header("Location: pitch_admin.php?id=" . $pitch_id);
    exit;
}

// 2. Fetch Average Star Rating
$stmt = $pdo->prepare("SELECT AVG(stars) as avg_stars, COUNT(stars) as review_count FROM pitcher_final_ratings WHERE pitch_id = ?");
$stmt->execute([$pitch_id]);
$rating_data = $stmt->fetch();
$avg_stars = $rating_data['avg_stars'] ? round($rating_data['avg_stars'], 1) : null;
$review_count = $rating_data['review_count'] ?? 0;

// 3. Fetch Full Chart Data
// This aggregates scores per second for the entire pitch duration.
$stmt = $pdo->prepare("
    SELECT 
        UNIX_TIMESTAMP(timestamp) as ts, 
        ROUND(AVG(score)) as avg_score, 
        COUNT(DISTINCT user_name) as viewer_count
    FROM pitcher_sentiment_stream 
    WHERE pitch_id = ?
    GROUP BY UNIX_TIMESTAMP(timestamp)
    ORDER BY ts ASC
");
$stmt->execute([$pitch_id]);
$stream_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Format for Chart.js
$labels = [];
$scores = [];
$viewers = [];
$start_ts = null;

if (!empty($stream_data)) {
    $start_ts = $stream_data[0]['ts'];
    foreach ($stream_data as $row) {
        $seconds = $row['ts'] - $start_ts;
        $labels[] = gmdate("i:s", $seconds); // MM:SS format
        $scores[] = (int)$row['avg_score'];
        $viewers[] = (int)$row['viewer_count'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pitch Analysis: <?php echo htmlspecialchars($pitch['name']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="dashboard.php" class="text-2xl font-extrabold tracking-tight text-white">Patch<span class="text-indigo-500">work</span></a>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="dashboard.php" class="text-slate-400 hover:text-white transition-colors">&larr; Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-6xl mx-auto w-full px-6 py-10">

        <!-- Header area -->
        <header class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-slate-800 pb-8">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="px-2.5 py-1 rounded bg-slate-800 text-slate-400 border border-slate-700 text-xs font-bold uppercase tracking-wider">Completed Pitch</span>
                    <span class="text-slate-500 text-sm font-medium"><?php echo date('M j, Y g:i A', strtotime($pitch['created_at'])); ?></span>
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight"><?php echo htmlspecialchars($pitch['name']); ?></h1>
            </div>
            
            <div class="flex gap-4 items-center">
                <?php if ($avg_stars !== null): ?>
                    <div class="bg-slate-800/80 border border-slate-700 px-6 py-3 rounded-2xl flex items-center gap-4 shadow-xl">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">Final Rating</p>
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-400" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                <span class="text-3xl font-black text-white leading-none"><?php echo $avg_stars; ?></span>
                            </div>
                        </div>
                        <div class="h-10 w-px bg-slate-700"></div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">Reviews</p>
                            <span class="text-2xl font-bold text-slate-300"><?php echo $review_count; ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-slate-500 italic">No ratings collected.</p>
                <?php endif; ?>
            </div>
        </header>

        <!-- Chart Section -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 shadow-2xl relative mb-12">
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Audience Sentiment Worm
                </h2>
                
                <?php if (!empty($scores)): ?>
                    <button onclick="document.getElementById('addMarkerModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                        Add Annotation
                    </button>
                <?php else: ?>
                    <span class="px-3 py-1 rounded bg-red-900/50 text-red-400 border border-red-500/30 text-xs font-bold uppercase tracking-widest">No Data</span>
                <?php endif; ?>
            </div>

            <?php if (empty($scores)): ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <p class="text-xl font-bold text-slate-400 mb-2">No audience data was captured.</p>
                    <p class="text-slate-500 max-w-sm">The pitch was concluded without any active participants submitting scores during the presentation.</p>
                </div>
            <?php else: ?>
                
                <!-- Chart Container -->
                <div class="relative h-[400px] md:h-[500px] w-full">
                    <canvas id="analysisChart"></canvas>
                </div>

                <!-- Setup Chart & Markers -->
                <script>
                    const PITCH_ID = <?php echo $pitch_id; ?>;
                    let chartInstance = null;
                    const labels = <?php echo json_encode($labels); ?>;
                    const scores = <?php echo json_encode($scores); ?>;
                    const viewers = <?php echo json_encode($viewers); ?>;

                    // Plugin to draw vertical lines and labels for markers
                    const markerPlugin = {
                        id: 'markerPlugin',
                        afterDraw: (chart) => {
                            if (!chart.config.options.plugins.customMarkers) return;
                            const markers = chart.config.options.plugins.customMarkers;
                            const ctx = chart.ctx;
                            const yAxis = chart.scales.y;
                            const xAxis = chart.scales.x;

                            markers.forEach(mark => {
                                // Find the index of the label closest to the offset_seconds
                                // Our labels are 'MM:SS'. We need to convert back to seconds to map them.
                                let targetIndex = -1;
                                for(let i=0; i<labels.length; i++) {
                                    let parts = labels[i].split(':');
                                    let sec = parseInt(parts[0]) * 60 + parseInt(parts[1]);
                                    if(sec >= mark.offset_seconds) {
                                        targetIndex = i;
                                        break;
                                    }
                                }

                                if (targetIndex !== -1) {
                                    const x = xAxis.getPixelForValue(targetIndex);
                                    
                                    // Draw vertical line
                                    ctx.save();
                                    ctx.beginPath();
                                    ctx.moveTo(x, yAxis.top);
                                    ctx.lineTo(x, yAxis.bottom);
                                    ctx.lineWidth = 2;
                                    ctx.strokeStyle = 'rgba(239, 68, 68, 0.5)'; // red-500 with opacity
                                    ctx.setLineDash([5, 5]);
                                    ctx.stroke();

                                    // Draw Flag/Label at the top
                                    ctx.fillStyle = 'rgba(239, 68, 68, 0.9)'; // red-500
                                    ctx.beginPath();
                                    ctx.roundRect(x - 50, yAxis.top - 10, 100, 24, 4);
                                    ctx.fill();

                                    ctx.fillStyle = '#ffffff';
                                    ctx.font = 'bold 10px Inter';
                                    ctx.textAlign = 'center';
                                    ctx.fillText(mark.label.substring(0, 15), x, yAxis.top + 6);
                                    
                                    ctx.restore();
                                }
                            });
                        }
                    };

                    Chart.register(markerPlugin);

                    document.addEventListener('DOMContentLoaded', () => {
                        const ctx = document.getElementById('analysisChart').getContext('2d');
                        const gradient = ctx.createLinearGradient(0, 0, 0, 500);
                        gradient.addColorStop(0, 'rgba(56, 189, 248, 0.4)');
                        gradient.addColorStop(1, 'rgba(56, 189, 248, 0.05)');

                        chartInstance = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Avg Sentiment (0-100)',
                                    data: scores,
                                    borderColor: 'rgb(56, 189, 248)',
                                    backgroundColor: gradient,
                                    borderWidth: 3,
                                    pointRadius: 0,
                                    pointHoverRadius: 6,
                                    pointHoverBackgroundColor: 'rgb(99, 102, 241)',
                                    fill: true,
                                    tension: 0.2
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: { mode: 'index', intersect: false },
                                plugins: {
                                    legend: { display: false },
                                    customMarkers: [], // Custom array for our plugin
                                    tooltip: {
                                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                                        titleColor: 'rgb(148, 163, 184)',
                                        bodyColor: 'rgb(248, 250, 252)',
                                        borderColor: 'rgba(51, 65, 85, 1)',
                                        borderWidth: 1,
                                        padding: 12,
                                        displayColors: false,
                                        callbacks: {
                                            title: function(context) { return "Time: " + context[0].label; },
                                            label: function(context) {
                                                const idx = context.dataIndex;
                                                return [
                                                    "Score: " + context.raw,
                                                    "Viewers: " + viewers[idx]
                                                ];
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { color: 'rgba(51, 65, 85, 0.2)', drawBorder: false },
                                        ticks: { color: 'rgb(148, 163, 184)', maxTicksLimit: 15 }
                                    },
                                    y: {
                                        min: 0, max: 100,
                                        grid: { color: 'rgba(51, 65, 85, 0.4)', drawBorder: false },
                                        ticks: {
                                            color: 'rgb(148, 163, 184)',
                                            callback: function(val) {
                                                if(val === 100) return 'High Interest';
                                                if(val === 50) return 'Neutral';
                                                if(val === 0) return 'Bored';
                                                return val;
                                            }
                                        }
                                    }
                                }
                            }
                        });

                        fetchMarkers();
                    });

                    // API Interactions
                    async function fetchMarkers() {
                        try {
                            const res = await fetch(`api/markers.php?pitch_id=${PITCH_ID}`);
                            const data = await res.json();
                            if (data.markers) {
                                chartInstance.config.options.plugins.customMarkers = data.markers;
                                chartInstance.update();
                                renderMarkerList(data.markers);
                            }
                        } catch (e) {
                            console.error("Failed to load markers", e);
                        }
                    }

                    function renderMarkerList(markers) {
                        const list = document.getElementById('markerList');
                        list.innerHTML = '';
                        if (markers.length === 0) {
                            list.innerHTML = '<p class="text-slate-500 text-sm">No annotations added yet.</p>';
                            return;
                        }

                        markers.forEach(m => {
                            // Convert seconds to MM:SS
                            const mins = Math.floor(m.offset_seconds / 60).toString().padStart(2, '0');
                            const secs = (m.offset_seconds % 60).toString().padStart(2, '0');
                            
                            const div = document.createElement('div');
                            div.className = 'flex justify-between items-center p-3 bg-slate-800 rounded-lg border border-slate-700';
                            div.innerHTML = `
                                <div>
                                    <span class="text-xs font-mono text-slate-400 bg-slate-900 px-2 py-1 rounded mr-3">${mins}:${secs}</span>
                                    <span class="text-sm font-semibold text-white">${m.label}</span>
                                </div>
                                <button onclick="deleteMarker(${m.id})" class="text-slate-500 hover:text-red-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            `;
                            list.appendChild(div);
                        });
                    }

                    async function saveMarker() {
                        const labelInput = document.getElementById('markerLabel').value;
                        const timeInput = document.getElementById('markerTime').value; // expects MM:SS
                        
                        if (!labelInput || !timeInput) return alert('Please enter label and time.');

                        const timeParts = timeInput.split(':');
                        if (timeParts.length !== 2) return alert('Format must be MM:SS');
                        const seconds = (parseInt(timeParts[0], 10) * 60) + parseInt(timeParts[1], 10);

                        try {
                            const res = await fetch('api/markers.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-Token': <?php echo json_encode(csrf_token()); ?>
                                },
                                body: JSON.stringify({
                                    action: 'create',
                                    pitch_id: PITCH_ID,
                                    label: labelInput,
                                    offset_seconds: seconds
                                })
                            });
                            const data = await res.json();
                            if (data.success) {
                                document.getElementById('markerLabel').value = '';
                                document.getElementById('markerTime').value = '';
                                document.getElementById('addMarkerModal').classList.add('hidden');
                                fetchMarkers();
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    }

                    async function deleteMarker(id) {
                        if(!confirm('Delete this annotation?')) return;
                        try {
                            const res = await fetch('api/markers.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-Token': <?php echo json_encode(csrf_token()); ?>
                                },
                                body: JSON.stringify({
                                    action: 'delete',
                                    marker_id: id
                                })
                            });
                            const data = await res.json();
                            if(data.success) fetchMarkers();
                        } catch(e) {
                            console.error(e);
                        }
                    }
                </script>
            <?php endif; ?>
        </div>

        <?php if (!empty($scores)): ?>
            <!-- Annotations List Area -->
            <div>
                <h3 class="text-lg font-bold text-white mb-4">Pitch Annotations</h3>
                <div id="markerList" class="space-y-2">
                    <!-- Fetched via JS -->
                </div>
            </div>
        <?php endif; ?>

    </main>

    <!-- Add Marker Modal -->
    <div id="addMarkerModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 hidden flex justify-center items-center p-4">
        <div class="bg-slate-800 border border-slate-700 rounded-xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-white">Add Annotation</h3>
                <button onclick="document.getElementById('addMarkerModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Label (e.g. "Price Reveal")</label>
                    <input type="text" id="markerLabel" class="w-full px-4 py-2 bg-slate-900 border border-slate-600 rounded-lg text-white" maxlength="25">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Time (MM:SS)</label>
                    <input type="text" id="markerTime" class="w-full px-4 py-2 bg-slate-900 border border-slate-600 rounded-lg text-white font-mono" placeholder="02:30">
                    <p class="text-xs text-slate-500 mt-1">Offset from the start of the pitch recording.</p>
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <button onclick="document.getElementById('addMarkerModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white">Cancel</button>
                    <button onclick="saveMarker()" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold py-2 px-4 rounded-lg">Save Annotation</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
