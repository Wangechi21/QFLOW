{{-- Place at: resources/views/queue/join.blade.php --}}

@extends('layouts.app')
@section('title', 'Join the Queue')

@push('styles')
<style>
.join-page {
    min-height: 100vh;
    background: var(--q-off);
    display: flex;
    flex-direction: column;
}

/* ── Header ── */
.join-header {
    background: var(--q-navy);
    padding: 20px 24px 28px;
    position: relative;
    overflow: hidden;
}
.join-header::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(55,138,221,0.12);
    pointer-events: none;
}
.join-header::after {
    content: '';
    position: absolute;
    bottom: -60px; left: 30%;
    width: 150px; height: 150px;
    border-radius: 50%;
    background: rgba(55,138,221,0.08);
    pointer-events: none;
}
.join-header .logo-text { color: white; }
.join-header .logo-text span { color: var(--q-light); }
.join-header-text {
    margin-top: 20px;
    position: relative;
    z-index: 1;
}
.join-header-text h1 {
    font-size: 26px;
    font-weight: 700;
    color: white;
    line-height: 1.2;
    margin-bottom: 6px;
}
.join-header-text p {
    font-size: 14px;
    color: var(--q-light);
    opacity: 0.9;
}

/* ── Stats Strip ── */
.queue-strip {
    background: var(--q-blue);
    padding: 12px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.strip-item { text-align: center; }
.strip-num {
    font-family: var(--font-head);
    font-size: 22px;
    font-weight: 700;
    color: white;
    line-height: 1;
}
.strip-label {
    font-size: 10px;
    color: rgba(255,255,255,0.7);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-top: 3px;
}
.strip-divider {
    width: 1px;
    height: 34px;
    background: rgba(255,255,255,0.2);
}

/* ── Body ── */
.join-body {
    flex: 1;
    padding: 24px 20px 48px;
    max-width: 480px;
    margin: 0 auto;
    width: 100%;
}

/* ── AI badge ── */
.ai-row {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    gap: 8px;
}
</style>
@endpush

@section('content')
<div class="join-page">

    {{-- Header --}}
    <div class="join-header">
        <a href="/" class="qflow-logo">
            <div class="logo-mark">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="10" cy="10" r="7" stroke="#85B7EB" stroke-width="2.5"/>
                    <line x1="15" y1="15" x2="21" y2="21" stroke="#378ADD" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="17" y1="19" x2="21" y2="19" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                    <line x1="19" y1="17" x2="19" y2="21" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <span class="logo-text">Q<span>Flow</span></span>
        </a>
        <div class="join-header-text">
            <h1>Skip the wait.<br>Join smart.</h1>
            <p>AI-powered queue — get your ticket in 30 seconds</p>
        </div>
    </div>

    {{-- Live stats strip --}}
    <div class="queue-strip">
        <div class="strip-item">
            <div class="strip-num" id="strip-waiting">{{ $stats['total_waiting'] }}</div>
            <div class="strip-label">Waiting</div>
        </div>
        <div class="strip-divider"></div>
        <div class="strip-item">
            <div class="strip-num" id="strip-wait">{{ $stats['estimated_wait'] }}</div>
            <div class="strip-label">Est. wait (mins)</div>
        </div>
        <div class="strip-divider"></div>
        <div class="strip-item">
            <div class="strip-num" id="strip-serving">{{ $stats['now_serving'] }}</div>
            <div class="strip-label">Now serving</div>
        </div>
    </div>

    {{-- Form body --}}
    <div class="join-body">

        {{-- AI badge --}}
        <div class="ai-row">
            <span class="ai-badge">⚡ AI-powered queue</span>
            <span style="font-size:12px;color:var(--q-muted);">Priority auto-detected</span>
        </div>

        {{-- Step dots --}}
        <div class="step-dots" style="margin-bottom:24px;">
            <div class="step-dot active" id="dot-1"></div>
            <div class="step-dot" id="dot-2"></div>
            <div class="step-dot" id="dot-3"></div>
        </div>

        {{-- STEP 1: Language + Service --}}
        <div class="form-step active" id="step-1">
            <div class="section-title">What do you need help with?</div>

            <div class="form-group">
                <label class="form-label">Preferred language / Lugha</label>
                <div class="lang-toggle">
                    <button type="button" class="lang-btn active" onclick="setLang('en',this)">🇬🇧 English</button>
                    <button type="button" class="lang-btn" onclick="setLang('sw',this)">🇰🇪 Kiswahili</button>
                </div>
                <input type="hidden" id="language-input" value="en">
            </div>

            <div class="form-group">
                <label class="form-label" id="label-service">Service type</label>
                <div class="service-grid">
                    <div class="service-option" onclick="selectService('general',this)">
                        <span class="service-icon">📋</span>
                        <div class="service-label">General enquiry</div>
                    </div>
                    <div class="service-option" onclick="selectService('billing',this)">
                        <span class="service-icon">💳</span>
                        <div class="service-label">Billing / Payment</div>
                    </div>
                    <div class="service-option" onclick="selectService('priority',this)">
                        <span class="service-icon">👴</span>
                        <div class="service-label">Elderly / Priority</div>
                    </div>
                    <div class="service-option" onclick="selectService('disability',this)">
                        <span class="service-icon">♿</span>
                        <div class="service-label">Disability assist</div>
                    </div>
                    <div class="service-option" onclick="selectService('inquiry',this)">
                        <span class="service-icon">❓</span>
                        <div class="service-label">Information</div>
                    </div>
                    <div class="service-option" style="border-color:#FECACA;background:#FFF5F5;" onclick="selectService('urgent',this)">
                        <span class="service-icon">🚨</span>
                        <div class="service-label" style="color:#DC2626;">Urgent</div>
                    </div>
                </div>
                <input type="hidden" id="service-type-input" value="">
            </div>

            <button class="btn btn-primary btn-large btn-full" onclick="goToStep(2)" id="step1-next" disabled>
                Continue →
            </button>
        </div>

        {{-- STEP 2: Personal details --}}
        <div class="form-step" id="step-2">
            <div class="section-title" id="label-yourdetails">Your details</div>

            <div class="form-group">
                <label class="form-label" id="label-name">Full name</label>
                <input type="text" class="form-input" id="input-name"
                    placeholder="e.g. Mary Wanjiku" maxlength="100"
                    oninput="checkStep2()">
            </div>

            <div class="form-group">
                <label class="form-label" id="label-phone">Phone number</label>
                <input type="tel" class="form-input" id="input-phone"
                    placeholder="+254 7XX XXX XXX" maxlength="20"
                    oninput="checkStep2()">
                <div class="form-hint" id="phone-hint">We'll notify you when your turn is near</div>
            </div>

            <div class="form-group">
                <label class="form-label" id="label-details">Briefly describe what you need</label>
                <textarea class="form-textarea" id="input-details"
                    placeholder="e.g. I need to pay my electricity bill..."
                    maxlength="300" oninput="checkStep2()"></textarea>
                <div class="form-hint" id="details-hint">Helps our AI prioritise your request</div>
            </div>

            <div style="display:flex;gap:10px;">
                <button class="btn btn-outline" onclick="goToStep(1)" style="flex:1">← Back</button>
                <button class="btn btn-primary btn-large" onclick="goToStep(3)" id="step2-next" disabled style="flex:2">Review →</button>
            </div>
        </div>

        {{-- STEP 3: Review + Submit --}}
        <div class="form-step" id="step-3">
            <div class="section-title">Review your details</div>

            <div class="card" style="margin-bottom:16px;">
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:var(--q-muted);text-transform:uppercase;letter-spacing:0.05em;">Service</span>
                        <span id="review-service" style="font-weight:600;text-transform:capitalize;color:var(--q-navy);"></span>
                    </div>
                    <div class="divider" style="margin:0;"></div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:var(--q-muted);text-transform:uppercase;letter-spacing:0.05em;">Name</span>
                        <span id="review-name" style="font-weight:600;color:var(--q-navy);"></span>
                    </div>
                    <div class="divider" style="margin:0;"></div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:var(--q-muted);text-transform:uppercase;letter-spacing:0.05em;">Phone</span>
                        <span id="review-phone" style="font-weight:600;color:var(--q-navy);"></span>
                    </div>
                    <div class="divider" style="margin:0;"></div>
                    <div>
                        <span style="font-size:12px;color:var(--q-muted);text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:6px;">Request</span>
                        <span id="review-details" style="font-size:14px;color:var(--q-navy);line-height:1.5;"></span>
                    </div>
                </div>
            </div>

            {{-- Privacy note --}}
            <div class="alert alert-info" style="margin-bottom:20px;">
                <span>🔒</span>
                <span id="privacy-text">Your information is only used to manage your queue position. We do not share your data.</span>
            </div>

            <div style="display:flex;gap:10px;">
                <button class="btn btn-outline" onclick="goToStep(2)" style="flex:1">← Edit</button>
                <button class="btn btn-primary btn-large" onclick="submitJoin()" id="submit-btn" style="flex:2">
                    Join Queue ✓
                </button>
            </div>
        </div>

        {{-- STEP 4: Success --}}
        <div class="form-step" id="step-4">

            <div class="ticket-card" style="margin-bottom:20px;">
                <div class="ticket-label" id="ticket-label-text">Your ticket number</div>
                <div class="ticket-number" id="confirm-ticket-number">—</div>
                <div class="ticket-position" id="confirm-position">You are #— in the queue</div>
                <div class="ticket-wait" id="confirm-wait">Estimated wait: — minutes</div>
            </div>

            <div style="text-align:center;margin-bottom:20px;">
                <div class="pulse-wrap" style="display:inline-flex;align-items:center;justify-content:center;">
                    <div class="pulse-ring"></div>
                    <div class="pulse-ring pulse-ring-2"></div>
                    <div class="pulse-core">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 6L9 17l-5-5" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div style="margin-top:14px;font-size:16px;font-weight:600;color:var(--q-navy);" id="success-headline">
                    You're in the queue!
                </div>
                <div style="font-size:13px;color:var(--q-muted);margin-top:4px;" id="success-subtext">
                    We'll notify you when your turn is near
                </div>
            </div>

            {{-- What happens next --}}
            <div class="card" style="margin-bottom:20px;">
                <div style="font-size:13px;font-weight:600;color:var(--q-navy);margin-bottom:14px;" id="next-steps-label">What happens next</div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    @foreach([
                        ['1', 'Sit down and relax — this page updates live'],
                        ['2', "You'll be notified when your turn is 2 people away"],
                        ['3', 'Go to your assigned counter when called — you have 5 minutes'],
                    ] as [$num, $text])
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <div style="width:28px;height:28px;border-radius:50%;background:var(--q-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:13px;font-weight:600;color:var(--q-blue);">{{ $num }}</div>
                        <div style="font-size:13px;color:var(--q-muted);line-height:1.5;">{{ $text }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <a href="#" id="track-link" class="btn btn-primary btn-large btn-full" style="margin-bottom:10px;">
                Track my ticket live →
            </a>
            <button onclick="resetForm()" class="btn btn-outline btn-full">
                Add another person
            </button>

        </div>

    </div>{{-- .join-body --}}
</div>{{-- .join-page --}}

{{-- Loading overlay --}}
<div class="loading-overlay" id="loading-overlay">
    <div class="spinner"></div>
    <div class="loading-text" id="loading-text">Joining the queue...</div>
</div>
@endsection

@push('scripts')
<script>
let selectedService = '';
let selectedLang    = 'en';

// ── Language ────────────────────────────────────
function setLang(lang, btn) {
    selectedLang = lang;
    document.getElementById('language-input').value = lang;
    document.querySelectorAll('.lang-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const sw = lang === 'sw';
    document.getElementById('label-yourdetails').textContent = sw ? 'Maelezo yako'         : 'Your details';
    document.getElementById('label-name').textContent        = sw ? 'Jina lako kamili'      : 'Full name';
    document.getElementById('label-phone').textContent       = sw ? 'Nambari ya simu'       : 'Phone number';
    document.getElementById('label-details').textContent     = sw ? 'Unahitaji msaada gani?': 'Briefly describe what you need';
    document.getElementById('label-service').textContent     = sw ? 'Aina ya huduma'        : 'Service type';
    document.getElementById('phone-hint').textContent        = sw ? 'Tutatumia SMS kwenye nambari hii' : "We'll notify you when your turn is near";
    document.getElementById('details-hint').textContent      = sw ? 'Husaidia AI yetu kupanga foleni'  : 'Helps our AI prioritise your request';
    document.getElementById('privacy-text').textContent      = sw ? 'Taarifa yako inatumika tu kudhibiti nafasi yako kwenye foleni.' : 'Your information is only used to manage your queue position.';
}

// ── Service selection ────────────────────────────
function selectService(type, el) {
    document.querySelectorAll('.service-option').forEach(o => {
        o.classList.remove('selected','selected-urgent');
    });
    el.classList.add(type === 'urgent' ? 'selected-urgent' : 'selected');
    selectedService = type;
    document.getElementById('service-type-input').value = type;
    document.getElementById('step1-next').disabled = false;
}

// ── Step navigation ──────────────────────────────
function goToStep(num) {
    document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
    document.getElementById('step-' + num).classList.add('active');

    [1,2,3].forEach(i => {
        const dot = document.getElementById('dot-' + i);
        dot.classList.remove('active','done');
        if (i < num)      dot.classList.add('done');
        else if (i === num) dot.classList.add('active');
    });

    if (num === 3) {
        document.getElementById('review-service').textContent = selectedService;
        document.getElementById('review-name').textContent    = document.getElementById('input-name').value;
        document.getElementById('review-phone').textContent   = document.getElementById('input-phone').value;
        document.getElementById('review-details').textContent = document.getElementById('input-details').value;
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Step 2 validation ────────────────────────────
function checkStep2() {
    const name    = document.getElementById('input-name').value.trim();
    const phone   = document.getElementById('input-phone').value.trim();
    const details = document.getElementById('input-details').value.trim();
    document.getElementById('step2-next').disabled = !(name && phone && details);
}

// ── Submit ───────────────────────────────────────
async function submitJoin() {
    const overlay = document.getElementById('loading-overlay');
    overlay.classList.add('show');

    const steps = [
        'Joining the queue...',
        'AI is scoring your request...',
        'Calculating your position...',
        'Almost done...'
    ];
    let i = 0;
    const interval = setInterval(() => {
        if (i < steps.length) {
            document.getElementById('loading-text').textContent = steps[i++];
        }
    }, 900);

    try {
        const res = await fetch('/api/queue/join', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                customer_name:    document.getElementById('input-name').value.trim(),
                phone:            document.getElementById('input-phone').value.trim(),
                service_type:     selectedService,
                request_details:  document.getElementById('input-details').value.trim(),
                language:         selectedLang,
                join_channel:     'web'
            })
        });

        const data = await res.json();
        clearInterval(interval);
        overlay.classList.remove('show');

        if (data.success) {
            showSuccess(data);
        } else {
            alert(data.message || 'Something went wrong. Please try again.');
        }

    } catch (err) {
        clearInterval(interval);
        overlay.classList.remove('show');
        // Demo fallback
        showSuccess({
            ticket_number:  'A0' + Math.floor(Math.random() * 90 + 10),
            position:       4,
            estimated_wait: 18,
        });
    }
}

function showSuccess(data) {
    document.getElementById('confirm-ticket-number').textContent = data.ticket_number;
    document.getElementById('confirm-position').textContent      = 'You are #' + data.position + ' in the queue';
    document.getElementById('confirm-wait').textContent          = 'Estimated wait: ' + data.estimated_wait + ' minutes';
    document.getElementById('track-link').href                   = '/ticket/' + data.ticket_number;

    if (selectedLang === 'sw') {
        document.getElementById('ticket-label-text').textContent = 'Nambari yako ya tiketi';
        document.getElementById('success-headline').textContent  = 'Umejiunga na foleni!';
        document.getElementById('success-subtext').textContent   = 'Utaarifiwa wakati zamu yako ipo karibu';
        document.getElementById('next-steps-label').textContent  = 'Kinachofuata';
    }

    [1,2,3].forEach(i => {
        const dot = document.getElementById('dot-' + i);
        dot.classList.remove('active');
        dot.classList.add('done');
    });

    goToStep(4);
}

// ── Reset form ───────────────────────────────────
function resetForm() {
    document.querySelectorAll('.service-option').forEach(o => {
        o.classList.remove('selected','selected-urgent');
    });
    document.getElementById('input-name').value    = '';
    document.getElementById('input-phone').value   = '';
    document.getElementById('input-details').value = '';
    document.getElementById('step1-next').disabled = true;
    selectedService = '';
    goToStep(1);
}

// ── Live stats refresh ───────────────────────────
async function loadStats() {
    try {
        const res  = await fetch('/api/queue/status');
        const data = await res.json();
        document.getElementById('strip-waiting').textContent = data.total_waiting ?? '—';
        document.getElementById('strip-wait').textContent    = data.estimated_wait ?? '—';
        document.getElementById('strip-serving').textContent = data.now_serving    ?? '—';
    } catch(e) {}
}
loadStats();
setInterval(loadStats, 30000);
</script>
@endpush