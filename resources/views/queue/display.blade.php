{{-- Place at: resources/views/queue/display.blade.php --}}
@extends('layouts.app')
@section('title', 'QFlow — Display Board')
@section('body-class', 'display-body')

@push('styles')
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body.display-body {
    background: #0C2340;
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
}

.display-wrap {
    display: grid;
    grid-template-rows: auto 1fr auto;
    min-height: 100vh;
    padding: 24px 32px;
    gap: 20px;
}

/* ── Top bar ── */
.display-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 16px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}
.display-logo-text {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 24px; font-weight: 700;
    color: white; letter-spacing: -0.5px;
}
.display-logo-text span { color: #85B7EB; }
.display-clock {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 32px; font-weight: 700;
    color: white; letter-spacing: -1px;
}
.display-date {
    font-size: 13px;
    color: rgba(255,255,255,0.45);
    text-align: right; margin-top: 2px;
}
.ai-live-badge {
    display: flex; align-items: center; gap: 6px;
    background: rgba(29,158,117,0.2);
    border: 1px solid rgba(29,158,117,0.3);
    border-radius: 99px; padding: 6px 14px;
    font-size: 12px; font-weight: 600;
    color: #5DCAA5; letter-spacing: 0.04em;
}
.ai-live-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #1D9E75;
    animation: blink 1.2s ease-in-out infinite;
}
.voice-btn {
    display: flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 99px; padding: 6px 14px;
    font-size: 12px; font-weight: 600;
    color: white; cursor: pointer;
    transition: all 0.2s;
}
.voice-btn:hover { background: rgba(255,255,255,0.15); }
.voice-btn.active {
    background: rgba(55,138,221,0.3);
    border-color: rgba(55,138,221,0.5);
    color: #85B7EB;
}

/* ── Main grid ── */
.display-main {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 20px; align-items: start;
}

