<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #EAF4FB;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Space Grotesk', sans-serif;
        }
        .splash {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            animation: fade-in 0.8s ease forwards;
        }
        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 16px;
        }
        .logo-icon {
            width: 100px;
            height: 100px;
            animation: pop-in 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        .logo-text-wrap {
            display: flex;
            flex-direction: column;
        }
        .logo-name {
            font-size: 72px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -2px;
        }
        .logo-name .q { color: #0C2340; }
        .logo-name .flow { color: #378ADD; }
        .logo-tagline {
            font-size: 16px;
            font-weight: 500;
            color: #378ADD;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            margin-top: 6px;
        }
        .progress-wrap {
            width: 200px;
            height: 3px;
            background: rgba(55,138,221,0.2);
            border-radius: 99px;
            margin-top: 40px;
            overflow: hidden;
        }
        .progress-bar {
            height: 100%;
            width: 0%;
            background: #378ADD;
            border-radius: 99px;
            animation: progress 2.8s ease forwards;
        }
        @keyframes fade-in {
            from { opacity: 0; transform: scale(0.96); }
            to   { opacity: 1; transform: scale(1); }
        }
        @keyframes pop-in {
            0%   { transform: scale(0.5); opacity: 0; }
            70%  { transform: scale(1.08); }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes progress {
            from { width: 0%; }
            to   { width: 100%; }
        }
        @keyframes fade-out {
            from { opacity: 1; }
            to   { opacity: 0; }
        }
        .fade-out {
            animation: fade-out 0.5s ease forwards;
        }
    </style>
</head>
<body>
    <div class="splash" id="splash">
        <div class="logo-wrap">
            <svg class="logo-icon" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="36" stroke="#1A5FA8" stroke-width="12"/>
                <line x1="76" y1="76" x2="108" y2="108" stroke="#378ADD" stroke-width="12" stroke-linecap="round"/>
                <line x1="62" y1="95" x2="88" y2="95" stroke="#85B7EB" stroke-width="5" stroke-linecap="round"/>
                <line x1="68" y1="107" x2="88" y2="107" stroke="#85B7EB" stroke-width="5" stroke-linecap="round"/>
                <polyline points="80,101 90,101 85,96" fill="none" stroke="#378ADD" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="logo-text-wrap">
                <div class="logo-name">
                    <span class="q">Q</span><span class="flow">Flow</span>
                </div>
                <div class="logo-tagline">Smart Queue. Zero Wait.</div>
            </div>
        </div>
        <div class="progress-wrap">
            <div class="progress-bar"></div>
        </div>
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('splash').classList.add('fade-out');
            setTimeout(function() {
                window.location.href = '/join';
            }, 500);
        }, 3000);
    </script>
</body>
</html>