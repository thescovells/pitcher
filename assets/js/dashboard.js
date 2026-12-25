// assets/js/dashboard.js

let wormChart = null;
let fetchInterval = null;

function initChart() {
    const ctx = document.getElementById('wormChart').getContext('2d');
    
    // Create gradient fill underneath the line
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    // Indigo color fading to transparent
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.5)'); 
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

    wormChart = new Chart(ctx, {
        type: 'line',
        data: {
            datasets: [{
                label: 'Audience Interest',
                data: [],
                borderColor: 'rgb(99, 102, 241)', // Indigo 500
                backgroundColor: gradient,
                borderWidth: 3,
                pointRadius: 0, // hide dots for a smooth worm look
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4 // Smooth curves
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: window.PITCH_STATUS === 'active' ? 0 : 800 // Disable animation on updates for performance if live
            },
            interaction: {
                mode: 'nearest',
                intersect: false,
                axis: 'x'
            },
            plugins: {
                legend: {
                    display: false // Hide legend
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    titleFont: { size: 14, family: 'Inter' },
                    bodyFont: { size: 16, family: 'Inter', weight: 'bold' },
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Score: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                x: {
                    type: 'time',
                    time: {
                        unit: 'second',
                        displayFormats: {
                            second: 'HH:mm:ss'
                        },
                        tooltipFormat: 'HH:mm:ss'
                    },
                    grid: {
                        color: 'rgba(51, 65, 85, 0.5)', // Slate 700
                        drawBorder: false,
                    },
                    ticks: {
                        color: 'rgba(148, 163, 184, 1)', // Slate 400
                        font: { family: 'Inter' }
                    }
                },
                y: {
                    min: 0,
                    max: 100,
                    grid: {
                        color: 'rgba(51, 65, 85, 0.5)',
                        drawBorder: false,
                    },
                    ticks: {
                        color: 'rgba(148, 163, 184, 1)',
                        font: { family: 'Inter' },
                        stepSize: 25
                    }
                }
            }
        }
    });
}

async function fetchChartData() {
    try {
        const res = await fetch(`api/chart_data.php?id=${window.PITCH_ID}`);
        if (!res.ok) return;
        const json = await res.json();
        
        if (json.success) {
            // Update chart data
            const mappedData = json.data.map(d => ({
                x: d.time_ms,
                y: d.avg_score
            }));
            
            wormChart.data.datasets[0].data = mappedData;
            wormChart.update();

            // Update ratings if applicable
            if (json.rating && json.rating.average) {
                document.getElementById('ratingsArea').classList.remove('hidden');
                document.getElementById('avgRating').innerText = json.rating.average;
                document.getElementById('ratingCount').innerText = json.rating.count;
            }
        }
    } catch (e) {
        console.error('Error fetching chart data:', e);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initChart();
    
    // Initial fetch
    fetchChartData();

    // If active, poll every second
    if (window.PITCH_STATUS === 'active') {
        fetchInterval = setInterval(fetchChartData, 1000);
    }
});
