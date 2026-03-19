{{-- Place at: resources/views/admin/counter.blade.php --}}

@extends('layouts.app')
@section('title', $counter->name . ' — Agent View')
@section('body-class', 'admin-body')

@push('styles')
<style>
body.admin-body { background: var(--q-off); }

/* ── Current ticket display ── */
.serving-card {
    background: linear-gradient(135deg, var(--q-navy) 0%, var(--q-blue) 100%);
    border-radius: var(--radius-xl);
    padding: 32px 24px;
    text-align: center;
    color: white;
    margin-bottom: 20px;
}
.serving-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    opacity: 0.65;
    margin-bottom: 6px;
}
.serving-number {
    font-family: var(--font-head);
    font-size: 96px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: -4px;
}
.serving-name {
    margin-top: 10px;
    font-size: 18px;
    font-weight: 600;
    opacity: 0.9;
}
.serving-service {
    margin-top: 4px;
    font-size: 13px;
    opacity: 0.65;
    text-transform: capitalize;
}
.serving-request {
    margin-top: 14px;
    background: rgba(255,255,255,0.1);
    border-radius: var(--radius-md);
    padding: 12px 16px;
    font-size: 13px;
    opacity: 0.85;
    text-align: left;
    line-height: 1.5;
}
.serving-meta {
    margin-top: 12px;
    display: flex;
    justify-content: center;
    gap: 16px;
    font-size: 12px;
    opacity: 0.7;
}

/* ── Action buttons ── */
.action-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 10px;
    margin-bottom: 24px;
}

