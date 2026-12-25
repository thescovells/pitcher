<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patchwork - Real-time Emotional Resonance Tracking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Custom animated hero gradient */
        .hero-gradient {
            background: linear-gradient(135deg, rgba(15,23,42,1) 0%, rgba(30,27,75,1) 50%, rgba(15,23,42,1) 100%);
            background-size: 200% 200%;
            animation: gradientMove 15s ease infinite;
        }
        @keyframes gradientMove {
            0% { background-position: 0% 50% }
            50% { background-position: 100% 50% }
            100% { background-position: 0% 50% }
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <?php $app_slug = 'patchwork'; require_once __DIR__ . '/../components/brand-bar.php'; ?>

    <!-- Navigation -->
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd" />
                </svg>
                Patch<span class="text-indigo-500">work</span>
            </a>
            <div class="space-x-2 md:space-x-4 flex items-center">
                <a href="about.php" class="hidden md:inline-block text-slate-300 hover:text-white transition-colors text-sm font-semibold">About</a>
                <a href="manual.php" class="hidden md:inline-block text-slate-300 hover:text-white transition-colors text-sm font-semibold">Manual</a>
                <a href="api.php" class="hidden md:inline-block text-slate-300 hover:text-white transition-colors text-sm font-semibold">API</a>
                <a href="contact.php" class="hidden md:inline-block text-slate-300 hover:text-white transition-colors text-sm font-semibold mr-4">Contact</a>
                
                <a href="login.php" class="text-slate-300 hover:text-white transition-colors text-sm font-semibold border border-slate-700 hover:border-slate-500 px-4 py-2 rounded-lg">Host Login</a>
                <a href="join_pitch.php" class="bg-indigo-600 hover:bg-indigo-500 text-white transition-colors text-sm font-bold px-5 py-2 rounded-lg shadow-lg shadow-indigo-500/20">Join Pitch</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient relative pt-24 pb-32 overflow-hidden border-b border-slate-800">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiM5NGEzYjgiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djI2SDAydi0yNmgzNnpNMzQgMzZIMnYyNGgzMnYtMjR6TTI2IDQyaDZ2NGgtNnYtNHptMC0xMGg2djRoLTZ2LTR6TTE4IDQyaDZ2NGgtNnYtNHptMC0xMGg2djRoLTZ2LTR6TTEwIDQyaDZ2NGgtNnYtNHptMC0xMGg2djRoLTZ2LTR6TSAzNHYtMjhoMjZWMzRHM3pNIDAgMGgzNHYyOEgwaS0yOHpNMiAyaDMwdjI0SDJWNHptMjYgMTBoNnY0aC02di00em0wLTEwaDZ2NGgtNnYtNHptLTggMTBoNnY0aC02di00em0wLTEwaDZ2NGgtNnYtNHptLTggMTBoNnY0aC02di00em0wLTEwaDZ2NGgtNnYtNHptMjYgMThoNnY0aC02di00em0wLTEwaDZ2NGgtNnYtNHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-50"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            
            <span class="inline-block py-1 px-3 rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-xs font-bold tracking-widest uppercase mb-6">
                Now in Beta
            </span>
            
            <h1 class="text-5xl md:text-7xl font-black text-white tracking-tight leading-tight mb-8">
                Read the room. <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Literally.</span>
            </h1>
            
            <p class="text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto mb-12 leading-relaxed">
                A specialized SaaS tool designed to capture and analyze audience sentiment during live presentations. Discover exactly where your pitch shines, and where you lose the room.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="login.php" class="w-full sm:w-auto px-8 py-4 bg-white text-slate-900 hover:bg-slate-100 font-bold rounded-xl transition-colors text-lg flex items-center justify-center">
                    Start Hosting Free
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#features" class="w-full sm:w-auto px-8 py-4 bg-slate-800 border border-slate-700 hover:bg-slate-700 text-white font-semibold rounded-xl transition-colors text-lg flex items-center justify-center">
                    See How It Works
                </a>
            </div>

            <!-- Interactive Dashboard Mockup -->
            <div class="mt-20 max-w-5xl mx-auto">
                
                <!-- Mockup Navigation Tabs -->
                <div class="flex justify-center gap-2 mb-6" id="mockup-tabs">
                    <button onclick="switchMockup('dashboard')" class="mockup-tab-btn active px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-indigo-600 text-white shadow-lg shadow-indigo-500/30">Live Dashboard</button>
                    <button onclick="switchMockup('analysis')" class="mockup-tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700">Pitch Analysis</button>
                    <button onclick="switchMockup('mobile')" class="mockup-tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700">Mobile Voting</button>
                    <button onclick="switchMockup('ratings')" class="mockup-tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700">Final Ratings</button>
                </div>

                <div class="relative rounded-2xl bg-slate-800/80 border border-slate-700 shadow-2xl backdrop-blur-sm overflow-hidden transform transition-transform hover:scale-[1.01] duration-500">
                    <!-- Fake Browser Chrome -->
                    <div class="bg-slate-900 border-b border-slate-700 px-4 py-3 flex items-center gap-2">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                        </div>
                        <div class="mx-auto bg-slate-800 rounded-md py-1 px-4 text-xs font-mono text-slate-400" id="mockup-url">patchwork.scovell.xyz/live</div>
                    </div>
                    
                    <!-- View 1: Dashboard Mockup Content -->
                    <div id="mockup-view-dashboard" class="mockup-view block p-6 text-left min-h-[400px] md:min-h-[500px]">
                        <header class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">Quarterly Marketing Review</h2>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-xs text-slate-400 uppercase tracking-widest font-semibold">Code:</span>
                                    <span class="bg-indigo-900/50 text-indigo-300 border border-indigo-500/30 px-2 py-0.5 rounded text-xs font-mono font-bold tracking-widest">9482</span>
                                    <span class="ml-2 px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-emerald-900/40 text-emerald-400 border border-emerald-500/20 animate-pulse">
                                        Live (12 Viewers)
                                    </span>
                                </div>
                            </div>
                            <div class="hidden sm:block">
                                <button onclick="switchMockup('ratings')" class="bg-red-600/90 hover:bg-red-500 text-white font-semibold py-2 px-4 rounded-lg text-sm flex items-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                                    </svg>
                                    End Pitch
                                </button>
                            </div>
                        </header>
                        
                        <div class="bg-slate-900/50 border border-slate-700/50 rounded-xl p-4 h-[250px] md:h-[350px]">
                            <canvas id="heroChartMock"></canvas>
                        </div>
                    </div>

                    <!-- View 2: Mobile Voting App -->
                    <div id="mockup-view-mobile" class="mockup-view hidden p-10 flex items-center justify-center min-h-[400px] md:min-h-[500px]">
                        
                        <div class="w-[300px] h-[600px] bg-slate-900 rounded-[2.5rem] border-[8px] border-slate-950 relative overflow-hidden shadow-2xl shrink-0 scale-75 md:scale-100 origin-center transition-all">
                            <!-- Mobile notch -->
                            <div class="absolute top-0 inset-x-0 h-6 bg-slate-950 rounded-b-3xl w-40 mx-auto z-20"></div>
                            
                            <!-- Mobile Screen UI -->
                            <div class="absolute inset-0 bg-gradient-to-b from-emerald-400 via-emerald-600 to-emerald-800 flex flex-col justify-between py-12 items-center text-white" id="mobile-mock-bg">
                                <div class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/70 mt-4">Interested</div>
                                <div class="w-full h-px bg-white/20"></div>
                                <div class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/70 mb-12">Bored</div>
                                
                                <div class="absolute left-0 right-0 h-1 bg-white/40 top-[35%] shadow-[0_0_15px_rgba(255,255,255,0.7)]"></div>

                                <!-- Thumb overlay indicator -->
                                <div class="absolute top-[35%] left-1/2 -translate-x-1/2 -translate-y-1/2 flex flex-col items-center">
                                    <div class="bg-white/20 backdrop-blur-md rounded-full p-4 border border-white/50 shadow-xl flex flex-col items-center justify-center animate-pulse">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                                        </svg>
                                        <span class="text-xs font-bold mt-1 text-white">Slide to Vote</span>
                                    </div>
                                    <div class="flex flex-col items-center gap-8 mt-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-100/50 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-100/50 animate-bounce" style="animation-direction: reverse;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>
                                
                                <div class="absolute bottom-4 text-xs font-semibold bg-black/20 px-4 py-2 rounded-full cursor-pointer hover:bg-black/30 transition text-white/80 border border-white/10" onclick="switchMockup('dashboard')">View Presenter UI</div>
                            </div>
                        </div>

                    </div>

                    <!-- View Analysis: Post-Pitch Analysis (V3/V4 concept) -->
                    <div id="mockup-view-analysis" class="mockup-view hidden p-6 text-left min-h-[400px] md:min-h-[500px]">
                        <header class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-cyan-400">Analysis: Quarterly Marketing Review</h2>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-xs text-slate-400 uppercase tracking-widest font-semibold">Completed:</span>
                                    <span class="text-slate-300 text-sm font-semibold">Oct 24, 2024</span>
                                </div>
                            </div>
                            <div class="hidden sm:block">
                                <button class="bg-slate-700 hover:bg-slate-600 text-white font-semibold py-2 px-4 rounded-lg text-sm transition-colors border border-slate-600">
                                    Export PDF
                                </button>
                            </div>
                        </header>
                        
                        <div class="bg-slate-900/50 border border-slate-700/50 rounded-xl p-4 h-[250px] relative mt-8">
                            <!-- Overlay Flags (Timecodes & Annotations) -->
                            <div class="absolute top-[25%] left-[25%] bg-indigo-600 text-white text-xs px-3 py-2 rounded-lg shadow-xl -translate-x-1/2 -translate-y-full z-10 border border-indigo-500 whitespace-nowrap hidden md:block">
                                <div class="font-bold text-indigo-200 text-[10px] uppercase mb-1">Peak Engagement (05:12)</div>
                                <div>"We increased revenue by 48%"</div>
                                <div class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 w-3 h-3 bg-indigo-600 border-b border-r border-indigo-500 rotate-45"></div>
                            </div>

                            <div class="absolute top-[60%] left-[55%] bg-rose-900/90 text-white text-xs px-3 py-2 rounded-lg shadow-xl -translate-x-1/2 translate-y-4 z-10 border border-rose-500/50 whitespace-nowrap hidden md:block">
                                <div class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 bg-rose-900/90 border-t border-l border-rose-500/50 rotate-45"></div>
                                <div class="font-bold text-rose-300 text-[10px] uppercase mb-1">Lost Attention (02:14)</div>
                                <div class="text-slate-200">Reading from dense slide</div>
                            </div>

                            <canvas id="heroChartAnalysisMock"></canvas>
                        </div>
                        
                        <!-- Timeline breakdown concept underneath -->
                        <div class="mt-6 hidden md:grid grid-cols-3 gap-4">
                            <div class="bg-emerald-900/20 border border-emerald-500/20 p-3 rounded-lg">
                                <span class="text-emerald-400 text-xs font-bold uppercase tracking-wider block mb-1">Best Moment</span>
                                <span class="text-white text-sm">05:12 - Q3 Financials</span>
                            </div>
                            <div class="bg-rose-900/20 border border-rose-500/20 p-3 rounded-lg">
                                <span class="text-rose-400 text-xs font-bold uppercase tracking-wider block mb-1">Needs Work</span>
                                <span class="text-white text-sm">02:14 - Market Analysis</span>
                            </div>
                            <div class="bg-slate-800/50 border border-slate-700/50 p-3 rounded-lg">
                                <span class="text-indigo-400 text-xs font-bold uppercase tracking-wider block mb-1">Key Insight</span>
                                <span class="text-white text-sm block truncate">Strong finish during Q&A</span>
                            </div>
                        </div>
                    </div>

                    <!-- View 3: Final Ratings -->
                    <div id="mockup-view-ratings" class="mockup-view hidden p-6 text-left min-h-[400px] md:min-h-[500px]">
                        <header class="flex justify-between items-center mb-10 pb-6 border-b border-slate-700">
                            <div>
                                <h2 class="text-xl font-bold text-white">Quarterly Marketing Review <span class="text-slate-500 font-normal">/ Completed</span></h2>
                            </div>
                            <button onclick="switchMockup('dashboard')" class="text-indigo-400 text-sm font-semibold hover:text-indigo-300">Restart Pitch</button>
                        </header>
                        
                        <div class="flex flex-col items-center justify-center h-full py-10">
                            <h3 class="text-slate-400 font-semibold uppercase tracking-wider text-sm mb-4">Final Audience Rating</h3>
                            <div class="flex items-center gap-4 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <div class="text-6xl font-black text-white">4.8</div>
                            </div>
                            <p class="text-slate-500 text-lg">Based on 12 reviews.</p>
                        </div>
                    </div>

                </div>
                
                <!-- Decorative Glow Behind Mockup -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-[150%] bg-indigo-500/10 blur-[100px] -z-10 rounded-full pointer-events-none"></div>
            </div>
            
        </div>
    </section>

    <!-- App Preview/Features -->
    <section id="features" class="py-24 bg-slate-900 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-6">The "Worm" for the Boardroom</h2>
                <p class="text-lg text-slate-400">Translating the gut feeling of a room into a tangible, timestamped engagement curve—allowing for iterative improvement of storytelling.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                
                <!-- Feature 1 -->
                <div class="bg-slate-800/50 border border-slate-700 p-8 rounded-3xl transform hover:-translate-y-2 transition-transform duration-300">
                    <div class="bg-indigo-500/20 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 text-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">"No-Look" UI</h3>
                    <p class="text-slate-400">A zero-distraction mobile interface for the audience. The entire screen becomes a gesture lever, meaning eyes stay on the presenter, not the phone.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-slate-800/50 border border-slate-700 p-8 rounded-3xl transform hover:-translate-y-2 transition-transform duration-300">
                    <div class="bg-cyan-500/20 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 text-cyan-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Live Control Room</h3>
                    <p class="text-slate-400">Watch the engagement curve draw in real-time on your dashboard. Start and end pitches with a click, gathering honest feedback securely.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-slate-800/50 border border-slate-700 p-8 rounded-3xl transform hover:-translate-y-2 transition-transform duration-300">
                    <div class="bg-emerald-500/20 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.95 11.95 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Frictionless Security</h3>
                    <p class="text-slate-400">No passwords to remember. Hosts arrive via secure, time-limited magic links. Your pitch data remains isolated and completely private.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Roadmap / Coming Soon -->
    <section id="roadmap" class="py-24 bg-slate-900 border-b border-slate-800">
        <div class="max-w-5xl mx-auto px-6">
            
            <div class="mb-16 flex items-center justify-between border-b border-slate-700 pb-6">
                <h2 class="text-3xl font-extrabold text-white">Innovation Roadmap</h2>
                <span class="bg-indigo-900/50 text-indigo-300 border border-indigo-500/30 px-3 py-1 text-sm font-bold uppercase tracking-wider rounded-full">Coming Soon</span>
            </div>

            <div class="space-y-8">
                
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div class="bg-indigo-600 font-bold text-white p-4 rounded-xl shadow-lg shrink-0 w-16 h-16 flex items-center justify-center text-xl">
                        V2
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Comparison Engine</h3>
                        <p class="text-slate-400 text-lg leading-relaxed">Overlay the "Worm" of Pitch Version A on top of Pitch Version B to see the precise delta in engagement across different presentation structures and slide arrangements.</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div class="bg-slate-800 border-2 border-slate-700 font-bold text-slate-400 p-4 rounded-xl shrink-0 w-16 h-16 flex items-center justify-center text-xl">
                        V3
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Video Sync & STT</h3>
                        <p class="text-slate-400 text-lg leading-relaxed">Upload a recording of the pitch to play in perfect sync with the sentiment data. Automatically map Speech-to-Text transcript segments directly to the peaks and valleys in audience interest.</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div class="bg-slate-800 border-2 border-slate-700 font-bold text-slate-400 p-4 rounded-xl shrink-0 w-16 h-16 flex items-center justify-center text-xl">
                        V4
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Gemini AI Intelligence</h3>
                        <p class="text-slate-400 text-lg leading-relaxed">Leverage Google Gemini AI for automated analysis of transcripts and sentiment metrics, providing actionable suggestions for phrasing, tone, or structural pivot points to keep your audience engaged.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 py-12 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-2xl font-extrabold tracking-tight text-white opacity-50">
                Patchwork
            </div>
            <div class="text-slate-500 text-sm">
                &copy; <?php echo date('Y'); ?> TheScovells. All rights reserved.
            </div>
            <div class="flex gap-6">
                <a href="contact.php" class="text-slate-400 hover:text-white transition-colors">Contact</a>
                <a href="login.php" class="text-slate-400 hover:text-white transition-colors">Admin Login</a>
            </div>
        </div>
    </footer>

    <!-- Init Hero Mockup Chart & Interactions -->
    <script>
        // Tab switching logic
        function switchMockup(viewId) {
            // Update buttons
            const buttons = document.querySelectorAll('.mockup-tab-btn');
            buttons.forEach(btn => {
                btn.className = 'mockup-tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700';
            });
            event.target.className = 'mockup-tab-btn active px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-indigo-600 text-white shadow-lg shadow-indigo-500/30';
            
            // Update URL bar
            const urls = {
                'dashboard': 'patchwork.scovell.xyz/live',
                'analysis': 'patchwork.scovell.xyz/analysis/9482',
                'mobile': 'patchwork.scovell.xyz/lever (Mobile UI)',
                'ratings': 'patchwork.scovell.xyz/results'
            };
            document.getElementById('mockup-url').innerText = urls[viewId];

            // Update Views
            document.querySelectorAll('.mockup-view').forEach(view => {
                view.classList.add('hidden');
                view.classList.remove('block');
            });
            document.getElementById(`mockup-view-${viewId}`).classList.remove('hidden');
            document.getElementById(`mockup-view-${viewId}`).classList.add('block');

            // Lazy load analysis chart
            if (viewId === 'analysis' && !window.analysisChartInit) {
                window.analysisChartInit = true;
                const ctx2 = document.getElementById('heroChartAnalysisMock').getContext('2d');
                const gradient2 = ctx2.createLinearGradient(0, 0, 0, 400);
                gradient2.addColorStop(0, 'rgba(56, 189, 248, 0.4)'); 
                gradient2.addColorStop(1, 'rgba(56, 189, 248, 0.0)');
                
                const mockDataPoints = [
                    50, 48, 52, 55, 54, 58, 60, 55, 45, 40, 
                    38, 35, 36, 42, 55, 65, 75, 82, 85, 88, 
                    86, 89, 92, 94, 91, 88, 85, 87, 89, 90
                ];
                const mockLabels = mockDataPoints.map((_, i) => `${i}m`);

                new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: mockLabels,
                        datasets: [{
                            label: 'Audience Interest',
                            data: mockDataPoints,
                            borderColor: 'rgb(56, 189, 248)',
                            backgroundColor: gradient2,
                            borderWidth: 3,
                            pointRadius: 0,
                            pointHoverRadius: 0,
                            fill: true,
                            tension: 0.4 
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 1500, easing: 'easeOutQuart' },
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { display: false }, tooltip: { enabled: false } },
                        scales: {
                            x: { display: false }, 
                            y: {
                                min: 0,
                                max: 100,
                                grid: { color: 'rgba(51, 65, 85, 0.3)', drawBorder: false },
                                ticks: { display: false } 
                            }
                        }
                    }
                });
            }
        }

        // Chart.js Init
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('heroChartMock').getContext('2d');
            
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)'); 
            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

            const mockDataPoints = [
                50, 48, 52, 55, 54, 58, 60, 55, 45, 40, 
                38, 35, 36, 42, 55, 65, 75, 82, 85, 88, 
                86, 89, 92, 94, 91, 88, 85, 87, 89, 90
            ];
            
            const mockLabels = mockDataPoints.map((_, i) => `${i}m`);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: mockLabels,
                    datasets: [{
                        label: 'Audience Interest',
                        data: mockDataPoints,
                        borderColor: 'rgb(99, 102, 241)',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointRadius: 0,
                        pointHoverRadius: 0,
                        fill: true,
                        tension: 0.4 
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 2000, easing: 'easeOutQuart' },
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    scales: {
                        x: { display: false }, 
                        y: {
                            min: 0,
                            max: 100,
                            grid: { color: 'rgba(51, 65, 85, 0.3)', drawBorder: false },
                            ticks: { display: false } 
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
