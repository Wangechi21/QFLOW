{{-- Place at: resources/views/queue/display.blade.php --}}
{{-- Open this on a TV or screen in the waiting area: /display --}}

@extends('layouts.app')
@section('title', 'QFlow — Display Board')
@section('body-class', 'display-body')

@push('styles')
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body.display-body {
    background: var(--q-navy);
    min-height: 100vh;
    overflow: hidden;
    font-family: var(--font-body);
}

/* ── Layout ── */
.display-wrap {
    display: grid;
    grid-template-rows: auto 1fr auto;
    min-height: 100vh;
    padding: 32px 40px;
    gap: 24px;
}

/* ── Top bar ── */
.display-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.display-topbar .logo-text       { color: white; font-size: 26px; }
.display-topbar .logo-text span  { color: var(--q-light); }
.display-clock {
    font-family: var(--font-head);
    font-size: 28px;
    font-weight: 600;
    color: white;
    letter-spacing: -0.5px;
}
.display-date {
    font-size: 14px;
    color: rgba(255,255,255,0.55);
    text-align: right;
    margin-top: 2px;
}

/* ── Main serving area ── */
.display-main {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    align-items: start;
}

/* ── Now serving panel ── */
.now-serving-panel {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 24px;
    padding: 40px 32px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.now-serving-panel::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(55,138,221,0.12);
    pointer-events: none;
}
.nsp-label {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    color: var(--q-light);
    margin-bottom: 16px;
}
.nsp-number {
    font-family: var(--font-head);
    font-size: clamp(100px, 16vw, 160px);
    font-weight: 700;
    color: white;
    line-height: 1;
    letter-spacing: -6px;
    animation: pop-in 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.nsp-counter {
    margin-top: 20px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(55,138,221,0.25);
    border-radius: 99px;
    padding: 8px 24px;
    font-size: 18px;
    font-weight: 500;
    color: white;
}
.nsp-pulse {
    width: 10px; height: 10px;
    border-radius: 50%;
    background: var(--q-ok);
    animation: blink 1.2s ease-in-out infinite;
    flex-shrink: 0;
}

/* ── Counter grid ── */
.counters-panel {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.counter-row {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius-xl);
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s;
}
.counter-row.active {
    background: rgba(29,158,117,0.18);
    border-color: rgba(29,158,117,0.4);
}
.counter-row.idle {
    opacity: 0.5;
}
.counter-row-name {
    font-size: 16px;
    font-weight: 500;
    color: rgba(255,255,255,0.7);
}
.counter-row-ticket {
    font-family: var(--font-head);
    font-size: 42px;
    font-weight: 700;
    color: white;
    letter-spacing: -1px;
    line-height: 1;
}
.counter-row-ticket.idle-text {
    font-size: 16px;
    font-weight: 400;
    color: rgba(255,255,255,0.35);
    letter-spacing: 0;
}
.counter-row-status {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: rgba(255,255,255,0.5);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-top: 4px;
}
.status-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--q-ok);
    flex-shrink: 0;
}
.status-dot.idle { background: rgba(255,255,255,0.2); }

/* ── Bottom stats bar ── */
.display-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: var(--radius-xl);
    padding: 18px 32px;
}
.footer-stat {
    text-align: center;
}
.footer-stat-num {
    font-family: var(--font-head);
    font-size: 32px;
    font-weight: 700;
    color: white;
    line-height: 1;
}
.footer-stat-label {
    font-size: 11px;
    color: rgba(255,255,255,0.45);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-top: 4px;
}
.footer-divider {
    width: 1px;
    height: 40px;
    background: rgba(255,255,255,0.12);
}
.footer-qr {
    display: flex;
    align-items: center;
    gap: 14px;
}
.footer-qr-box {
    width: 56px; height: 56px;
    background: white;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}
.footer-qr-text {
    color: white;
}
.footer-qr-text div:first-child {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 2px;
}
.footer-qr-text div:last-child {
    font-size: 12px;
    color: rgba(255,255,255,0.5);
}