/* ── Now serving panel ── */
.now-serving-panel {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px; padding: 36px 28px;
    text-align: center; position: relative; overflow: hidden;
}
.now-serving-panel::before {
    content: '';
    position: absolute; top: -60px; right: -60px;
    width: 200px; height: 200px; border-radius: 50%;
    background: rgba(55,138,221,0.1); pointer-events: none;
}
.nsp-label {
    font-size: 12px; text-transform: uppercase;
    letter-spacing: 0.2em; color: #85B7EB;
    margin-bottom: 12px; font-weight: 600;
}
.nsp-number {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(80px, 14vw, 140px);
    font-weight: 700; color: white;
    line-height: 1; letter-spacing: -4px;
}
.nsp-number.animate {
    animation: pop-in 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.nsp-counter {
    margin-top: 16px;
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(55,138,221,0.2);
    border: 1px solid rgba(55,138,221,0.3);
    border-radius: 99px; padding: 8px 20px;
    font-size: 16px; font-weight: 500; color: white;
}
.nsp-pulse {
    width: 8px; height: 8px; border-radius: 50%;
    background: #1D9E75;
    animation: blink 1.2s ease-in-out infinite; flex-shrink: 0;
}
.nsp-divider { height: 1px; background: rgba(255,255,255,0.08); margin: 20px 0; }
.nsp-waiting-label {
    font-size: 11px; color: rgba(255,255,255,0.4);
    text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px;
}
.nsp-waiting-num {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 56px; font-weight: 700; color: white; line-height: 1;
}
.nsp-wait-time { font-size: 13px; color: rgba(255,255,255,0.35); margin-top: 4px; }

/* ── Recent served ── */
.recent-wrap {
    display: flex; gap: 8px; justify-content: center;
    flex-wrap: wrap; margin-top: 14px;
}
.recent-tag {
    background: rgba(29,158,117,0.12);
    border: 1px solid rgba(29,158,117,0.25);
    border-radius: 99px; padding: 3px 12px;
    font-size: 12px; color: #5DCAA5;
    text-decoration: line-through; font-weight: 500;
}

/* ── Counters panel ── */
.counters-panel { display: flex; flex-direction: column; gap: 12px; }
.counters-title {
    font-size: 11px; font-weight: 600;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase; letter-spacing: 0.12em; margin-bottom: 4px;
}
.counter-row {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px; padding: 18px 20px;
    display: flex; align-items: center;
    justify-content: space-between; transition: all 0.4s ease;
}
.counter-row.active {
    background: rgba(29,158,117,0.15);
    border-color: rgba(29,158,117,0.35);
}
.counter-row.idle { opacity: 0.45; }
.counter-name { font-size: 15px; font-weight: 500; color: rgba(255,255,255,0.75); margin-bottom: 4px; }
.counter-status {
    display: flex; align-items: center; gap: 5px;
    font-size: 11px; color: rgba(255,255,255,0.4);
    text-transform: uppercase; letter-spacing: 0.07em;
}
.counter-dot { width: 6px; height: 6px; border-radius: 50%; background: #1D9E75; flex-shrink: 0; }
.counter-dot.idle { background: rgba(255,255,255,0.2); }
.counter-ticket {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 40px; font-weight: 700;
    color: white; letter-spacing: -1px; line-height: 1;
}
.counter-ticket.idle-text {
    font-size: 14px; font-weight: 400;
    color: rgba(255,255,255,0.25); letter-spacing: 0;
}
.counter-agent { font-size: 11px; color: rgba(255,255,255,0.3); margin-top: 2px; }

/* ── Footer ── */
.display-footer {
    display: grid;
    grid-template-columns: repeat(4, 1fr) auto;
    gap: 12px; align-items: center;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px; padding: 16px 28px;
}
.footer-stat { text-align: center; }
.footer-stat-num {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 28px; font-weight: 700; color: white; line-height: 1;
}
.footer-stat-label {
    font-size: 10px; color: rgba(255,255,255,0.35);
    text-transform: uppercase; letter-spacing: 0.08em; margin-top: 4px;
}
.footer-join {
    display: flex; align-items: center; gap: 12px;
    padding-left: 20px;
    border-left: 1px solid rgba(255,255,255,0.08);
}
.footer-join-icon {
    width: 48px; height: 48px; background: white;
    border-radius: 10px; display: flex;
    align-items: center; justify-content: center;
    font-size: 24px; flex-shrink: 0;
}
.footer-join-text div:first-child { font-size: 13px; font-weight: 600; color: white; margin-bottom: 2px; }
.footer-join-text div:last-child { font-size: 11px; color: rgba(255,255,255,0.4); }

/* ── Animations ── */
@keyframes pop-in {
    0%   { transform: scale(0.6); opacity: 0; }
    70%  { transform: scale(1.06); }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.25; }
}
</style>
@endpush

@section('content')
<div class="display-wrap">

    {{-- Top bar --}}
    <div class="display-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none">
                <circle cx="10" cy="10" r="7" stroke="#85B7EB" stroke-width="2.5"/>
                <line x1="15" y1="15" x2="21" y2="21" stroke="#378ADD" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="17" y1="19" x2="21" y2="19" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="19" y1="17" x2="19" y2="21" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span class="display-logo-text">Q<span>Flow</span></span>
        </div>

        <div style="display:flex;align-items:center;gap:10px;">
            <div class="ai-live-badge">
                <div class="ai-live-dot"></div>
                AI LIVE
            </div>
            {{-- Voice toggle button --}}
            <button class="voice-btn active" id="voice-btn" onclick="toggleVoice()">
                🔊 <span id="voice-label">EN Voice ON</span>
            </button>
            {{-- Language toggle --}}
            <button class="voice-btn" id="lang-btn" onclick="toggleLang()">
                🌐 <span id="lang-label">English</span>
            </button>
        </div>

        <div style="text-align:right;">
            <div class="display-clock" id="clock">--:--:--</div>
            <div class="display-date">{{ now()->format('l, d F Y') }}</div>
        </div>
    </div>

    {{-- Main grid --}}
    <div class="display-main">

        {{-- Now serving --}}
        <div class="now-serving-panel">
            <div class="nsp-label">Now serving</div>
            <div class="nsp-number" id="main-serving-number">
                {{ $serving->first()?->ticket_number ?? '—' }}
            </div>
            <div class="nsp-counter">
                <div class="nsp-pulse"></div>
                <span id="main-counter-name">
                    {{ $serving->first()?->counter?->name ?? 'Waiting to start' }}
                </span>
            </div>

            @php
                $recentDone = \App\Models\QueueTicket::today()
                    ->where('status','done')
                    ->latest('done_at')
                    ->limit(5)
                    ->get();
            @endphp
            @if($recentDone->count() > 0)
            <div class="recent-wrap">
                @foreach($recentDone as $done)
                <div class="recent-tag">{{ $done->ticket_number }}</div>
                @endforeach
            </div>
            @endif

            <div class="nsp-divider"></div>
            <div class="nsp-waiting-label">Still waiting</div>
            <div class="nsp-waiting-num" id="waiting-count">{{ $stats['total_waiting'] }}</div>
            <div class="nsp-wait-time">
                Est. wait: <span id="est-wait">{{ $stats['estimated_wait'] }}</span> minutes
            </div>
        </div>

        {{-- Counters --}}
        <div class="counters-panel">
            <div class="counters-title">Counter status</div>

            @php
                $servingCounterIds = $serving->pluck('counter_id')->toArray();
                $allCounters = \App\Models\QueueCounter::open()->get();
            @endphp

            @foreach($allCounters as $counter)
            @php
                $activeTicket = $serving->firstWhere('counter_id', $counter->id);
                $isActive = !is_null($activeTicket);
            @endphp
            <div class="counter-row {{ $isActive ? 'active' : 'idle' }}"
                 id="display-counter-{{ $counter->id }}">
                <div class="counter-left">
                    <div class="counter-name">{{ $counter->name }}</div>
                    <div class="counter-status">
                        <div class="counter-dot {{ $isActive ? '' : 'idle' }}"></div>
                        <span class="counter-status-text">{{ $isActive ? 'Serving now' : 'Ready' }}</span>
                    </div>
                    @if($counter->agent_name)
                    <div class="counter-agent">{{ $counter->agent_name }}</div>
                    @endif
                </div>
                <div class="counter-ticket {{ $isActive ? '' : 'idle-text' }}"
                     id="counter-ticket-{{ $counter->id }}">
                    {{ $isActive ? $activeTicket->ticket_number : 'Available' }}
                </div>
            </div>
            @endforeach

            {{-- AI insights --}}
            <div style="background:rgba(55,138,221,0.1);border:1px solid rgba(55,138,221,0.2);
                        border-radius:14px;padding:16px 18px;margin-top:4px;">
                <div style="font-size:11px;font-weight:600;color:#85B7EB;text-transform:uppercase;
                            letter-spacing:0.1em;margin-bottom:8px;">⚡ AI insights</div>
                <div style="font-size:13px;color:rgba(255,255,255,0.6);line-height:1.6;" id="ai-insight">
                    @if($stats['total_waiting'] > 5)
                        High demand detected — {{ $stats['open_counters'] }} counters active.
                    @elseif($stats['total_waiting'] === 0)
                        Queue is clear — no customers waiting.
                    @else
                        Queue flowing normally. Est. wait {{ $stats['estimated_wait'] }} mins.
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="display-footer">
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-waiting">{{ $stats['total_waiting'] }}</div>
            <div class="footer-stat-label">Waiting now</div>
        </div>
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-done">{{ $stats['done_today'] }}</div>
            <div class="footer-stat-label">Served today</div>
        </div>
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-avgwait">{{ $stats['avg_wait'] }}m</div>
            <div class="footer-stat-label">Avg wait</div>
        </div>
        <div class="footer-stat">
            <div class="footer-stat-num" id="footer-counters">{{ $stats['open_counters'] }}</div>
            <div class="footer-stat-label">Open counters</div>
        </div>
        <div class="footer-join">
            <div class="footer-join-icon">📱</div>
            <div class="footer-join-text">
                <div>Join the queue</div>
                <div>Scan QR or visit /join</div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// ── Clock ─────────────────────────────────────
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    document.getElementById('clock').textContent = h+':'+m+':'+s;
}
updateClock();
setInterval(updateClock, 1000);