/* ── Queue list ── */
.queue-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    background: white;
    border: 1px solid var(--q-border);
    border-radius: var(--radius-md);
    margin-bottom: 8px;
    transition: all 0.18s;
}
.queue-item:hover { border-color: var(--q-light); }
.queue-item.is-urgent { border-left: 3px solid var(--q-danger); }
.queue-item.is-priority { border-left: 3px solid #7C3AED; }
.queue-pos {
    font-family: var(--font-head);
    font-size: 20px;
    font-weight: 700;
    color: var(--q-navy);
    min-width: 32px;
    text-align: center;
}
.queue-info { flex: 1; min-width: 0; }
.queue-name {
    font-weight: 600;
    font-size: 14px;
    color: var(--q-navy);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.queue-meta {
    font-size: 12px;
    color: var(--q-muted);
    margin-top: 2px;
}
.queue-score {
    text-align: right;
    flex-shrink: 0;
}
.score-num {
    font-family: var(--font-head);
    font-size: 18px;
    font-weight: 700;
    color: var(--q-blue);
}
.score-label {
    font-size: 10px;
    color: var(--q-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* ── Idle state ── */
.idle-state {
    text-align: center;
    padding: 48px 24px;
    background: white;
    border-radius: var(--radius-xl);
    border: 2px dashed var(--q-border);
    margin-bottom: 20px;
}
.idle-icon {
    font-size: 56px;
    margin-bottom: 14px;
}
.idle-title {
    font-family: var(--font-head);
    font-size: 20px;
    font-weight: 600;
    color: var(--q-navy);
    margin-bottom: 6px;
}
.idle-sub {
    font-size: 14px;
    color: var(--q-muted);
    margin-bottom: 24px;
}

/* ── Timer ── */
.serving-timer {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.15);
    border-radius: 99px;
    padding: 4px 14px;
    font-size: 13px;
    font-weight: 600;
    margin-top: 10px;
}
</style>
@endpush

@section('content')
<div class="admin-layout">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <a href="/" class="qflow-logo">
                <div class="logo-mark">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="10" cy="10" r="7" stroke="#85B7EB" stroke-width="2.5"/>
                        <line x1="15" y1="15" x2="21" y2="21" stroke="#378ADD" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="17" y1="19" x2="21" y2="19" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="19" y1="17" x2="19" y2="21" stroke="#85B7EB" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="logo-text" style="color:white;">Q<span style="color:var(--q-light);">Flow</span></span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="/admin">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            @foreach($allCounters as $c)
            <a href="/admin/counter/{{ $c->id }}" class="{{ $c->id === $counter->id ? 'active' : '' }}">
                <span class="nav-icon">🏢</span> {{ $c->name }}
            </a>
            @endforeach
            <div style="height:1px;background:rgba(255,255,255,0.08);margin:10px 0;"></div>
            <a href="/display" target="_blank">
                <span class="nav-icon">📺</span> Display board
            </a>
        </nav>
        {{-- Counter status toggle --}}
        <div style="padding:16px;border-top:1px solid rgba(255,255,255,0.08);">
            <div style="font-size:11px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:8px;">
                Counter status
            </div>
            <button class="btn btn-full btn-sm {{ $counter->is_open ? 'btn-danger' : 'btn-success' }}"
                    onclick="toggleMyCounter()" id="my-toggle-btn">
                {{ $counter->is_open ? '🔴 Close my counter' : '🟢 Open my counter' }}
            </button>
        </div>
    </aside>

    {{-- Main --}}
    <main class="admin-main">

        {{-- Topbar --}}
        <div class="admin-topbar">
            <div>
                <div style="font-family:var(--font-head);font-size:17px;font-weight:600;color:var(--q-navy);">
                    {{ $counter->name }}
                </div>
                <div style="font-size:12px;color:var(--q-muted);">
                    Agent: {{ $counter->agent_name ?? 'Unassigned' }} ·
                    <span class="{{ $counter->is_open ? 'text-ok' : 'text-danger' }}">
                        {{ $counter->is_open ? '● Open' : '● Closed' }}
                    </span>
                </div>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <span style="font-size:12px;color:var(--q-muted);">
                    Served today: <strong>{{ $counter->tickets_served_today }}</strong>
                </span>
                <span style="font-size:12px;color:var(--q-muted);">
                    Avg: <strong>{{ $counter->avg_service_time }}min</strong>
                </span>
            </div>
        </div>

        <div class="admin-content">

            {{-- AI alerts --}}
            @if(count($alerts) > 0)
            <div style="margin-bottom:20px;">
                @foreach($alerts as $alert)
                <div class="alert {{ $alert['level'] === 'danger' ? 'alert-danger' : 'alert-warn' }}" style="margin-bottom:8px;">
                    <span>{{ $alert['level'] === 'danger' ? '🚨' : '⚠️' }}</span>
                    <span>{{ $alert['message'] }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

                {{-- Left: serving area --}}
                <div>

                    {{-- Currently serving --}}
                    @if($counter->currentTicket)
                    <div class="serving-card" id="serving-card">
                        <div class="serving-label">Now serving</div>
                        <div class="serving-number" id="serving-number">
                            {{ $counter->currentTicket->ticket_number }}
                        </div>
                        <div class="serving-name" id="serving-name">
                            {{ $counter->currentTicket->customer_name }}
                        </div>
                        <div class="serving-service" id="serving-service">
                            {{ $counter->currentTicket->service_type }}
                        </div>
                        @if($counter->currentTicket->request_details)
                        <div class="serving-request" id="serving-request">
                            "{{ $counter->currentTicket->request_details }}"
                        </div>
                        @endif
                        <div class="serving-meta">
                            <span>Priority: {{ $counter->currentTicket->ai_priority_score }}/100</span>
                            <span>Joined: {{ $counter->currentTicket->created_at->format('H:i') }}</span>
                        </div>
                        <div class="serving-timer" id="serving-timer">
                            ⏱ <span id="timer-display">0:00</span>
                        </div>
                    </div>

                    {{-- Action buttons --}}
                    <div class="action-row" id="action-row">
                        <button class="btn btn-success btn-large"
                                onclick="markDone({{ $counter->currentTicket->id }})">
                            ✓ Done
                        </button>
                        <button class="btn btn-danger btn-large"
                                onclick="markNoShow({{ $counter->currentTicket->id }})">
                            ✗ No-show
                        </button>
                        <button class="btn btn-outline btn-large"
                                onclick="callNext()">
                            ⏭ Skip
                        </button>
                    </div>

                    @else
                    {{-- Idle state --}}
                    <div class="idle-state" id="idle-state">
                        <div class="idle-icon">🏢</div>
                        <div class="idle-title">Counter ready</div>
                        <div class="idle-sub">
                            {{ $waiting->count() }} {{ Str::plural('person', $waiting->count()) }} waiting
                        </div>
                        <button class="btn btn-primary btn-large" onclick="callNext()" id="call-next-btn"
                                {{ $waiting->isEmpty() ? 'disabled' : '' }}>
                            📣 Call next customer
                        </button>
                    </div>
                    @endif

                    {{-- Call next (shown when serving) --}}
                    <div id="call-next-wrap" style="{{ $counter->currentTicket ? '' : 'display:none;' }}">
                        <button class="btn btn-primary btn-large btn-full" onclick="callNext()">
                            📣 Call next customer
                        </button>
                    </div>

                    {{-- Stats strip --}}
                    <div class="stats-strip" style="margin-top:16px;">
                        <div class="stat-item">
                            <div class="stat-num" id="stat-waiting">{{ $stats['total_waiting'] }}</div>
                            <div class="stat-label">Waiting</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num" id="stat-serving">{{ $counter->tickets_served_today }}</div>
                            <div class="stat-label">Served today</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num" id="stat-wait">{{ $stats['estimated_wait'] }}m</div>
                            <div class="stat-label">Est. wait</div>
                        </div>
                    </div>

                </div>

                {{-- Right: upcoming queue --}}
                <div>
                    <div class="section-title">
                        Up next
                        <span style="font-size:12px;font-weight:400;color:var(--q-muted);margin-left:6px;">
                            (AI-sorted by priority)
                        </span>
                    </div>

                    <div id="queue-list">
                        @forelse($waiting as $ticket)
                        <div class="queue-item {{ $ticket->service_type === 'urgent' ? 'is-urgent' : ($ticket->isUrgent() ? 'is-priority' : '') }}"
                             id="qitem-{{ $ticket->id }}">
                            <div class="queue-pos">#{{ $ticket->position }}</div>
                            <div class="queue-info">
                                <div class="queue-name">{{ $ticket->customer_name }}</div>
                                <div class="queue-meta">
                                    {{ ucfirst($ticket->service_type) }} ·
                                    {{ $ticket->waitMinutes() }}min wait ·
                                    {{ $ticket->created_at->format('H:i') }}
                                </div>
                                @if($ticket->request_details)
                                <div style="font-size:11px;color:var(--q-muted);margin-top:3px;
                                            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ Str::limit($ticket->request_details, 50) }}
                                </div>
                                @endif
                            </div>
                            <div class="queue-score">
                                <div class="score-num">{{ $ticket->ai_priority_score }}</div>
                                <div class="score-label">AI score</div>
                            </div>
                        </div>
                        @empty
                        <div style="text-align:center;padding:32px;color:var(--q-muted);font-size:14px;" id="empty-queue">
                            No customers waiting 🎉
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>{{-- .admin-content --}}
    </main>
</div>{{-- .admin-layout --}}
@endsection

@push('scripts')
<script>
const COUNTER_ID      = {{ $counter->id }};
let currentTicketId   = {{ $counter->currentTicket ? $counter->currentTicket->id : 'null' }};
let serveStartTime    = {{ $counter->currentTicket?->served_at ? 'new Date("' . $counter->currentTicket->served_at . '").getTime()' : 'Date.now()' }};
let timerInterval     = null;

// ── Service timer ─────────────────────────────────
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        const elapsed = Math.floor((Date.now() - serveStartTime) / 1000);
        const mins    = Math.floor(elapsed / 60);
        const secs    = elapsed % 60;
        const el      = document.getElementById('timer-display');
        if (el) el.textContent = mins + ':' + String(secs).padStart(2, '0');
    }, 1000);
}

