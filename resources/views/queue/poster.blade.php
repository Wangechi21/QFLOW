<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QFlow — QR Poster</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 20px;
            font-family: 'DM Sans', sans-serif;
        }
        .controls {
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
        }
        .input-group {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            border: 1.5px solid #D3D8E8;
            border-radius: 10px;
            padding: 8px 14px;
        }
        .input-group label {
            font-size: 13px;
            font-weight: 500;
            color: #6B7A99;
        }
        .input-group input {
            border: none;
            outline: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #1A2540;
            width: 200px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background: #185FA5; color: white; }
        .btn-outline { background: white; color: #0C2340; border: 1.5px solid #D3D8E8; }
        @media print {
            .controls { display: none !important; }
            body { background: white; padding: 0; }
            .poster { box-shadow: none !important; border-radius: 0 !important; width: 100% !important; max-width: 100% !important; }
            @page { size: A4 portrait; margin: 8mm; }
        }
        .poster {
            width: 420px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 40px rgba(12,35,64,0.15);
            overflow: hidden;
        }
        .poster-header {
            background: #0C2340;
            padding: 36px 32px 32px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .poster-header::before {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: rgba(55,138,221,0.14);
        }
        .poster-header::after {
            content: '';
            position: absolute;
            bottom: -50px; left: 20%;
            width: 150px; height: 150px;
            border-radius: 50%;
            background: rgba(55,138,221,0.09);
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: rgba(133,183,235,0.2);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .logo-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: white;
            letter-spacing: -0.5px;
        }
        .logo-name span { color: #85B7EB; }
        .tagline { position: relative; z-index: 1; }
        .tagline h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        .tagline p { font-size: 14px; color: #85B7EB; line-height: 1.5; }
        .qr-section {
            padding: 28px 32px;
            text-align: center;
            background: white;
        }
        .qr-label {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #6B7A99;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 16px;
        }
        .qr-frame {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            border: 3px solid #0C2340;
            border-radius: 16px;
            margin-bottom: 16px;
            background: white;
            min-width: 228px;
            min-height: 228px;
        }
        #qr-placeholder {
            font-size: 13px;
            color: #6B7A99;
            line-height: 1.5;
            padding: 20px;
        }
        #qrcode canvas, #qrcode img {
            border-radius: 4px;
        }
        .qr-url {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #185FA5;
            background: #E6F1FB;
            border-radius: 99px;
            padding: 7px 18px;
            display: inline-block;
            margin-bottom: 4px;
            word-break: break-all;
        }
        .steps {
            padding: 0 32px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .step { display: flex; align-items: flex-start; gap: 12px; }
        .step-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: #0C2340;
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .step-text strong {
            font-size: 14px;
            font-weight: 600;
            color: #0C2340;
            display: block;
            margin-bottom: 2px;
        }
        .step-text span { font-size: 12px; color: #6B7A99; line-height: 1.4; }
        .no-phone {
            margin: 0 32px 20px;
            padding: 12px 16px;
            background: #E6F1FB;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .no-phone span:first-child { font-size: 20px; }
        .no-phone span:last-child { font-size: 12px; color: #0C2340; line-height: 1.5; }
        .poster-footer {
            background: #0C2340;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .footer-left { font-size: 11px; color: rgba(255,255,255,0.45); line-height: 1.5; }
        .ai-badge {
            background: rgba(55,138,221,0.25);
            border-radius: 99px;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 600;
            color: #85B7EB;
        }
    </style>
</head>
<body>

    <div class="controls">
        <div class="input-group">
            <label>URL or IP:</label>
            <input type="text" id="url-input"
                   placeholder="192.168.1.5 or https://yourapp.com"
                   oninput="updateQR()">
        </div>
        <div class="input-group">
            <label>Port:</label>
            <input type="text" id="port-input" value="8000"
                   oninput="updateQR()" style="width:60px;">
        </div>
        <button class="btn btn-primary" onclick="updateQR()">⚡ Generate QR</button>
        <button class="btn btn-outline" onclick="window.print()">🖨️ Print poster</button>
    </div>

    <div class="poster">
        <div class="poster-header">
            <div class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" width="24" height="24">
                        <circle cx="10" cy="10" r="7" stroke="#85B7EB" stroke-width="2.5"/>
                        <line x1="15" y1="15" x2="21" y2="21" stroke="#378ADD" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="17" y1="19" x2="21" y2="19" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="19" y1="17" x2="19" y2="21" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="logo-name">Q<span>Flow</span></span>
            </div>
            <div class="tagline">
                <h1>No more<br>standing in line</h1>
                <p>Scan to join the queue from your phone<br>AI tracks your position automatically</p>
            </div>
        </div>

        <div class="qr-section">
            <div class="qr-label">Scan with your phone camera</div>
            <div class="qr-frame">
                <div id="qrcode">
                    <div id="qr-placeholder">Enter your IP or URL<br>above and click Generate</div>
                </div>
            </div>
            <div class="qr-url" id="qr-url-display">—</div>
        </div>

        <div class="steps">
            <div class="step">
                <div class="step-num">1</div>
                <div class="step-text">
                    <strong>Scan the QR code</strong>
                    <span>Opens on any phone — no app needed</span>
                </div>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <div class="step-text">
                    <strong>Select service and fill details</strong>
                    <span>Takes less than 30 seconds</span>
                </div>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <div class="step-text">
                    <strong>Sit down and relax</strong>
                    <span>AI monitors your position — notified when it is your turn</span>
                </div>
            </div>
        </div>

        <div class="no-phone">
            <span>🖐️</span>
            <span><strong>No smartphone?</strong> Ask staff at the reception desk to register you.</span>
        </div>

        <div class="poster-footer">
            <div class="footer-left">Powered by QFlow<br>Smart Queue Management</div>
            <div class="ai-badge">⚡ AI-powered</div>
        </div>
    </div>

    <script>
    let qrInstance = null;

    function updateQR() {
        const raw  = document.getElementById('url-input').value.trim();
        const port = document.getElementById('port-input').value.trim() || '8000';

        if (!raw) return;

        // Build full URL
        let url = '';
        if (raw.startsWith('http://') || raw.startsWith('https://')) {
            url = raw; // already a full URL
        } else {
            url = 'http://' + raw + ':' + port + '/join';
        }

        document.getElementById('qr-url-display').textContent = url;

        // Clear previous QR
        const container = document.getElementById('qrcode');
        container.innerHTML = '';

        // Generate new QR using qrcodejs (works offline)
        qrInstance = new QRCode(container, {
            text:           url,
            width:          200,
            height:         200,
            colorDark:      '#0C2340',
            colorLight:     '#ffffff',
            correctLevel:   QRCode.CorrectLevel.H
        });
    }

    // Auto-detect if URL already typed
    document.getElementById('url-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') updateQR();
    });
    </script>
</body>
</html>