// ── Voice settings ────────────────────────────
let voiceEnabled = true;
let voiceLang    = 'en';

function toggleVoice() {
    voiceEnabled = !voiceEnabled;
    const btn   = document.getElementById('voice-btn');
    const label = document.getElementById('voice-label');
    if (voiceEnabled) {
        btn.classList.add('active');
        label.textContent = (voiceLang === 'sw' ? 'SW' : 'EN') + ' Voice ON';
    } else {
        btn.classList.remove('active');
        label.textContent = 'Voice OFF';
        window.speechSynthesis?.cancel();
    }
}

function toggleLang() {
    voiceLang = voiceLang === 'en' ? 'sw' : 'en';
    document.getElementById('lang-label').textContent  = voiceLang === 'sw' ? 'Kiswahili' : 'English';
    document.getElementById('voice-label').textContent = voiceLang.toUpperCase() + (voiceEnabled ? ' Voice ON' : ' Voice OFF');
}

// ── Voice announcement ────────────────────────
function announceTicket(ticketNumber, counterName) {
    if (!voiceEnabled || !window.speechSynthesis) return;

    window.speechSynthesis.cancel();

    // Space out letters/digits for clearer reading e.g. A001 → "A 0 0 1"
    const spaced = ticketNumber.split('').join(' ');

    let text = '';
    if (voiceLang === 'sw') {
        text = 'Tiketi nambari ' + spaced + '. '
             + (counterName ? 'Tafadhali nenda ' + counterName + '. ' : '')
             + 'Tiketi nambari ' + spaced + '.';
    } else {
        text = 'Now serving ticket number ' + spaced + '. '
             + (counterName ? 'Please proceed to ' + counterName + '. ' : 'Please proceed to your counter. ')
             + 'Ticket ' + spaced + '.';
    }

    const utterance      = new SpeechSynthesisUtterance(text);
    utterance.lang       = voiceLang === 'sw' ? 'sw-KE' : 'en-GB';
    utterance.rate       = 0.82;
    utterance.pitch      = 1.0;
    utterance.volume     = 1.0;

    window.speechSynthesis.speak(utterance);
}