@if($counter->currentTicket)
startTimer();
@endif

// ── Call next ticket ──────────────────────────────
async function callNext() {
    const btn = document.getElementById('call-next-btn') || event?.target;
    if (btn) { btn.disabled = true; btn.textContent = 'Calling...'; }

    try {
        const res  = await fetch('/api/queue/call-next/' + COUNTER_ID, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await res.json();

        if (data.success) {
            // Reload page to show new ticket
            window.location.reload();
        } else {
            alert(data.message || 'No tickets waiting.');
            if (btn) { btn.disabled = false; btn.textContent = '📣 Call next customer'; }
        }
    } catch(e) {
        alert('Connection error. Please try again.');
        if (btn) { btn.disabled = false; btn.textContent = '📣 Call next customer'; }
    }
}

// ── Mark done ─────────────────────────────────────
async function markDone(ticketId) {
    if (!confirm('Mark this ticket as done?')) return;
    try {
        await fetch('/api/queue/done/' + ticketId, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        clearInterval(timerInterval);
        currentTicketId = null;
        window.location.reload();
    } catch(e) { alert('Error. Please try again.'); }
}

// ── Mark no-show ──────────────────────────────────
async function markNoShow(ticketId) {
    if (!confirm('Mark as no-show and call next?')) return;
    try {
        await fetch('/api/queue/noshow/' + ticketId, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        clearInterval(timerInterval);
        currentTicketId = null;
        window.location.reload();
    } catch(e) { alert('Error. Please try again.'); }
}

// ── Toggle counter open/closed ────────────────────
async function toggleMyCounter() {
    try {
        const res  = await fetch('/api/admin/counter/' + COUNTER_ID + '/toggle', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await res.json();
        const btn  = document.getElementById('my-toggle-btn');
        if (data.success) {
            btn.textContent = data.is_open ? '🔴 Close my counter' : '🟢 Open my counter';
            btn.className   = 'btn btn-full btn-sm ' + (data.is_open ? 'btn-danger' : 'btn-success');
        }
    } catch(e) {}
}

// ── Refresh queue list ────────────────────────────
async function refreshQueue() {
    try {
        const res  = await fetch('/api/admin/stats');
        const data = await res.json();
        document.getElementById('stat-waiting').textContent = data.total_waiting;
        document.getElementById('stat-wait').textContent    = data.estimated_wait + 'm';
    } catch(e) {}
}

setInterval(refreshQueue, 15000);
</script>
@endpush