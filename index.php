<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>หมากฮอส : Slime Checkers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&family=Mali:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Kanit', 'sans-serif'],
                        cute: ['Mali', 'cursive'],
                    },
                    colors: {
                        primary: '#8b5cf6', // Violet
                        secondary: '#f472b6', // Pink
                        surface: '#1e293b',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'bounce-slight': 'bounceSlight 2s infinite',
                        'pulse-glow': 'pulseGlow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                        bounceSlight: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-5%)' } },
                        pulseGlow: { '0%, 100%': { opacity: 1 }, '50%': { opacity: .7 } }
                    }
                }
            }
        }
    </script>

    <style>
        body { 
            font-family: 'Kanit', sans-serif;
            background-color: #020617; /* Darker background for stars */
            color: #f1f5f9;
            overflow: hidden;
        }
        
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* --- Interactive Star Background --- */
        #star-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: radial-gradient(circle at bottom, #1e1b4b 0%, #020617 100%);
        }

        .orb {
            position: fixed; border-radius: 50%; filter: blur(100px); z-index: -1; opacity: 0.3;
            animation: floatOrb 20s infinite alternate cubic-bezier(0.45, 0.05, 0.55, 0.95);
            pointer-events: none;
        }
        .orb-1 { width: 50vw; height: 50vw; background: #8b5cf6; top: -20%; left: -10%; animation-duration: 25s; }
        .orb-2 { width: 40vw; height: 40vw; background: #f472b6; bottom: -20%; right: -10%; animation-duration: 30s; animation-delay: -5s; }
        @keyframes floatOrb { from { transform: translate(0, 0) rotate(0deg); } to { transform: translate(50px, 50px) rotate(20deg); } }

        /* --- UI Elements --- */
        .glass-soft {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .glass-card-wow {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }
        .glass-card-wow:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 15px 30px -5px rgba(139, 92, 246, 0.15);
            border-color: rgba(139, 92, 246, 0.3);
            background: rgba(30, 41, 59, 0.8);
        }

        .input-cute {
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            transition: all 0.3s;
        }
        .input-cute:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #f472b6;
            box-shadow: 0 0 0 4px rgba(244, 114, 182, 0.15);
            outline: none;
        }
        .btn-jelly { transition: all 0.1s; position: relative; overflow: hidden; }
        .btn-jelly:active { transform: scale(0.95); }

        /* --- Slime --- */
        .slime-wrapper { transition: transform 0.3s; cursor: pointer; }
        .slime-wrapper:hover { transform: scale(1.1) rotate(5deg); }
        .eye-pupil { transition: cx 0.1s ease-out, cy 0.1s ease-out; }
        .eye-blink { animation: blink 4s infinite; transform-origin: center; }
        @keyframes blink { 0%, 96%, 100% { transform: scaleY(1); } 98% { transform: scaleY(0.1); } }
        
        /* Updated Slime Animation - More Movement */
        .slime-body-anim { animation: blobby 4s ease-in-out infinite; transform-origin: bottom center; }
        @keyframes blobby { 
            0%, 100% { transform: scale(1, 1) translate(0, 0); } 
            25% { transform: scale(1.08, 0.92) translate(0, 3px); } 
            50% { transform: scale(0.95, 1.05) translate(0, -4px); } 
            75% { transform: scale(1.02, 0.98) translate(0, 1px); } 
        }

        /* --- Game --- */
        .piece-jelly {
            border-radius: 50%; position: relative;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3), inset 0 -4px 6px rgba(0,0,0,0.2), inset 0 2px 4px rgba(255,255,255,0.4);
            transition: all 0.3s;
        }
        .piece-red { background: linear-gradient(135deg, #ef4444, #b91c1c); }
        .piece-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .piece-jelly.king::before { content: '👑'; position: absolute; top:50%; left:50%; transform:translate(-50%,-55%); font-size:1.4em; filter: drop-shadow(0 2px 2px rgba(0,0,0,0.3)); }
        
        .valid-dot {
            width: 14px; height: 14px; background: #84cc16; border-radius: 50%;
            box-shadow: 0 0 10px #84cc16; animation: pulse-dot 1.5s infinite;
        }
        @keyframes pulse-dot { 0%, 100% { transform: scale(0.8); opacity: 0.7; } 50% { transform: scale(1.2); opacity: 1; } }

        /* --- New: Highlight for Forced Jump --- */
        .highlight-must-jump {
            box-shadow: 0 0 15px #facc15, 0 0 30px #facc15 !important;
            z-index: 10;
            animation: bounce-piece 1s infinite;
        }
        @keyframes bounce-piece { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

        .bubble-pop {
            position: absolute; background: white; color: #334155; padding: 6px 12px; border-radius: 12px; font-weight: bold; font-size: 0.75rem;
            white-space: nowrap; pointer-events: none; opacity: 0; transform: translate(-50%, 10px) scale(0.8);
            transition: all 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.1); z-index: 50;
        }
        .bubble-pop::after { content: ''; position: absolute; bottom: -5px; left: 50%; transform: translateX(-50%); border-left: 5px solid transparent; border-right: 5px solid transparent; border-top: 5px solid white; }
        .bubble-visible { opacity: 1; transform: translate(-50%, -100%) scale(1); top: -5px; }

        .invite-card {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 12px;
            padding: 8px;
            margin-top: 4px;
            text-align: left;
        }
    </style>
</head>
<body class="text-slate-100 min-h-screen flex flex-col font-sans selection:bg-fuchsia-300 selection:text-fuchsia-900">

    <canvas id="star-canvas"></canvas>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <!-- Notification Area -->
    <div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none"></div>
    <audio id="notify-sound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <div id="app" class="relative z-10 w-full h-screen flex flex-col overflow-hidden">
        
        <!-- 1. LOGIN SCREEN -->
        <div id="login-screen" class="flex-1 flex items-center justify-center p-4">
            <div class="glass-soft p-8 rounded-[32px] w-full max-w-[360px] text-center relative overflow-hidden border border-white/10 shadow-2xl">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-secondary/20 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-primary/20 rounded-full blur-2xl"></div>

                <div class="mb-6 relative z-10">
                    <div class="inline-block p-4 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm mb-4 animate-float">
                        <i class="fas fa-chess-board text-4xl text-transparent bg-clip-text bg-gradient-to-br from-fuchsia-400 to-violet-400"></i>
                    </div>
                    <h1 class="text-3xl font-cute font-bold text-white drop-shadow-sm">Slime Checkers</h1>
                </div>

                <div class="flex p-1 bg-slate-900/40 rounded-xl mb-6 relative border border-white/5 font-cute">
                    <div id="tab-bg" class="absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-gradient-to-r from-violet-600 to-fuchsia-600 rounded-lg transition-all duration-300 shadow-md"></div>
                    <button onclick="window.switchAuthTab('login')" id="tab-login" class="flex-1 py-2 rounded-lg text-white font-bold relative z-10 text-sm transition-colors">เข้าสู่ระบบ</button>
                    <button onclick="window.switchAuthTab('register')" id="tab-register" class="flex-1 py-2 rounded-lg text-slate-400 font-bold relative z-10 text-sm transition-colors">สมัครใหม่</button>
                </div>

                <form id="auth-form" onsubmit="handleAuth(event)" class="space-y-4 relative z-10">
                    <div class="text-left">
                        <label class="text-[10px] text-slate-400 font-bold ml-3 mb-1 block uppercase tracking-wider">Username</label>
                        <input type="text" id="username" class="w-full input-cute px-4 py-2.5 text-sm text-white placeholder:text-slate-600" placeholder="ชื่อเล่น..." required>
                    </div>
                    <div class="text-left">
                        <label class="text-[10px] text-slate-400 font-bold ml-3 mb-1 block uppercase tracking-wider">Password</label>
                        <input type="password" id="password" class="w-full input-cute px-4 py-2.5 text-sm text-white placeholder:text-slate-600" placeholder="รหัสผ่าน..." required>
                    </div>
                    
                    <div id="mbti-field" class="hidden animate-fade-in text-left">
                        <label class="text-[10px] text-slate-400 font-bold ml-3 mb-1 block uppercase tracking-wider">MBTI Style</label>
                        <div class="relative">
                            <select id="mbti" class="w-full input-cute px-4 py-2.5 text-sm text-white appearance-none cursor-pointer bg-slate-800/50">
                                <optgroup label="นักวิเคราะห์ (สีม่วง)">
                                    <option value="INTJ">INTJ - จอมวางแผน (Violet)</option>
                                    <option value="INTP">INTP - นักตรรกะ (Violet)</option>
                                    <option value="ENTJ">ENTJ - ผู้บัญชาการ (Violet)</option>
                                    <option value="ENTP">ENTP - นักโต้วาที (Violet)</option>
                                </optgroup>
                                <optgroup label="นักการทูต (สีเขียว)">
                                    <option value="INFJ">INFJ - ผู้แนะนำ (Green)</option>
                                    <option value="INFP">INFP - ผู้ไกล่เกลี่ย (Green)</option>
                                    <option value="ENFJ">ENFJ - ตัวเอก (Green)</option>
                                    <option value="ENFP">ENFP - นักรณรงค์ (Green)</option>
                                </optgroup>
                                <optgroup label="ผู้เฝ้ายาม (สีฟ้า)">
                                    <option value="ISTJ">ISTJ - นักคำนวณ (Blue)</option>
                                    <option value="ISFJ">ISFJ - ผู้ปกป้อง (Blue)</option>
                                    <option value="ESTJ">ESTJ - ผู้บริหาร (Blue)</option>
                                    <option value="ESFJ">ESFJ - ผู้ให้คำปรึกษา (Blue)</option>
                                </optgroup>
                                <optgroup label="นักสำรวจ (สีเหลือง)">
                                    <option value="ISTP">ISTP - ผู้เชี่ยวชาญ (Yellow)</option>
                                    <option value="ISFP">ISFP - นักผจญภัย (Yellow)</option>
                                    <option value="ESTP">ESTP - ผู้ประกอบการ (Yellow)</option>
                                    <option value="ESFP">ESFP - ผู้มอบความบันเทิง (Yellow)</option>
                                </optgroup>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-3.5 text-slate-500 text-xs pointer-events-none"></i>
                        </div>
                    </div>

                    <button type="submit" id="auth-btn" class="btn-jelly w-full bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:brightness-110 py-3 rounded-xl font-bold text-white shadow-lg shadow-violet-500/30 mt-4 text-sm font-cute tracking-wide flex items-center justify-center gap-2">
                        Let's Go! 🚀
                    </button>
                    <p id="auth-error" class="text-red-400 text-xs mt-3 hidden bg-red-500/10 py-2 rounded-lg"></p>
                </form>
            </div>
            <div class="fixed bottom-4 text-center w-full text-slate-600 text-[10px]">Simple & Cute Checkers</div>
        </div>

        <!-- 2. LOBBY SCREEN -->
        <div id="lobby-screen" class="hidden flex-1 flex-col p-4 md:p-6 h-full max-w-7xl mx-auto w-full">
            <header class="flex flex-col md:flex-row justify-between items-center mb-6 glass-soft p-3 md:px-5 rounded-[24px] gap-4 flex-shrink-0">
                <div class="flex items-center gap-4 w-full md:w-auto">
                    <div class="relative group cursor-pointer slime-wrapper w-14 h-14 md:w-16 md:h-16 flex-shrink-0" onclick="pokeSlime()">
                        <div id="user-avatar" class="w-full h-full drop-shadow-lg"></div>
                        <div id="slime-speech" class="bubble-pop left-1/2">สวัสดี!</div>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <h2 id="user-display-name" class="text-xl font-cute font-bold text-white truncate">Player</h2>
                        <div class="flex items-center gap-2">
                            <span id="user-mbti" class="text-[10px] bg-white/5 px-2 py-0.5 rounded text-slate-300 font-bold border border-white/5">MBTI</span>
                            <div class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> <span class="text-[10px] text-emerald-400">Online</span></div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 w-full md:w-auto justify-end">
                    <div class="hidden sm:flex items-center gap-2 bg-slate-900/40 rounded-xl px-3 py-1.5 border border-white/5">
                        <i class="fas fa-search text-slate-500 text-xs"></i>
                        <input id="join-code" class="bg-transparent outline-none text-xs text-white w-20" placeholder="Room ID...">
                        <button onclick="joinByCode()" class="text-xs text-slate-400 hover:text-white transition"><i class="fas fa-arrow-right"></i></button>
                    </div>
                    
                    <button onclick="showCreateRoom()" class="btn-jelly bg-emerald-500 hover:bg-emerald-400 text-white px-4 py-2 rounded-xl font-bold shadow-lg shadow-emerald-500/20 text-xs flex items-center gap-2">
                        <i class="fas fa-plus"></i> สร้างห้อง
                    </button>
                    <button onclick="toggleFriendsPanel()" class="btn-jelly bg-slate-700/50 hover:bg-slate-700 w-9 h-9 rounded-xl flex items-center justify-center text-slate-300 border border-white/5 relative">
                        <i class="fas fa-user-friends text-xs"></i>
                        <span id="friend-req-badge" class="hidden absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border border-slate-900"></span>
                    </button>
                    <button onclick="logout()" class="btn-jelly bg-red-500/10 hover:bg-red-500/20 text-red-400 w-9 h-9 rounded-xl flex items-center justify-center border border-red-500/20">
                        <i class="fas fa-power-off text-xs"></i>
                    </button>
                </div>
            </header>

            <div class="flex-1 overflow-hidden grid grid-cols-1 lg:grid-cols-12 gap-6 pb-20 lg:pb-0">
                <div class="lg:col-span-8 bg-slate-900/30 rounded-[28px] border border-white/5 flex flex-col relative overflow-hidden backdrop-blur-sm">
                    <div class="px-5 py-3 border-b border-white/5 flex items-center justify-between bg-slate-900/30">
                        <h3 class="text-white font-cute font-bold text-base flex items-center gap-2">
                            <span class="text-xl">🏟️</span> เลือกห้องแข่ง
                        </h3>
                        <div class="flex items-center gap-3">
                            <button onclick="loadRooms()" class="text-slate-400 hover:text-white transition" title="Refresh"><i class="fas fa-sync-alt"></i></button>
                        </div>
                    </div>
                    <div id="room-grid" class="flex-1 overflow-y-auto p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 no-scrollbar content-start">
                        <!-- Rooms injected here -->
                    </div>
                    <div id="room-empty-state" class="hidden absolute inset-0 flex flex-col items-center justify-center text-slate-400 pointer-events-none mt-10">
                         <div class="text-4xl mb-2 opacity-50">🍃</div>
                         <p class="text-sm font-cute">ยังไม่มีห้องเลย...</p>
                         <p class="text-xs opacity-60">สร้างห้องใหม่ได้นะ!</p>
                    </div>
                </div>

                <div class="hidden lg:flex lg:col-span-4 glass-soft rounded-[28px] flex-col overflow-hidden h-full">
                    <div class="p-3 bg-slate-800/40 backdrop-blur-md border-b border-white/5 text-center font-cute font-bold text-slate-200 text-sm">
                        💬 World Chat
                    </div>
                    <div id="world-chat-messages" class="flex-1 overflow-y-auto p-4 text-xs space-y-2 no-scrollbar"></div>
                    <form onsubmit="sendWorldChat(event)" class="p-3 bg-slate-800/50 border-t border-white/5 flex gap-2">
                        <input id="world-chat-input" class="flex-1 input-cute px-3 py-2 text-xs text-white bg-slate-900/60" placeholder="พิมพ์ข้อความ...">
                        <button class="btn-jelly bg-primary text-white w-9 h-9 rounded-lg shadow-lg shadow-primary/20"><i class="fas fa-paper-plane text-xs"></i></button>
                    </form>
                </div>
            </div>
            
            <button onclick="toggleMobileChat(true)" class="lg:hidden fixed bottom-6 right-6 w-12 h-12 bg-primary rounded-full shadow-xl flex items-center justify-center z-40 btn-jelly text-white">
                <i class="fas fa-comment-dots"></i>
            </button>
        </div>

        <!-- 3. GAME SCREEN -->
        <div id="game-screen" class="hidden flex-col md:flex-row overflow-hidden fixed inset-0 bg-slate-900">
            <!-- Sidebar -->
            <div class="w-full md:w-72 bg-slate-900/95 border-r border-white/5 flex flex-col shadow-2xl z-20 order-2 md:order-1 h-[35%] md:h-full shrink-0">
                <div class="p-3 bg-slate-800/50 flex justify-between items-center border-b border-white/5 gap-2">
                    <button onclick="leaveRoom()" class="btn-jelly bg-slate-700/50 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-bold shrink-0"><i class="fas fa-chevron-left mr-1"></i> ออก</button>
                    <div class="flex-1 min-w-0 flex flex-col items-center">
                        <span id="room-title" class="font-bold font-cute text-white truncate text-sm">Room</span>
                        <div id="room-id-display" class="hidden flex items-center gap-1 text-[10px] text-slate-400 cursor-pointer hover:text-primary transition bg-white/5 px-2 py-0.5 rounded-full mt-0.5" onclick="window.copyRoomId()">
                            <span id="room-id-text">ID: ...</span> <i class="fas fa-copy"></i>
                        </div>
                    </div>
                    <button onclick="requestReset()" class="btn-jelly text-amber-400 p-2 hover:bg-white/5 rounded shrink-0"><i class="fas fa-redo text-xs"></i></button>
                </div>
                
                <div class="flex-1 overflow-y-auto p-3 space-y-3">
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-red-500/10 rounded-xl p-2 border border-red-500/10 text-center">
                            <div class="text-[9px] text-red-300 font-bold uppercase mb-1">Red Team</div>
                            <div id="team-red-list" class="space-y-1"></div>
                        </div>
                        <div class="bg-blue-500/10 rounded-xl p-2 border border-blue-500/10 text-center">
                            <div class="text-[9px] text-blue-300 font-bold uppercase mb-1">Blue Team</div>
                            <div id="team-blue-list" class="space-y-1"></div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-950/30 rounded-xl p-3 h-40 md:h-auto flex flex-col border border-white/5 flex-1">
                        <div id="chat-messages" class="flex-1 overflow-y-auto space-y-1 text-xs mb-2 pr-1 no-scrollbar text-slate-300"></div>
                        <form onsubmit="sendChat(event)" class="flex gap-2">
                            <input id="chat-input" class="flex-1 bg-slate-900 rounded-lg px-2 py-1.5 text-xs border border-white/5 outline-none text-white" placeholder="คุยในห้อง...">
                            <button class="text-primary hover:text-white"><i class="fas fa-paper-plane text-xs"></i></button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Board -->
            <div class="flex-1 relative flex flex-col items-center justify-center bg-[#0f172a] order-1 md:order-2">
                <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 40px 40px;"></div>

                <div id="turn-indicator" class="mb-4 z-10 glass-soft px-6 py-2 rounded-full text-lg font-bold shadow-lg transform transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-circle-notch fa-spin text-slate-400"></i> รอผู้เล่น...
                </div>

                <div class="relative p-2 bg-slate-800/60 rounded-[16px] shadow-2xl border border-white/10 backdrop-blur-sm">
                    <div id="board" class="game-grid w-[320px] h-[320px] sm:w-[500px] sm:h-[500px] grid grid-cols-8 gap-0 rounded-lg overflow-hidden bg-[#e2e8f0] shadow-inner relative"></div>
                    
                    <!-- New Central Overlay for Waiting/Lobby -->
                    <div id="overlay-container" class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
                        
                        <!-- Main Lobby Overlay (Waiting for players / Start Game) -->
                        <div id="overlay-lobby" class="hidden glass-card-wow !overflow-visible p-8 rounded-3xl text-center pointer-events-auto w-[90%] max-w-sm border border-white/20 shadow-2xl bg-slate-900/90">
                            <h2 class="text-2xl font-cute font-bold text-white mb-4 flex items-center justify-center gap-2">
                                <span>🏕️</span> <span id="lobby-status-text">Waiting Lobby</span>
                            </h2>
                            
                            <!-- Player List Visualization -->
                            <div id="lobby-players-display" class="flex justify-center gap-4 mb-6">
                                <!-- Players injected via JS -->
                            </div>
                            
                            <div id="lobby-controls" class="space-y-3">
                                <div id="lobby-waiting-msg" class="text-slate-400 text-sm animate-pulse">
                                    <i class="fas fa-spinner fa-spin mr-1"></i> รอเพื่อนเข้ามา... (<span id="lobby-count">1/2</span>)
                                </div>

                                <button id="btn-start-game" onclick="startGame()" class="hidden w-full bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white py-3 rounded-xl font-bold shadow-lg text-lg btn-jelly">
                                    <i class="fas fa-play mr-2"></i> START GAME
                                </button>
                                
                                <div id="msg-wait-host" class="hidden text-amber-400 text-sm font-bold bg-amber-500/10 p-2 rounded-lg border border-amber-500/20">
                                    <i class="fas fa-crown mr-1"></i> รอหัวหน้าห้องกดเริ่ม...
                                </div>
                            </div>
                        </div>

                        <!-- Game Over Overlay -->
                        <div id="overlay-gameover" class="hidden glass-card-wow p-6 rounded-3xl text-center pointer-events-auto border border-amber-400/30 bg-slate-900/90 w-64 shadow-2xl">
                            <div id="winner-icon" class="text-6xl mb-4 animate-bounce filter drop-shadow-lg">🏆</div>
                            <h2 id="winner-text" class="text-3xl font-cute font-bold text-white mb-6">Winner!</h2>
                            <button onclick="requestReset()" class="btn-jelly w-full bg-white/10 hover:bg-white/20 border border-white/20 py-2.5 rounded-xl text-white font-bold">
                                <i class="fas fa-redo mr-2"></i> Play Again
                            </button>
                        </div>

                    </div>
                </div>
                
                <div class="mt-2 text-[10px] text-slate-500 font-mono" id="display-code-val"></div>
            </div>
        </div>

        <!-- Mobile Chat Modal -->
        <div id="mobile-chat-modal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-end sm:items-center justify-center p-4 backdrop-blur-sm">
            <div class="w-full h-[80vh] sm:h-[600px] sm:max-w-md bg-slate-900/95 rounded-t-3xl sm:rounded-3xl border border-white/10 flex flex-col overflow-hidden animate-float">
                <div class="p-4 border-b border-white/10 flex justify-between items-center bg-slate-800/50">
                    <span class="font-bold text-white">💬 World Chat</span>
                    <button onclick="toggleMobileChat(false)" class="text-slate-400 hover:text-white"><i class="fas fa-times"></i></button>
                </div>
                <div id="mobile-world-chat-messages" class="flex-1 overflow-y-auto p-4 text-xs space-y-2 no-scrollbar"></div>
                <form onsubmit="sendWorldChat(event, true)" class="p-3 bg-slate-800/50 border-t border-white/10 flex gap-2">
                    <input id="mobile-world-chat-input" class="flex-1 bg-slate-900 rounded-xl px-4 py-2 text-white text-xs outline-none" placeholder="Message...">
                    <button class="text-primary hover:text-white"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>

        <!-- Create Room Modal -->
        <div id="modal-create" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4 backdrop-blur-sm">
            <div class="glass-card-wow p-6 rounded-[24px] w-full max-w-xs text-center border border-white/10 shadow-2xl bg-slate-900/80">
                <div class="w-10 h-10 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-3 text-emerald-400"><i class="fas fa-plus"></i></div>
                <h3 class="text-lg font-cute font-bold text-white mb-4">สร้างห้องใหม่</h3>
                
                <div class="text-left mb-4">
                    <label class="text-[10px] text-slate-400 uppercase font-bold ml-1">ชื่อห้อง</label>
                    <input id="new-room-name" class="w-full input-cute px-3 py-2 text-sm text-white bg-slate-800/50 mt-1" placeholder="ตั้งชื่อห้อง...">
                </div>

                <div class="text-left mb-4">
                    <label class="text-[10px] text-slate-400 uppercase font-bold ml-1">โหมด</label>
                    <div class="grid grid-cols-2 gap-2 mt-1">
                        <button onclick="setCreateMode('2p')" id="btn-mode-2p" class="py-2 rounded-xl text-xs font-bold bg-emerald-500 text-white shadow transition">1 vs 1</button>
                        <button onclick="setCreateMode('4p')" id="btn-mode-4p" class="py-2 rounded-xl text-xs font-bold bg-slate-700/50 text-slate-400 hover:text-white transition">2 vs 2</button>
                    </div>
                </div>

                <div class="text-left mb-6">
                    <label class="text-[10px] text-slate-400 uppercase font-bold ml-1">การมองเห็น</label>
                    <div class="flex gap-2 mt-1 p-1 bg-slate-800/50 rounded-xl">
                        <button onclick="setPrivacy('public')" id="btn-priv-pub" class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-primary text-white transition">สาธารณะ</button>
                        <button onclick="setPrivacy('private')" id="btn-priv-pri" class="flex-1 py-1.5 rounded-lg text-xs font-bold text-slate-400 hover:text-white transition">ส่วนตัว</button>
                    </div>
                    <input type="hidden" id="create-privacy" value="public">
                </div>
                
                <div class="flex gap-2">
                    <button onclick="document.getElementById('modal-create').classList.add('hidden')" class="flex-1 py-2.5 text-slate-400 hover:bg-white/5 rounded-xl text-xs font-bold transition">ยกเลิก</button>
                    <button onclick="createRoom()" class="flex-[2] py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl font-bold text-xs shadow-lg btn-jelly">สร้างเลย</button>
                </div>
            </div>
        </div>

        <!-- Friends Panel -->
        <div id="friends-panel" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center backdrop-blur-sm p-4">
            <div class="w-full max-w-3xl h-[70vh] glass-card-wow rounded-[24px] flex overflow-hidden border border-white/10 bg-slate-900/90">
                <div class="w-1/3 bg-slate-900/50 border-r border-white/5 p-4 flex flex-col">
                    <h3 class="font-bold font-cute text-white mb-3 text-sm flex items-center gap-2"><i class="fas fa-users text-secondary"></i> เพื่อน</h3>
                    
                    <div id="friend-requests-list" class="flex flex-col space-y-1 mb-2 empty:hidden"></div>
                    <div class="border-t border-white/5 my-2"></div>

                    <div class="flex gap-2 mb-3">
                        <input id="add-friend-input" class="flex-1 bg-slate-800 rounded-lg px-2 py-1.5 text-xs text-white border border-white/5 outline-none" placeholder="Username...">
                        <button onclick="sendFriendRequest()" class="bg-secondary text-white px-2.5 rounded-lg text-xs hover:brightness-110"><i class="fas fa-plus"></i></button>
                    </div>
                    <div id="friends-list" class="flex-1 overflow-y-auto space-y-1 no-scrollbar"></div>
                </div>
                <div class="flex-1 flex flex-col bg-slate-800/30 relative">
                    <div class="p-3 border-b border-white/5 flex justify-between items-center">
                        <span id="dm-with" class="font-bold text-white text-sm">-</span>
                        <button onclick="toggleFriendsPanel(false)" class="text-slate-400 hover:text-white"><i class="fas fa-times"></i></button>
                    </div>
                    <div id="dm-messages" class="flex-1 overflow-y-auto p-4 space-y-2 text-sm"></div>
                    <form onsubmit="sendDM(event)" class="p-3 border-t border-white/5 flex gap-2">
                        <input id="dm-input" class="flex-1 bg-slate-900 rounded-xl px-4 py-2 text-white text-xs outline-none" placeholder="ข้อความ...">
                        <button class="text-secondary hover:text-white"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        // Setup Stars - CANVAS Implementation
        const canvas = document.getElementById('star-canvas');
        const ctx = canvas.getContext('2d');
        let stars = [];
        let mouseX = 0, mouseY = 0;

        // --- Notifications State ---
        let lastWorldChatId = 0;
        let lastRoomMsgSig = '';

        function showToast(title, msg) {
            const container = document.getElementById('toast-container');
            const div = document.createElement('div');
            div.className = 'bg-slate-800/90 border border-white/10 text-white p-3 rounded-xl shadow-2xl backdrop-blur-md transform transition-all duration-300 translate-x-10 opacity-0 pointer-events-auto min-w-[200px] border-l-4 border-l-primary';
            div.innerHTML = `<div class="font-bold text-xs text-primary mb-1">${title}</div><div class="text-sm text-slate-200">${msg}</div>`;
            container.appendChild(div);
            
            // Play sound
            const audio = document.getElementById('notify-sound');
            if(audio) { 
                audio.volume = 0.5; 
                audio.currentTime = 0; 
                audio.play().catch(e => console.log('Audio autoplay blocked')); 
            }

            requestAnimationFrame(() => { div.classList.remove('translate-x-10', 'opacity-0'); });
            setTimeout(() => { 
                div.classList.add('translate-x-10', 'opacity-0'); 
                setTimeout(()=>div.remove(), 300); 
            }, 3000);
        }

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            initStars();
        }

        function initStars() {
            stars = [];
            const starCount = Math.floor((canvas.width * canvas.height) / 4000); // Density
            for (let i = 0; i < starCount; i++) {
                stars.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    radius: Math.random() * 1.5,
                    vx: (Math.random() - 0.5) * 0.5,
                    vy: (Math.random() - 0.5) * 0.5,
                    opacity: Math.random()
                });
            }
        }

        function animateStars() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            stars.forEach(star => {
                star.x += star.vx;
                star.y += star.vy;

                if (star.x < 0) star.x = canvas.width;
                if (star.x > canvas.width) star.x = 0;
                if (star.y < 0) star.y = canvas.height;
                if (star.y > canvas.height) star.y = 0;

                const dx = mouseX - star.x;
                const dy = mouseY - star.y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                const maxDist = 150;

                let alpha = star.opacity;
                let size = star.radius;

                if (dist < maxDist) {
                    const factor = (maxDist - dist) / maxDist;
                    alpha += factor;
                    size += factor * 1.5;
                    star.x -= dx * 0.02 * factor;
                    star.y -= dy * 0.02 * factor;
                }

                ctx.beginPath();
                ctx.arc(star.x, star.y, size, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255, 255, 255, ${Math.min(alpha, 1)})`;
                ctx.fill();
            });

            requestAnimationFrame(animateStars);
        }

        window.addEventListener('resize', resizeCanvas);
        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        // Init
        resizeCanvas();
        animateStars();


        let currentUser = null;
        let currentRoomId = null;
        let createMode = '2p';
        let gameState = null;
        let selectedPiece = null;
        let slimeState = 'normal';

        // --- Slime Engine (Fixed Eyes & Colors) ---
        class SlimeAvatar {
            constructor(mbti) {
                this.colors = this.getTheme(mbti);
            }
            getTheme(mbti) {
                const map = {
                    'violet': ['INTJ','INTP','ENTJ','ENTP'],
                    'green': ['INFJ','INFP','ENFJ','ENFP'],
                    'blue': ['ISTJ','ISFJ','ESTJ','ESFJ'],
                    'yellow': ['ISTP','ISFP','ESTP','ESFP']
                };
                let theme = 'violet';
                for(let k in map) if(map[k].includes(mbti)) theme = k;

                const palettes = {
                    'violet': { body: '#8b5cf6', highlight: '#a78bfa' },
                    'green': { body: '#10b981', highlight: '#34d399' },
                    'blue': { body: '#3b82f6', highlight: '#60a5fa' },
                    'yellow': { body: '#f59e0b', highlight: '#fbbf24' }
                };
                return palettes[theme];
            }

            render(state = 'normal', size = 'full') {
                // Adjust pupil position based on simple logic or state if needed
                const eyeY = 34; const leftX = 22; const rightX = 42;
                let eyes = '', mouth = '';
                const pupilL = `<circle cx="${leftX}" cy="${eyeY}" r="2.5" fill="#1e1b4b" class="eye-pupil" id="eye-l-pupil"/>`;
                const pupilR = `<circle cx="${rightX}" cy="${eyeY}" r="2.5" fill="#1e1b4b" class="eye-pupil" id="eye-r-pupil"/>`;
                const whiteL = `<circle cx="${leftX}" cy="${eyeY}" r="6.5" fill="white"/>`;
                const whiteR = `<circle cx="${rightX}" cy="${eyeY}" r="6.5" fill="white"/>`;

                if (state === 'normal') {
                    eyes = `<g class="eye-blink">${whiteL}${whiteR}${pupilL}${pupilR}</g>`;
                    mouth = `<path d="M28 48 Q32 50 36 48" stroke="#1e1b4b" stroke-width="2" fill="none" opacity="0.6" stroke-linecap="round"/>`;
                } else if (state === 'happy') {
                    eyes = `<path d="M18 34 Q22 28 26 34" stroke="#1e1b4b" stroke-width="2" fill="none" stroke-linecap="round"/><path d="M38 34 Q42 28 46 34" stroke="#1e1b4b" stroke-width="2" fill="none" stroke-linecap="round"/>`;
                    mouth = `<path d="M26 44 Q32 50 38 44" fill="#1e1b4b"/>`;
                } else if (state === 'excited') {
                     eyes = `<circle cx="${leftX}" cy="${eyeY}" r="6" fill="white"/><circle cx="${leftX}" cy="${eyeY}" r="2" fill="#1e1b4b"/><circle cx="${rightX}" cy="${eyeY}" r="6" fill="white"/><circle cx="${rightX}" cy="${eyeY}" r="2" fill="#1e1b4b"/>`;
                     mouth = `<ellipse cx="32" cy="46" rx="4" ry="5" fill="#1e1b4b"/>`;
                } else if (state === 'dizzy') {
                     eyes = `<path d="M19 31 L25 37 M25 31 L19 37" stroke="#1e1b4b" stroke-width="2"/><path d="M39 31 L45 37 M45 31 L39 37" stroke="#1e1b4b" stroke-width="2"/>`;
                     mouth = `<path d="M28 48 Q32 45 36 48" stroke="#1e1b4b" stroke-width="2" fill="none"/>`;
                }

                return `<svg viewBox="0 0 64 64" class="w-full h-full drop-shadow-md overflow-visible"><defs><linearGradient id="g-${this.colors.body}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="${this.colors.highlight}"/><stop offset="100%" stop-color="${this.colors.body}"/></linearGradient></defs><g class="slime-body-anim"><path d="M12 42c0-15 9-28 20-28s20 13 20 28c0 11-8 14-20 14S12 53 12 42Z" fill="url(#g-${this.colors.body})"/><ellipse cx="20" cy="24" rx="5" ry="2.5" fill="#fff" opacity="0.4" transform="rotate(-20 20 24)"/>${eyes}${mouth}</g></svg>`;
            }
        }

        let mySlime = null;

        // --- Core ---
        window.switchAuthTab = function(mode) {
            const bg = document.getElementById('tab-bg');
            const login = document.getElementById('tab-login');
            const reg = document.getElementById('tab-register');
            const form = document.getElementById('auth-form');
            form.dataset.mode = mode;
            if(mode === 'register') {
                bg.style.transform = 'translateX(100%)';
                document.getElementById('mbti-field').classList.remove('hidden');
                document.getElementById('auth-btn').innerText = 'Join Squad ✨';
                login.classList.replace('text-white', 'text-slate-400');
                reg.classList.replace('text-slate-400', 'text-white');
            } else {
                bg.style.transform = 'translateX(0)';
                document.getElementById('mbti-field').classList.add('hidden');
                document.getElementById('auth-btn').innerText = "Let's Go! 🚀";
                reg.classList.replace('text-white', 'text-slate-400');
                login.classList.replace('text-slate-400', 'text-white');
            }
        };

        async function apiCall(ep, d=null) {
            try {
                let opt = {method:d?'POST':'GET', headers:{'Content-Type':'application/x-www-form-urlencoded'}};
                if(d){let p=new URLSearchParams();for(let k in d)p.append(k,d[k]);opt.body=p;}
                
                const response = await fetch(ep, opt);
                let resData;
                const contentType = response.headers.get("content-type");
                if (contentType && contentType.indexOf("application/json") !== -1) {
                    try { resData = await response.json(); } catch(e){}
                }
                if (resData) return resData;
                if (!response.ok) throw new Error('Server Error: ' + response.status);
                return resData;
            } catch(e) { 
                console.error("API Connection Error:", e);
                return {success:false, message: 'Connection Error'};
            }
        }

        async function handleAuth(e) {
            e.preventDefault();
            const mode = e.target.dataset.mode || 'login';
            let data = { action: mode, username: document.getElementById('username').value, password: document.getElementById('password').value };
            if(mode === 'register') data.mbti = document.getElementById('mbti').value;
            
            const btn = document.getElementById('auth-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Loading...';
            btn.disabled = true;
            document.getElementById('auth-error').classList.add('hidden');

            try {
                const res = await apiCall('api/auth.php', data);
                if(res.success) loginSuccess(res.user);
                else { 
                    document.getElementById('auth-error').innerText = res.message || 'เกิดข้อผิดพลาด'; 
                    document.getElementById('auth-error').classList.remove('hidden'); 
                }
            } catch(err) {
                 document.getElementById('auth-error').innerText = 'Connection Failed'; 
                 document.getElementById('auth-error').classList.remove('hidden'); 
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }

        function loginSuccess(u) {
            currentUser = u;
            document.getElementById('login-screen').classList.add('hidden');
            document.getElementById('lobby-screen').classList.remove('hidden');
            document.getElementById('lobby-screen').classList.add('flex');
            document.getElementById('user-display-name').innerText = u.username;
            document.getElementById('user-mbti').innerText = u.mbti;
            
            mySlime = new SlimeAvatar(u.mbti);
            updateSlime('normal');
            
            loadRooms(); setInterval(loadRooms, 3000);
            loadWorldChat(); setInterval(loadWorldChat, 3000);

            document.addEventListener('mousemove', (e) => {
                if(slimeState !== 'normal') return;
                const pupils = document.querySelectorAll('.eye-pupil');
                if(!pupils.length) return;
                const cx = window.innerWidth / 2; const cy = window.innerHeight / 2;
                let dx = (e.clientX - cx) / 60; let dy = (e.clientY - cy) / 60;
                dx = Math.max(-2, Math.min(2, dx)); dy = Math.max(-2, Math.min(2, dy));
                pupils.forEach(p => {
                    const baseX = p.id.includes('r') ? 42 : 22; const baseY = 34;
                    p.setAttribute('cx', baseX + dx); p.setAttribute('cy', baseY + dy);
                });
            });
        }

        function updateSlime(emotion) { if(mySlime) { slimeState=emotion; document.getElementById('user-avatar').innerHTML = mySlime.render(emotion); } }
        function pokeSlime() {
            updateSlime('excited');
            const bubble = document.getElementById('slime-speech');
            bubble.classList.add('bubble-visible');
            setTimeout(() => { bubble.classList.remove('bubble-visible'); updateSlime('normal'); }, 1500);
        }

        // --- Room Logic ---
        function setCreateMode(m) {
            createMode = m;
            document.getElementById('btn-mode-2p').className = m==='2p' ? 'py-2 rounded-xl text-xs font-bold bg-emerald-500 text-white shadow' : 'py-2 rounded-xl text-xs font-bold bg-slate-700/50 text-slate-400 hover:text-white transition';
            document.getElementById('btn-mode-4p').className = m==='4p' ? 'py-2 rounded-xl text-xs font-bold bg-emerald-500 text-white shadow' : 'py-2 rounded-xl text-xs font-bold bg-slate-700/50 text-slate-400 hover:text-white transition';
        }
        function setPrivacy(p) {
            document.getElementById('create-privacy').value = p;
            document.getElementById('btn-priv-pub').className = p==='public' ? 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-primary text-white transition shadow' : 'flex-1 py-1.5 rounded-lg text-xs font-bold text-slate-400 hover:text-white transition';
            document.getElementById('btn-priv-pri').className = p==='private' ? 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-red-500 text-white transition shadow' : 'flex-1 py-1.5 rounded-lg text-xs font-bold text-slate-400 hover:text-white transition';
        }
        function showCreateRoom() { document.getElementById('modal-create').classList.remove('hidden'); setCreateMode('2p'); setPrivacy('public'); }
        
        async function createRoom() {
            let name = document.getElementById('new-room-name').value.trim();
            if(!name) return;
            const privacy = document.getElementById('create-privacy').value;
            if(privacy === 'private') name = '[P] ' + name;
            
            const res = await apiCall('api/rooms.php', {action:'create', name, mode:createMode});
            if(res.success) {
                document.getElementById('modal-create').classList.add('hidden');
                joinRoom(res.roomId);
                if(privacy === 'public') {
                    const msg = `INVITE|${res.roomId}|${name}`;
                    apiCall('api/world_chat.php', {action:'send', message: msg});
                }
            }
        }
        
        async function loadRooms() {
            const res = await apiCall('api/rooms.php?action=list');
            const grid = document.getElementById('room-grid');
            const empty = document.getElementById('room-empty-state');
            if(!res.success) return;
            
            if(res.rooms.length === 0) {
                grid.innerHTML = '';
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');

            grid.innerHTML = res.rooms.map(r => {
                const isFull = r.isFull;
                const max = r.mode==='4p'?4:2;
                let dotColor = 'bg-emerald-500'; let statusText = 'ว่าง';
                if (isFull) { dotColor = 'bg-red-500'; statusText = 'เต็ม'; } 
                else if (r.playerCount > 0) { dotColor = 'bg-yellow-500'; statusText = 'ขาดคน'; }

                return `
                <div onclick="${isFull?'':'joinRoom(\''+r.id+'\')'}" class="glass-card-wow p-3 rounded-2xl relative group cursor-pointer ${isFull ? 'opacity-60 grayscale' : ''}">
                    <div class="flex justify-between items-start mb-2 gap-2">
                         <h4 class="font-bold text-white text-sm truncate flex-1 min-w-0 group-hover:text-primary transition" title="${r.name}">${r.name}</h4>
                         <span class="w-2.5 h-2.5 rounded-full ${dotColor} shadow-[0_0_8px_currentColor] flex-shrink-0 mt-1" title="${statusText}"></span>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-[10px] text-slate-400 bg-slate-900/40 px-2 py-0.5 rounded border border-white/5">${r.mode==='4p'?'👥 2v2':'👤 1v1'}</span>
                        <span class="text-xs font-bold text-slate-200">${r.playerCount}/${max}</span>
                    </div>
                </div>`;
            }).join('');
        }

        async function joinRoom(id) {
            try {
                const res = await apiCall('api/rooms.php', {action:'join', roomId:id});
                if(res.success) {
                    currentRoomId = id;
                    document.getElementById('lobby-screen').classList.add('hidden');
                    document.getElementById('game-screen').classList.remove('hidden');
                    document.getElementById('game-screen').classList.add('flex');
                    updateSlime('excited'); setTimeout(() => updateSlime('normal'), 2000);
                    loadGameState();
                    if(window.gameInterval) clearInterval(window.gameInterval);
                    if(window.chatInterval) clearInterval(window.chatInterval);
                    window.gameInterval = setInterval(loadGameState, 1000);
                    window.chatInterval = setInterval(loadChat, 2000);
                } else {
                    alert(res.message);
                }
            } catch (err) {
                alert("เกิดข้อผิดพลาดในการเข้าห้อง: " + err.message);
            }
        }

        function joinByCode() { joinRoom(document.getElementById('join-code').value.trim()); }

        async function loadGameState() {
            if(!currentRoomId) return;
            const res = await apiCall('api/rooms.php?action=get&roomId='+currentRoomId);
            
            if(!res.success) { 
                if(res.message && res.message.includes('ปิดไปแล้ว')) leaveRoom(); 
                return; 
            }
            
            gameState = res.room;
            document.getElementById('room-title').innerText = gameState.name;

            // Copy ID Logic
            if (currentRoomId.startsWith('custom_')) {
                const idDisplay = document.getElementById('room-id-display');
                const idText = document.getElementById('room-id-text');
                idDisplay.classList.remove('hidden');
                idText.innerText = 'ID: ' + currentRoomId;
                
                window.copyRoomId = () => {
                    const txt = currentRoomId;
                    if(navigator.clipboard) navigator.clipboard.writeText(txt);
                    const icon = idDisplay.querySelector('i');
                    icon.className = 'fas fa-check text-emerald-400';
                    setTimeout(() => icon.className = 'fas fa-copy', 1500);
                };
            } else {
                document.getElementById('room-id-display').classList.add('hidden');
            }
            
            // Render Sidebar Lists
            const renderP = (list, team) => {
                document.getElementById(`team-${team}-list`).innerHTML = list.filter(p=>p.team===team).map(p => {
                    const isMe = p.username === currentUser.username;
                    const addBtn = !isMe ? `<button onclick="sendFriendRequest('${p.username}')" class="ml-auto text-emerald-400 hover:text-white text-[10px] w-5 h-5 flex items-center justify-center rounded hover:bg-white/10" title="เพิ่มเพื่อน"><i class="fas fa-user-plus"></i></button>` : '';
                    return `<div class="flex items-center text-xs bg-slate-900/40 rounded p-1.5 text-slate-300 truncate mb-1">
                        <span class="truncate mr-1 flex-1 min-w-0">${p.username}</span>
                        ${addBtn}
                    </div>`
                }).join('');
            };
            renderP(gameState.players, 'red'); renderP(gameState.players, 'blue');

            const state = gameState.gameState;
            const myTeam = gameState.players.find(p => p.username === currentUser.username)?.team;
            const maxPlayers = (gameState.mode==='4p'?4:2);
            const isFull = gameState.players.length >= maxPlayers;
            
            // --- OVERLAY LOGIC (MODIFIED) ---
            const overlayContainer = document.getElementById('overlay-container');
            const overlayLobby = document.getElementById('overlay-lobby');
            const overlayGameover = document.getElementById('overlay-gameover');

            if (state.status === 'finished') {
                // Game Over
                overlayLobby.classList.add('hidden');
                overlayGameover.classList.remove('hidden');
                document.getElementById('winner-text').innerText = state.winner.toUpperCase() + " WIN!";
                updateSlime(state.winner === myTeam ? 'happy' : 'dizzy');
                
            } else if (state.status === 'playing') {
                // Playing -> Hide All Overlays
                overlayLobby.classList.add('hidden');
                overlayGameover.classList.add('hidden');
                
                // Turn Indicator
                const turnEl = document.getElementById('turn-indicator');
                if(gameState.turn === myTeam) {
                    turnEl.innerHTML = `<span class="text-emerald-400 animate-pulse">ตาคุณ!</span>`;
                    turnEl.classList.add('ring-2', 'ring-emerald-500/50');
                } else {
                    turnEl.innerHTML = `<span class="text-slate-400">ฝ่าย ${gameState.turn}</span>`;
                    turnEl.classList.remove('ring-2', 'ring-emerald-500/50');
                }
            } else {
                // WAITING LOBBY
                overlayLobby.classList.remove('hidden');
                overlayGameover.classList.add('hidden');

                // 1. Render Players in Center
                const pContainer = document.getElementById('lobby-players-display');
                pContainer.innerHTML = gameState.players.map(p => {
                    const tempSlime = new SlimeAvatar(p.mbti || 'INTJ');
                    const isOwner = (p.username === (gameState.createdBy || gameState.created_by));
                    return `
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 mb-2 relative animate-bounce-slight">
                            ${tempSlime.render('normal')}
                            <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-slate-900 bg-${p.team==='red'?'red-500':'blue-500'}"></span>
                        </div>
                        <span class="text-sm font-bold text-white mt-2 px-3 py-1 rounded-full bg-slate-800/80 border border-white/10 backdrop-blur-md z-10 relative shadow-lg max-w-[120px] truncate">
                            ${p.username} ${isOwner ? '<span class="text-amber-400 ml-1">👑</span>' : ''}
                        </span>
                    </div>`;
                }).join('');

                // 2. Logic: Full vs Not Full
                const btnStart = document.getElementById('btn-start-game');
                const msgWait = document.getElementById('lobby-waiting-msg');
                const msgWaitHost = document.getElementById('msg-wait-host');
                const lobbyStatus = document.getElementById('lobby-status-text');

                if (!isFull) {
                    // Not Full
                    lobbyStatus.innerText = "Waiting Lobby";
                    msgWait.classList.remove('hidden');
                    document.getElementById('lobby-count').innerText = `${gameState.players.length}/${maxPlayers}`;
                    btnStart.classList.add('hidden');
                    msgWaitHost.classList.add('hidden');
                    document.getElementById('turn-indicator').innerHTML = 'รอผู้เล่น...';
                } else {
                    // Full
                    lobbyStatus.innerText = "Ready to Rumble!";
                    msgWait.classList.add('hidden');
                    
                    const ownerName = gameState.createdBy || gameState.created_by;
                    const isOwner = (currentUser.username === ownerName);

                    if (isOwner) {
                        btnStart.classList.remove('hidden');
                        msgWaitHost.classList.add('hidden');
                        document.getElementById('turn-indicator').innerHTML = 'รอเริ่มเกม...';
                    } else {
                        btnStart.classList.add('hidden');
                        msgWaitHost.classList.remove('hidden');
                        document.getElementById('turn-indicator').innerHTML = 'รอหัวหน้าห้อง...';
                    }
                }
            }

            renderBoard(state.board, myTeam, gameState.turn, state.continuation);
        }

        async function startGame() { await apiCall('api/game.php', {action:'start', roomId:currentRoomId}); }
        // For 'Play Again', we treat it as reset request (Host usually presses it)
        async function requestReset() { 
            // In this flow, we can just start a new game directly if we are owner, or request reset
            await apiCall('api/game.php', {action:'reset_request', roomId:currentRoomId}); 
            // Also Auto-Accept for simplicity in this flow if supported, but standard flow needs accept.
            // For now, let's trigger start if finished to restart immediately if logic allows, 
            // otherwise the backend reset logic will change status to waiting.
            await apiCall('api/game.php', {action:'reset_reply', roomId:currentRoomId, accept:'true'}); 
        }
        
        async function leaveRoom() {
            clearInterval(window.gameInterval); clearInterval(window.chatInterval);
            await apiCall('api/rooms.php', {action:'leave', roomId:currentRoomId});
            currentRoomId = null;
            document.getElementById('game-screen').classList.add('hidden');
            document.getElementById('lobby-screen').classList.remove('hidden');
            updateSlime('normal');
        }

        function renderBoard(board, myTeam, turn, continuation) {
            const el = document.getElementById('board');
            el.innerHTML = '';

            // --- Continuation Logic (Forced Jump) ---
            if (continuation && turn === myTeam) {
                // Auto select the forced piece if not selected or wrong piece selected
                if (!selectedPiece || selectedPiece.r !== continuation.r || selectedPiece.c !== continuation.c) {
                    selectedPiece = { r: continuation.r, c: continuation.c, val: board[continuation.r][continuation.c] };
                }
            } else if (turn !== myTeam) {
                selectedPiece = null;
            }

            // --- FLIP LOGIC: If I am Blue, flip the rendering loops ---
            const isFlipped = (myTeam === 'blue');
            const rows = isFlipped ? [7,6,5,4,3,2,1,0] : [0,1,2,3,4,5,6,7];
            const cols = isFlipped ? [7,6,5,4,3,2,1,0] : [0,1,2,3,4,5,6,7];

            rows.forEach(r => {
                cols.forEach(c => {
                    const cell = board[r][c];
                    const isDark = (r+c)%2 === 1;
                    const div = document.createElement('div');
                    div.className = `relative w-full h-full flex items-center justify-center ${isDark ? 'bg-slate-700/50' : 'bg-white/5'}`;
                    
                    // --- ENHANCED VALID DOT LOGIC ---
                    if (selectedPiece && cell === 0 && isDark && turn === myTeam) {
                        const dr = r - selectedPiece.r;
                        const dc = c - selectedPiece.c;
                        const absDr = Math.abs(dr);
                        const absDc = Math.abs(dc);
                        const val = selectedPiece.val;
                        const isKing = (val === 3 || val === 4);
                        const isRed = (val === 1 || val === 3);

                        // Basic Diagonal Check
                        if (absDr === absDc && absDr > 0) {
                            let isValid = false;
                            
                            // 1. Simulate Path to check for obstacles/enemies
                            let stepR = dr > 0 ? 1 : -1;
                            let stepC = dc > 0 ? 1 : -1;
                            let checkR = selectedPiece.r + stepR;
                            let checkC = selectedPiece.c + stepC;
                            let enemyCount = 0;
                            let friendCount = 0;
                            
                            while (checkR !== r) {
                                const v = board[checkR][checkC];
                                if (v !== 0) {
                                    // Check alignment (Red vs Blue)
                                    const pRed = (v === 1 || v === 3);
                                    if (pRed === isRed) friendCount++;
                                    else enemyCount++;
                                }
                                checkR += stepR;
                                checkC += stepC;
                            }

                            // Rules
                            if (friendCount === 0) {
                                if (isKing) {
                                    // King Logic
                                    if (continuation) {
                                        // Must capture (at least 1 enemy)
                                        if (enemyCount > 0) isValid = true; 
                                    } else {
                                        // Move or Capture
                                        isValid = true;
                                    }
                                } else {
                                    // Pawn Logic
                                    if (continuation) {
                                        // Must capture (Dist 2, 1 enemy)
                                        if (absDr === 2 && enemyCount === 1) isValid = true;
                                    } else {
                                        // Move (Dist 1, Forward) or Capture (Dist 2, 1 enemy)
                                        const forward = isRed ? -1 : 1;
                                        // Move
                                        if (absDr === 1 && enemyCount === 0 && dr === forward) isValid = true;
                                        // Capture (Allow backward capture)
                                        if (absDr === 2 && enemyCount === 1) isValid = true; 
                                    }
                                }
                            }

                            if (isValid) {
                                div.innerHTML = `<div class="valid-dot"></div>`;
                                div.style.cursor = 'pointer';
                                // Add class to identify valid move easily in the main handler
                                div.classList.add('valid-move-target');
                            }
                        }
                    }

                    if(cell !== 0) {
                        const isRed = cell===1||cell===3, isKing=cell===3||cell===4;
                        const piece = document.createElement('div');
                        piece.className = `piece-jelly w-[80%] h-[80%] ${isRed?'piece-red':'piece-blue'} ${isKing?'king':''}`;
                        
                        // Highlight selected
                        if(selectedPiece && selectedPiece.r===r && selectedPiece.c===c) {
                            piece.classList.add('ring-2', 'ring-white');
                        }

                        // Special Highlight for Forced Jump
                        if (continuation && continuation.r === r && continuation.c === c) {
                            piece.classList.add('highlight-must-jump');
                        }
                        
                        div.appendChild(piece);
                    }

                    div.onclick = () => {
                         if (gameState.gameState.status !== 'playing') return;
                         // Prevent click if not my turn
                         if(!myTeam || turn !== myTeam) return;
                         
                         // If Forced Continuation is active, prevent clicking other pieces
                         if (continuation) {
                             if (r !== continuation.r || c !== continuation.c) {
                                 // If clicking on a valid empty spot (dot), let it pass to move logic
                                 if (cell !== 0) return; // Cannot select other pieces
                             }
                         }
                         
                         if(cell !== 0) {
                             // Select piece logic
                             const isMine = myTeam==='red'?(cell===1||cell===3):(cell===2||cell===4);
                             if(isMine) { 
                                 selectedPiece = {r,c,val:cell}; 
                                 renderBoard(board,myTeam,turn, continuation); 
                             }
                         } else if(selectedPiece) {
                             // Attempt Move logic
                             // Check if it was marked as a valid target in the loop above
                             if (div.classList.contains('valid-move-target') || div.innerHTML.includes('valid-dot')) {
                                 apiCall('api/game.php', {action:'move', roomId:currentRoomId, fromRow:selectedPiece.r, fromCol:selectedPiece.c, toRow:r, toCol:c})
                                 .then(res => { 
                                     if(res.success) { 
                                         // Update continuation info from response immediately for smooth UX
                                         if (!res.continuation) selectedPiece = null;
                                         updateSlime('excited'); 
                                         setTimeout(()=>updateSlime('normal'),1000); 
                                         loadGameState(); 
                                     } else {
                                         console.log(res.message);
                                     }
                                 });
                             }
                         }
                    }
                    el.appendChild(div);
                });
            });
        }

        async function loadWorldChat() {
            const res = await apiCall('api/world_chat.php?action=get');
            if(res.success) {
                const renderMsg = (m) => {
                    if (m.text.startsWith('INVITE|')) {
                        const parts = m.text.split('|');
                        if (parts.length >= 3) {
                            return `
                            <div class="mb-1">
                                <span class="font-bold text-fuchsia-300">${m.user}:</span>
                                <div class="invite-card">
                                    <div class="text-[10px] text-emerald-300 font-bold mb-1">ชวนเล่นหมากฮอส!</div>
                                    <div class="text-xs text-white mb-2">ห้อง: ${parts[2]}</div>
                                    <button onclick="joinRoom('${parts[1]}')" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-bold py-1.5 rounded-lg transition shadow">
                                        เข้าร่วมทันที <i class="fas fa-sign-in-alt ml-1"></i>
                                    </button>
                                </div>
                            </div>`;
                        }
                    }
                    return `<div class="mb-1 truncate"><span class="font-bold text-fuchsia-300">${m.user}:</span> <span class="text-slate-300">${m.text}</span></div>`;
                };

                const html = res.messages.map(renderMsg).join('');
                document.getElementById('world-chat-messages').innerHTML = html;
                document.getElementById('mobile-world-chat-messages').innerHTML = html;

                // --- NOTIFICATION LOGIC (WORLD CHAT) ---
                if (res.messages.length > 0) {
                    const latest = res.messages[res.messages.length - 1]; 
                    
                    if (latest.id > lastWorldChatId) {
                        if (lastWorldChatId !== 0 && latest.user !== currentUser.username) {
                            showToast('💬 World Chat', `${latest.user}: ${latest.text}`);
                        }
                        lastWorldChatId = latest.id;
                    }
                }
            }
        }
        async function sendWorldChat(e, isMobile) { 
            e.preventDefault(); 
            const id = isMobile ? 'mobile-world-chat-input' : 'world-chat-input';
            const i = document.getElementById(id); 
            if(i.value) await apiCall('api/world_chat.php', {action:'send', message:i.value}); 
            i.value=''; loadWorldChat(); 
        }
        function toggleMobileChat(show) { document.getElementById('mobile-chat-modal').classList.toggle('hidden', !show); }
        
        async function loadChat() {
            if(!currentRoomId) return;
            const res = await apiCall('api/chat.php?action=get&roomId='+currentRoomId);
            if(res.success) {
                const el = document.getElementById('chat-messages');
                el.innerHTML = res.messages.map(m => `
                    <div class="bg-black/20 rounded px-2 py-0.5 mb-1 border-l-2 ${m.team==='red'?'border-red-400':'border-blue-400'} break-words">
                        <span class="font-bold ${m.team==='red'?'text-red-300':'text-blue-300'}">${m.user}:</span> ${m.text}
                    </div>`).join('');
                el.scrollTop = el.scrollHeight;

                // --- NOTIFICATION LOGIC (ROOM CHAT) ---
                if (res.messages.length > 0) {
                    const latest = res.messages[res.messages.length - 1];
                    const sig = latest.time + latest.user + latest.text;
                    
                    if (sig !== lastRoomMsgSig) {
                        if (lastRoomMsgSig !== '' && latest.user !== currentUser.username) {
                            showToast('📢 Room Chat', `${latest.user}: ${latest.text}`);
                        }
                        lastRoomMsgSig = sig;
                    }
                }
            }
        }
        async function sendChat(e) { e.preventDefault(); const i = document.getElementById('chat-input'); if(i.value) await apiCall('api/chat.php', {action:'send', roomId:currentRoomId, message:i.value}); i.value=''; loadChat(); }
        
        function toggleFriendsPanel(s) { 
            const panel = document.getElementById('friends-panel');
            const isHidden = panel.classList.contains('hidden');
            const show = s !== undefined ? s : isHidden; // Toggle if undefined

            panel.classList.toggle('hidden', !show); 
            
            if(show) {
                loadFriends(); 
            } else {
                // Closing panel: Stop DM Polling
                if(dmInterval) clearInterval(dmInterval);
                dmUser = null;
            }
        }
        
        async function loadFriends() {
             const req = await apiCall('api/friends.php?action=requests');
             if(req.success) {
                 const list = document.getElementById('friend-requests-list');
                 list.innerHTML = req.requests.map(r => `
                    <div class="bg-indigo-500/20 p-2 rounded-lg flex justify-between items-center animate-pulse-glow">
                        <span class="text-xs text-indigo-200"><i class="fas fa-user-plus mr-1"></i> ${r.from}</span>
                        <button onclick="acceptFriend(${r.id})" class="bg-indigo-500 text-white px-2 py-0.5 rounded text-[10px] hover:bg-indigo-400">รับ</button>
                    </div>`).join('');
                 list.classList.toggle('hidden', req.requests.length === 0);
                 document.getElementById('friend-req-badge').classList.toggle('hidden', req.requests.length === 0);
             }
             const res = await apiCall('api/friends.php?action=list');
             if(res.success) document.getElementById('friends-list').innerHTML = res.friends.map(f => `
                <div class="bg-slate-800/50 p-2 rounded-lg flex justify-between items-center cursor-pointer hover:bg-slate-700 transition" onclick="openDM('${f.username}')">
                    <span class="text-xs font-bold text-white">${f.username}</span>
                </div>`).join('');
        }
        
        async function acceptFriend(id) {
            const res = await apiCall('api/friends.php', {action:'accept', id:id});
            if(res.success) loadFriends(); else alert(res.message);
        }

        let dmUser = null;
        let dmInterval = null;
        let lastDMId = 0;

        async function openDM(u) { 
            dmUser = u; 
            document.getElementById('dm-with').innerText = u; 
            
            lastDMId = 0; 
            document.getElementById('dm-messages').innerHTML = '<div class="text-center text-slate-500 mt-4 text-xs">Loading...</div>';
            
            await loadDM(); // Await first load
            
            if(dmInterval) clearInterval(dmInterval);
            dmInterval = setInterval(loadDM, 1000); // Poll every 1s
        }

        async function loadDM() {
            if(!dmUser) return;
            // Add Cache Buster
            const res = await apiCall('api/dm.php?action=get&with='+dmUser + '&_=' + Date.now());
            if(res.success) {
                const el = document.getElementById('dm-messages');
                
                const newHTML = res.messages.map(m => {
                    const me = m.from===currentUser.username;
                    return `<div class="flex ${me?'justify-end':'justify-start'}"><div class="px-3 py-1.5 rounded-lg text-xs max-w-[80%] break-words ${me?'bg-fuchsia-600 text-white':'bg-slate-700 text-slate-200'}">${m.text}</div></div>`;
                }).join('');

                // Only update if changed to prevent flicker
                if (el.innerHTML !== newHTML) {
                    const isNearBottom = el.scrollHeight - el.scrollTop - el.clientHeight < 50;
                    el.innerHTML = newHTML;
                    if (isNearBottom) el.scrollTop = el.scrollHeight;
                }

                // --- NOTIFICATION LOGIC (DM) ---
                if (res.messages.length > 0) {
                    const latest = res.messages[res.messages.length - 1];
                    if (latest.id > lastDMId) {
                        if (lastDMId !== 0 && latest.from !== currentUser.username) {
                            showToast('📩 ' + latest.from, latest.text);
                        }
                        lastDMId = latest.id;
                    }
                }
            }
        }
        async function sendDM(e) { e.preventDefault(); const i=document.getElementById('dm-input'); if(i.value && dmUser) await apiCall('api/dm.php', {action:'send', to:dmUser, message:i.value}); i.value=''; loadDM(); }
        
        async function sendFriendRequest(target) { 
            let t = target;
            if(!t) {
                const inp = document.getElementById('add-friend-input');
                if(inp) t = inp.value;
            }
            if(t) {
                const res = await apiCall('api/friends.php', {action:'send_request', to:t});
                alert(res.message);
                const inp = document.getElementById('add-friend-input');
                if(inp && !target) inp.value = '';
            }
        }
        
        async function logout() { await apiCall('api/auth.php', {action:'logout'}); location.reload(); }

        window.addEventListener('DOMContentLoaded', async () => {
            const check = await apiCall('api/auth.php?action=check');
            if(check.success) loginSuccess(check.user);
        });

    </script>
</body>
</html>