/* ── Ticket flash animation ── */
@keyframes pop-in {
    0%   { transform: scale(0.7); opacity: 0; }
    70%  { transform: scale(1.05); }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.3; }
}

/* ── Scrolling recent tickets ── */
.recent-tickets {
    display: flex;
    gap: 10px;
    overflow: hidden;
    margin-top: 12px;
}
.recent-tag {
    background: rgba(255,255,255,0.08);
    border-radius: 99px;
    padding: 4px 14px;
    font-size: 13px;
    color: rgba(255,255,255,0.5);
    white-space: nowrap;
    flex-shrink: 0;
}
.recent-tag.served {
    color: rgba(29,158,117,0.8);
    background: rgba(29,158,117,0.1);
    text-decoration: line-through;
}
</style>
@endpush

@section('content')
<div class="display-wrap">

    {{-- Top bar --}}
    <div class="display-topbar">
        <a href="/" class="qflow-logo">
            <div class="logo-mark" style="width:42px;height:42px;">
                <svg viewBox="0 0 24 24" fill="none" style="width:26px;height:26px;">
                    <circle cx="10" cy="10" r="7" stroke="#85B7EB" stroke-width="2.5"/>
                    <line x1="15" y1="15" x2="21" y2="21" stroke="#378ADD" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="17" y1="19" x2="21" y2="19" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                    <line x1="19" y1="17" x2="19" y2="21" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <span class="logo-text">Q<span>Flow</span></span>
        </a>

        <div style="text-align:right;">
            <div class="display-clock" id="clock">--:--</div>
            <div class="display-date" id="date-display">{{ now()->format('l, d F Y') }}</div>
        </div>
    </div>

    {{-- Main grid --}}
    <div class="display-main">

        {{-- Now serving panel --}}
        <div class="now-serving-panel">
            <div class="nsp-label">Now serving</div>
            <div class="nsp-number" id="main-serving-number">
                {{ $serving->first()?->ticket_number ?? '—' }}
            </div>
            <div class="nsp-counter" id="main-serving-counter">
                <div class="nsp-pulse" id="nsp-pulse"></div>
                <span id="main-counter-name">
                    {{ $serving->first()?->counter?->name ?? 'Waiting to start' }}
                </span>
            </div>

            {{-- Recently served --}}
            <div class="recent-tickets" id="recent-tickets" style="margin-top:20px;justify-content:center;">
                @foreach($stats['done_today'] > 0 ? QueueTicket::today()->where('status','done')->latest('done_at')->limit(5)->get() : [] as $done)
                <div class="recent-tag served">{{ $done->ticket_number }}</div>
                @endforeach
            </div>

            {{-- Queue info --}}
            <div style="margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.1);">
                <div style="color:rgba(255,255,255,0.5);font-size:13px;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.1em;">
                    Still waiting
                </div>
                <div style="font-family:var(--font-head);font-size:52px;font-weight:700;color:white;line-height:1;" id="waiting-count">
                    {{ $stats['total_waiting'] }}
                </div>
                <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:4px;">
                    Est. wait: <span id="est-wait">{{ $stats['estimated_wait'] }}</span> minutes
                </div>
            </div>
        </div>

        {{-- Counter status grid --}}
        <div class="counters-panel" id="counters-panel">
            @foreach($serving as $ticket)
            <div class="counter-row active" id="display-counter-{{ $ticket->counter_id }}">
                <div>
                    <div class="counter-row-name">{{ $ticket->counter?->name ?? 'Counter' }}</div>
                    <div class="counter-row-status">
                        <div class="status-dot"></div>
                        Serving now
                    </div>
                </div>
                <div class="counter-row-ticket">{{ $ticket->ticket_number }}</div>
            </div>
            @endforeach

            {{-- Open but idle counters --}}
            @php
                $servingCounterIds = $serving->pluck('counter_id')->toArray();
            @endphp
            @foreach(\App\Models\QueueCounter::open()->whereNotIn('id', $servingCounterIds)->get() as $idle)
            <div class="counter-row idle" id="display-counter-{{ $idle->id }}">
                <div>
                    <div class="counter-row-name">{{ $idle->name }}</div>
                    <div class="counter-row-status">
                        <div class="status-dot idle"></div>
                        Ready
                    </div>
                </div>
                <div class="counter-row-ticket idle-text">Available</div>
            </div>
            @endforeach
        </div>

    </div>

    {{-- Footer stats bar --}}
    <div class="display-footer">
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-waiting">{{ $stats['total_waiting'] }}</div>
            <div class="footer-stat-label">Waiting</div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-done">{{ $stats['done_today'] }}</div>
            <div class="footer-stat-label">Served today</div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-avgwait">{{ $stats['avg_wait'] }}m</div>
            <div class="footer-stat-label">Avg wait</div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-counters">{{ $stats['open_counters'] }}</div>
            <div class="footer-stat-label">Open counters</div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-qr">
            <div class="footer-qr-box">📱</div>
            <div class="footer-qr-text">
                <div>Join the queue</div>
                <div>Scan or visit /join</div>
            </div>
        </div>
    </div>

