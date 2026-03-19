{{-- Place at: resources/views/queue/ticket.blade.php --}}

@extends('layouts.app')
@section('title', 'Ticket ' . $ticket->ticket_number)

@push('styles')
<style>
.ticket-page {
    min-height: 100vh;
    background: var(--q-off);
    display: flex;
    flex-direction: column;
}

/* ── Header ── */
.ticket-header {
    background: var(--q-navy);
    padding: 18px 24px 24px;
    position: relative;
    overflow: hidden;
}
.ticket-header::before {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(55,138,221,0.1);
    pointer-events: none;
}
.ticket-header .logo-text       { color: white; }
.ticket-header .logo-text span  { color: var(--q-light); }

/* ── Body ── */
.ticket-body {
    flex: 1;
    padding: 24px 20px 48px;
    max-width: 480px;
    margin: 0 auto;
    width: 100%;
}

/* ── Status timeline ── */
.timeline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    margin-bottom: 28px;
}
.tl-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1;
}
.tl-dot {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: var(--q-border);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    font-weight: 600;
    color: var(--q-muted);
    position: relative;
    z-index: 1;
    transition: all 0.3s;
}
.tl-dot.done {
    background: var(--q-ok);
    color: white;
}
.tl-dot.active {
    background: var(--q-blue);
    color: white;
    box-shadow: 0 0 0 4px rgba(24,95,165,0.2);
}
.tl-label {
    font-size: 10px;
    color: var(--q-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    text-align: center;
}
.tl-label.active { color: var(--q-blue); font-weight: 600; }
.tl-label.done   { color: var(--q-ok); }
.tl-line {
    flex: 1;
    height: 2px;
    background: var(--q-border);
    margin-bottom: 18px;
    transition: background 0.3s;
}
.tl-line.done { background: var(--q-ok); }

/* ── Big ticket display ── */
.big-ticket {
    background: linear-gradient(135deg, var(--q-navy) 0%, var(--q-blue) 100%);
    border-radius: var(--radius-xl);
    padding: 36px 24px 28px;
    text-align: center;
    color: white;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}
.big-ticket::before {
    content: '';
    position: absolute;
    top: -20px; right: -20px;
    width: 120px; height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}
.ticket-tag {
    display: inline-block;
    background: rgba(255,255,255,0.15);
    border-radius: 99px;
    padding: 4px 14px;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 12px;
}
.big-num {
    font-family: var(--font-head);
    font-size: 88px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: -4px;
}
.big-position {
    margin-top: 14px;
    font-size: 15px;
    opacity: 0.85;
}
.big-wait {
    margin-top: 6px;
    font-size: 13px;
    opacity: 0.65;
}
.big-counter {
    margin-top: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.12);
    border-radius: 99px;
    padding: 5px 14px;
    font-size: 13px;
}

/* ── Called state ── */
.called-banner {
    background: var(--q-ok);
    border-radius: var(--radius-lg);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
    animation: fade-up 0.3s ease;
}
.called-banner-icon {
    font-size: 32px;
    flex-shrink: 0;
}
.called-banner-text h3 {
    color: white;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 3px;
}
.called-banner-text p {
    color: rgba(255,255,255,0.85);
    font-size: 13px;
}

/* ── Done state ── */
.done-card {
    background: var(--q-ok-pale);
    border: 1px solid #9FE1CB;
    border-radius: var(--radius-lg);
    padding: 24px 20px;
    text-align: center;
    margin-bottom: 20px;
}
</style>
@endpush