// ── Live data refresh ─────────────────────────
let lastServing     = '{{ $serving->first()?->ticket_number ?? "" }}';
let lastCounterName = '{{ $serving->first()?->counter?->name ?? "" }}';

async function refreshDisplay() {
    try {
        const res  = await fetch('/api/admin/stats');
        if (!res.ok) return;
        const data = await res.json();

        // Footer stats
        document.getElementById('footer-waiting').textContent  = data.total_waiting;
        document.getElementById('footer-done').textContent     = data.done_today;
        document.getElementById('footer-avgwait').textContent  = data.avg_wait + 'm';
        document.getElementById('footer-counters').textContent = data.open_counters;

        // Waiting count
        document.getElementById('waiting-count').textContent = data.total_waiting;
        document.getElementById('est-wait').textContent      = data.estimated_wait;

        // Now serving — animate and announce on change
        if (data.now_serving && data.now_serving !== lastServing && data.now_serving !== '—') {
            lastServing = data.now_serving;

            const el = document.getElementById('main-serving-number');
            el.classList.remove('animate');
            void el.offsetWidth;
            el.classList.add('animate');
            el.textContent = data.now_serving;

            // Find which counter is serving this ticket
            let servingCounter = '';
            if (data.counters) {
                const found = data.counters.find(c => c.serving === data.now_serving);
                if (found) servingCounter = found.name;
            }

            // Announce with voice
            announceTicket(data.now_serving, servingCounter);
        }

        // AI insight
        const insight = document.getElementById('ai-insight');
        if (insight) {
            if (data.total_waiting > 5) {
                insight.textContent = 'High demand detected — ' + data.open_counters + ' counters active.';
            } else if (data.total_waiting === 0) {
                insight.textContent = 'Queue is clear — no customers waiting.';
            } else {
                insight.textContent = 'Queue flowing normally. Est. wait ' + data.estimated_wait + ' mins.';
            }
        }

        // Counter rows
        if (data.counters) {
            data.counters.forEach(c => {
                const row      = document.getElementById('display-counter-' + c.id);
                const ticketEl = document.getElementById('counter-ticket-' + c.id);
                const dotEl    = row?.querySelector('.counter-dot');
                const statusEl = row?.querySelector('.counter-status-text');
                if (!row || !ticketEl) return;

                if (c.is_busy && c.serving) {
                    row.className        = 'counter-row active';
                    ticketEl.className   = 'counter-ticket';
                    ticketEl.textContent = c.serving;
                    if (dotEl)    dotEl.classList.remove('idle');
                    if (statusEl) statusEl.textContent = 'Serving now';
                } else {
                    row.className        = 'counter-row idle';
                    ticketEl.className   = 'counter-ticket idle-text';
                    ticketEl.textContent = 'Available';
                    if (dotEl)    dotEl.classList.add('idle');
                    if (statusEl) statusEl.textContent = 'Ready';
                }
            });
        }

    } catch(e) {
        console.error('Display refresh error:', e);
    }
}

// Unlock speech on first user interaction (browser requirement)
document.addEventListener('click', function unlock() {
    if (window.speechSynthesis) {
        const u = new SpeechSynthesisUtterance('');
        window.speechSynthesis.speak(u);
    }
    document.removeEventListener('click', unlock);
}, { once: true });

refreshDisplay();
setInterval(refreshDisplay, 8000);
</script>
@endpush