</div>{{-- .display-wrap --}}
@endsection

@push('scripts')
<script>
// ── Clock ─────────────────────────────────────────
function updateClock() {
    const now  = new Date();
    const h    = String(now.getHours()).padStart(2, '0');
    const m    = String(now.getMinutes()).padStart(2, '0');
    const s    = String(now.getSeconds()).padStart(2, '0');
    document.getElementById('clock').textContent = h + ':' + m + ':' + s;
}
updateClock();
setInterval(updateClock, 1000);

// ── Live refresh ──────────────────────────────────
let lastServingNumber = '{{ $serving->first()?->ticket_number ?? "" }}';

async function refreshDisplay() {
    try {
        const res  = await fetch('/api/admin/stats');
        const data = await res.json();

        // Update footer stats
        document.getElementById('footer-waiting').textContent  = data.total_waiting;
        document.getElementById('footer-done').textContent     = data.done_today;
        document.getElementById('footer-avgwait').textContent  = data.avg_wait + 'm';
        document.getElementById('footer-counters').textContent = data.open_counters;

        // Update waiting count
        document.getElementById('waiting-count').textContent = data.total_waiting;
        document.getElementById('est-wait').textContent      = data.estimated_wait;

        // Update main serving number — animate if changed
        if (data.now_serving !== lastServingNumber && data.now_serving !== '—') {
            lastServingNumber = data.now_serving;
            const el = document.getElementById('main-serving-number');
            el.style.animation = 'none';
            el.offsetHeight; // reflow
            el.style.animation = 'pop-in 0.4s cubic-bezier(0.175,0.885,0.32,1.275)';
            el.textContent = data.now_serving;
        }

        // Update counter rows
        if (data.counters) {
            data.counters.forEach(c => {
                const row = document.getElementById('display-counter-' + c.id);
                if (!row) return;
                const ticketEl = row.querySelector('.counter-row-ticket');
                const statusEl = row.querySelector('.counter-row-status');
                const dotEl    = row.querySelector('.status-dot');

                if (c.is_busy && c.serving) {
                    row.classList.remove('idle');
                    row.classList.add('active');
                    ticketEl.className  = 'counter-row-ticket';
                    ticketEl.textContent = c.serving;
                    statusEl.lastElementChild.textContent = 'Serving now';
                    dotEl.classList.remove('idle');
                } else {
                    row.classList.remove('active');
                    row.classList.add('idle');
                    ticketEl.className   = 'counter-row-ticket idle-text';
                    ticketEl.textContent = 'Available';
                    statusEl.lastElementChild.textContent = 'Ready';
                    dotEl.classList.add('idle');
                }
            });
        }

    } catch(e) {}
}

// Refresh every 8 seconds — fast enough for a display board
refreshDisplay();
setInterval(refreshDisplay, 8000);
</script>
@endpush