@section('content')
<div class="ticket-page">

    {{-- Header --}}
    <div class="ticket-header">
        <div style="display:flex;align-items:center;justify-content:space-between;">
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
            <span class="badge badge-waiting" id="status-badge"
                style="background:rgba(255,255,255,0.15);color:white;border-radius:99px;">
                {{ strtoupper($ticket->status) }}
            </span>
        </div>
        <div style="margin-top:14px;position:relative;z-index:1;">
            <div style="font-size:13px;color:var(--q-light);opacity:0.8;">Tracking ticket</div>
            <div style="font-family:var(--font-head);font-size:22px;font-weight:700;color:white;letter-spacing:-0.5px;">
                {{ $ticket->ticket_number }} — {{ $ticket->customer_name }}
            </div>
        </div>
    </div>

    {{-- Body --}}
    <div class="ticket-body">

        {{-- Status timeline --}}
        <div class="timeline" id="timeline">
            <div class="tl-step">
                <div class="tl-dot done" id="tl-joined">✓</div>
                <div class="tl-label done">Joined</div>
            </div>
            <div class="tl-line" id="tl-line-1"></div>
            <div class="tl-step">
                <div class="tl-dot {{ in_array($ticket->status, ['called','serving','done']) ? 'done' : ($ticket->status === 'waiting' ? 'active' : '') }}" id="tl-waiting">
                    {{ in_array($ticket->status, ['called','serving','done']) ? '✓' : '2' }}
                </div>
                <div class="tl-label {{ $ticket->status === 'waiting' ? 'active' : (in_array($ticket->status, ['called','serving','done']) ? 'done' : '') }}">
                    Waiting
                </div>
            </div>
            <div class="tl-line {{ in_array($ticket->status, ['called','serving','done']) ? 'done' : '' }}" id="tl-line-2"></div>
            <div class="tl-step">
                <div class="tl-dot {{ in_array($ticket->status, ['serving','done']) ? 'done' : ($ticket->status === 'called' ? 'active' : '') }}" id="tl-called">
                    {{ in_array($ticket->status, ['serving','done']) ? '✓' : '3' }}
                </div>
                <div class="tl-label {{ $ticket->status === 'called' ? 'active' : (in_array($ticket->status, ['serving','done']) ? 'done' : '') }}">
                    Called
                </div>
            </div>
            <div class="tl-line {{ in_array($ticket->status, ['serving','done']) ? 'done' : '' }}" id="tl-line-3"></div>
            <div class="tl-step">
                <div class="tl-dot {{ $ticket->status === 'done' ? 'done' : ($ticket->status === 'serving' ? 'active' : '') }}" id="tl-done">
                    {{ $ticket->status === 'done' ? '✓' : '4' }}
                </div>
                <div class="tl-label {{ $ticket->status === 'serving' ? 'active' : ($ticket->status === 'done' ? 'done' : '') }}">
                    Done
                </div>
            </div>
        </div>

        {{-- Called banner (shown when status = called) --}}
        <div class="called-banner" id="called-banner"
             style="{{ $ticket->status === 'called' ? '' : 'display:none;' }}">
            <div class="called-banner-icon">🔔</div>
            <div class="called-banner-text">
                <h3>It's your turn!</h3>
                <p>Please go to <strong id="banner-counter">{{ $ticket->counter?->name ?? 'your assigned counter' }}</strong> now. You have 5 minutes.</p>
            </div>
        </div>

        {{-- Done card --}}
        <div class="done-card" id="done-card"
             style="{{ $ticket->status === 'done' ? '' : 'display:none;' }}">
            <div style="font-size:40px;margin-bottom:10px;">✅</div>
            <div style="font-size:17px;font-weight:600;color:var(--q-navy);margin-bottom:6px;">Service complete!</div>
            <div style="font-size:13px;color:var(--q-muted);">Thank you for using QFlow. Have a great day!</div>
        </div>

        {{-- Big ticket card --}}
        <div class="big-ticket" id="ticket-display"
             style="{{ $ticket->status === 'done' ? 'display:none;' : '' }}">
            <div class="ticket-tag">{{ ucfirst($ticket->service_type) }}</div>
            <div class="big-num" id="live-ticket-number">{{ $ticket->ticket_number }}</div>
            <div class="big-position" id="live-position">
                @if($ticket->status === 'waiting')
                    You are #{{ $ticket->position }} in the queue
                @elseif($ticket->status === 'called')
                    Please proceed to your counter now
                @elseif($ticket->status === 'serving')
                    You are being served
                @else
                    Service complete
                @endif
            </div>
            <div class="big-wait" id="live-wait">
                @if($ticket->status === 'waiting')
                    Estimated wait: {{ $ticket->estimated_wait }} minutes
                @endif
            </div>
            @if($ticket->counter)
            <div class="big-counter" id="live-counter">
                🏢 {{ $ticket->counter->name }}
            </div>
            @endif
        </div>

        {{-- Info card --}}
        <div class="card" style="margin-bottom:16px;" id="info-card">
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="text-muted text-sm">Service</span>
                    <span style="font-weight:600;color:var(--q-navy);text-transform:capitalize;">{{ $ticket->service_type }}</span>
                </div>
                <div class="divider" style="margin:0;"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="text-muted text-sm">Joined at</span>
                    <span style="font-weight:600;color:var(--q-navy);">{{ $ticket->created_at->format('H:i') }}</span>
                </div>
                <div class="divider" style="margin:0;"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="text-muted text-sm">AI priority score</span>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <div style="width:60px;height:6px;background:var(--q-border);border-radius:99px;overflow:hidden;">
                            <div style="width:{{ $ticket->ai_priority_score }}%;height:100%;background:var(--q-blue);border-radius:99px;"></div>
                        </div>
                        <span style="font-size:12px;font-weight:600;color:var(--q-navy);">{{ $ticket->ai_priority_score }}/100</span>
                    </div>
                </div>
                <div class="divider" style="margin:0;"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="text-muted text-sm">Waited so far</span>
                    <span style="font-weight:600;color:var(--q-navy);" id="waited-minutes">{{ $ticket->waitMinutes() }} min</span>
                </div>
            </div>
        </div>

        {{-- AI insight --}}
        <div class="alert alert-info" style="margin-bottom:16px;" id="ai-insight">
            <span>⚡</span>
            <span id="ai-insight-text">
                @if($ticket->isUrgent())
                    Your request has been flagged as high priority. You will be served sooner.
                @else
                    Our AI is monitoring the queue and will update your wait time automatically.
                @endif
            </span>
        </div>

        {{-- Refresh note --}}
        <div style="text-align:center;font-size:12px;color:var(--q-muted);margin-bottom:20px;">
            <span class="animate-blink">●</span> Live — updates every 15 seconds
        </div>

        <a href="/join" class="btn btn-outline btn-full">
            + Add another person to queue
        </a>

    </div>{{-- .ticket-body --}}
</div>{{-- .ticket-page --}}
@endsection

@push('scripts')
<script>
const TICKET_NUMBER = '{{ $ticket->ticket_number }}';
let lastStatus = '{{ $ticket->status }}';

async function refreshTicket() {
    try {
        const res  = await fetch('/api/queue/ticket/' + TICKET_NUMBER + '/status');
        const data = await res.json();

        // Update position and wait
        document.getElementById('live-position').textContent =
            data.status === 'waiting'  ? 'You are #' + data.position + ' in the queue' :
            data.status === 'called'   ? 'Please proceed to your counter now' :
            data.status === 'serving'  ? 'You are being served' :
            'Service complete';

        document.getElementById('live-wait').textContent =
            data.status === 'waiting'
                ? 'Estimated wait: ' + data.estimated_wait + ' minutes'
                : '';

        document.getElementById('waited-minutes').textContent = data.waited_minutes + ' min';

        // Status changed — update UI
        if (data.status !== lastStatus) {
            lastStatus = data.status;
            updateStatusUI(data);
        }

    } catch(e) {}
}

function updateStatusUI(data) {
    // Update badge
    const badge = document.getElementById('status-badge');
    badge.textContent = data.status.toUpperCase();

    // Called — show banner, play sound cue
    if (data.status === 'called') {
        document.getElementById('called-banner').style.display = 'flex';
        if (data.counter) {
            document.getElementById('banner-counter').textContent = data.counter;
        }
        // Flash the page title
        let blink = 0;
        const orig = document.title;
        const blinkInterval = setInterval(() => {
            document.title = blink++ % 2 === 0 ? '🔔 YOUR TURN! — QFlow' : orig;
            if (blink > 10) { clearInterval(blinkInterval); document.title = orig; }
        }, 600);
    }

    // Done — hide ticket, show done card
    if (data.status === 'done') {
        document.getElementById('ticket-display').style.display = 'none';
        document.getElementById('called-banner').style.display  = 'none';
        document.getElementById('done-card').style.display      = 'block';
    }

    // Update timeline dots
    updateTimeline(data.status);
}

function updateTimeline(status) {
    const steps = ['waiting', 'called', 'serving', 'done'];
    const dots  = ['tl-waiting', 'tl-called', 'tl-done'];
    const lines = ['tl-line-1', 'tl-line-2', 'tl-line-3'];
    const idx   = steps.indexOf(status);

    dots.forEach((id, i) => {
        const el = document.getElementById(id);
        el.classList.remove('active', 'done');
        if (i + 1 < idx)      el.classList.add('done'), el.textContent = '✓';
        else if (i + 1 === idx) el.classList.add('active');
    });

    lines.forEach((id, i) => {
        const el = document.getElementById(id);
        el.classList.toggle('done', i < idx);
    });
}

// Refresh every 15 seconds
refreshTicket();
setInterval(refreshTicket, 15000);
</script>
@endpush