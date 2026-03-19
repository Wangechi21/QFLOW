{{-- Place at: resources/views/admin/dashboard.blade.php --}}

@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('body-class', 'admin-body')

@push('styles')
<style>
body.admin-body { background: var(--q-off); }

/* ── AI Alerts ── */
.alert-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: var(--radius-md);
    margin-bottom: 8px;
    font-size: 13px;
    line-height: 1.5;
}
.alert-item.warning { background: #FEF3C7; color: #92400E; border-left: 3px solid var(--q-warn); }
.alert-item.danger  { background: #FEE2E2; color: #991B1B; border-left: 3px solid var(--q-danger); }
.alert-icon { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

/* ── Counter cards ── */
.counter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 24px;
}
.counter-card {
    background: white;
    border-radius: var(--radius-lg);
    border: 1px solid var(--q-border);
    padding: 18px 16px;
    position: relative;
    overflow: hidden;
}
.counter-card.is-open  { border-top: 3px solid var(--q-ok); }
.counter-card.is-closed{ border-top: 3px solid var(--q-border); opacity: 0.65; }
.counter-card.is-busy  { border-top: 3px solid var(--q-blue); }
.counter-name {
    font-family: var(--font-head);
    font-size: 15px;
    font-weight: 600;
    color: var(--q-navy);
    margin-bottom: 2px;
}
.counter-agent {
    font-size: 12px;
    color: var(--q-muted);
    margin-bottom: 12px;
}
.counter-serving {
    font-size: 13px;
    color: var(--q-navy);
    font-weight: 500;
    margin-bottom: 10px;
    min-height: 20px;
}
.counter-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
    color: var(--q-muted);
    margin-bottom: 12px;
}

/* ── Ticket rows ── */
.priority-bar {
    display: inline-block;
    height: 6px;
    border-radius: 99px;
    background: var(--q-blue);
    vertical-align: middle;
    margin-right: 4px;
}

/* ── Forecast chart ── */
.forecast-row {
    display: flex;
    align-items: flex-end;
    gap: 6px;
    height: 80px;
    padding: 0 4px;
}
.forecast-bar-wrap {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
    height: 100%;
}
.forecast-bar {
    width: 100%;
    border-radius: 4px 4px 0 0;
    min-height: 4px;
    transition: height 0.3s;
}
.forecast-bar.low    { background: var(--q-ok); }
.forecast-bar.medium { background: var(--q-warn); }
.forecast-bar.high   { background: var(--q-danger); }
.forecast-label {
    font-size: 9px;
    color: var(--q-muted);
    text-align: center;
    white-space: nowrap;
}

/* ── Filter tabs ── */
.filter-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}
.filter-tab {
    padding: 6px 14px;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 500;
    border: 1.5px solid var(--q-border);
    background: white;
    color: var(--q-muted);
    cursor: pointer;
    transition: all 0.18s;
}
.filter-tab.active {
    background: var(--q-navy);
    color: white;
    border-color: var(--q-navy);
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
            <a href="/admin" class="active">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            @foreach($counters as $c)
            <a href="/admin/counter/{{ $c->id }}">
                <span class="nav-icon">🏢</span> {{ $c->name }}
            </a>
            @endforeach
            <div style="height:1px;background:rgba(255,255,255,0.08);margin:10px 0;"></div>
            <a href="/display" target="_blank">
                <span class="nav-icon">📺</span> Display board
            </a>
            <a href="/join" target="_blank">
                <span class="nav-icon">➕</span> Join page
            </a>
        </nav>
        <div style="padding:16px;border-top:1px solid rgba(255,255,255,0.08);">
            <button class="btn btn-outline btn-full btn-sm" onclick="runAi()" id="ai-btn"
                style="color:white;border-color:rgba(255,255,255,0.2);font-size:12px;">
                ⚡ Run AI now
            </button>
        </div>
    </aside>

    {{-- Main content --}}
    <main class="admin-main">

        {{-- Top bar --}}
        <div class="admin-topbar">
            <div>
                <div style="font-family:var(--font-head);font-size:17px;font-weight:600;color:var(--q-navy);">
                    Dashboard
                </div>
                <div style="font-size:12px;color:var(--q-muted);">
                    {{ now()->format('l, d M Y · H:i') }} · <span class="animate-blink" style="color:var(--q-ok);">●</span> Live
                </div>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <span class="ai-badge">⚡ AI active</span>
                <a href="/join" target="_blank" class="btn btn-primary btn-sm">+ New ticket</a>
            </div>
        </div>

        <div class="admin-content">

            {{-- AI Alerts --}}
            @if(count($alerts) > 0)
            <div style="margin-bottom:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <div class="section-title" style="margin:0;">AI Alerts <span style="background:#FEE2E2;color:#991B1B;font-size:11px;padding:2px 8px;border-radius:99px;margin-left:6px;">{{ count($alerts) }}</span></div>
                    <button onclick="dismissAlerts()" style="font-size:12px;color:var(--q-muted);background:none;border:none;cursor:pointer;">Dismiss all</button>
                </div>
                <div id="alerts-container">
                    @foreach($alerts as $alert)
                    <div class="alert-item {{ $alert['level'] }}">
                        <span class="alert-icon">{{ $alert['level'] === 'danger' ? '🚨' : '⚠️' }}</span>
                        <span>{{ $alert['message'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- KPI row --}}
            <div class="kpi-row">
                <div class="kpi-card kpi-blue">
                    <div class="kpi-num" id="kpi-waiting">{{ $stats['total_waiting'] }}</div>
                    <div class="kpi-label">Waiting now</div>
                </div>
                <div class="kpi-card kpi-green">
                    <div class="kpi-num" id="kpi-done">{{ $stats['done_today'] }}</div>
                    <div class="kpi-label">Served today</div>
                </div>
                <div class="kpi-card kpi-warn">
                    <div class="kpi-num" id="kpi-wait">{{ $stats['estimated_wait'] }}m</div>
                    <div class="kpi-label">Est. wait</div>
                </div>
                <div class="kpi-card kpi-red">
                    <div class="kpi-num" id="kpi-noshow">{{ $stats['noshow_today'] }}</div>
                    <div class="kpi-label">No-shows</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-num" id="kpi-avgwait">{{ $stats['avg_wait'] }}m</div>
                    <div class="kpi-label">Avg wait today</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-num" id="kpi-counters">{{ $stats['open_counters'] }}</div>
                    <div class="kpi-label">Open counters</div>
                </div>
            </div>

            {{-- Two column row: counters + forecast --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">

                {{-- Counters --}}
                <div>
                    <div class="section-title">Counters</div>
                    <div class="counter-grid" id="counters-grid">
                        @foreach($counters as $counter)
                        <div class="counter-card {{ $counter->is_open ? ($counter->isBusy() ? 'is-busy' : 'is-open') : 'is-closed' }}"
                             id="counter-card-{{ $counter->id }}">
                            <div class="counter-name">{{ $counter->name }}</div>
                            <div class="counter-agent">{{ $counter->agent_name ?? 'No agent' }}</div>
                            <div class="counter-serving" id="counter-serving-{{ $counter->id }}">
                                @if($counter->currentTicket)
                                    🟢 Serving: <strong>{{ $counter->currentTicket->ticket_number }}</strong>
                                @else
                                    ⚪ Idle
                                @endif
                            </div>
                            <div class="counter-meta">
                                <span>Avg: {{ $counter->avg_service_time }}min</span>
                                <span>Today: {{ $counter->tickets_served_today }}</span>
                            </div>
                            <button class="btn btn-sm btn-full {{ $counter->is_open ? 'btn-outline' : 'btn-success' }}"
                                    onclick="toggleCounter({{ $counter->id }}, this)"
                                    id="toggle-btn-{{ $counter->id }}">
                                {{ $counter->is_open ? '🔴 Close counter' : '🟢 Open counter' }}
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Peak forecast --}}
                <div>
                    <div class="section-title">Peak hour forecast</div>
                    <div class="card">
                        <div style="font-size:12px;color:var(--q-muted);margin-bottom:14px;">
                            Predicted busy periods based on last 7 days
                        </div>
                        <div class="forecast-row">
                            @foreach($forecast as $f)
                            @php
                                $maxCount = max(collect($forecast)->pluck('count')->toArray());
                                $height   = $maxCount > 0 ? max(($f['count'] / $maxCount) * 100, 4) : 4;
                            @endphp
                            <div class="forecast-bar-wrap">
                                <div class="forecast-bar {{ $f['level'] }}"
                                     style="height:{{ $height }}%;"></div>
                                <div class="forecast-label">{{ $f['label'] }}</div>
                            </div>
                            @endforeach
                        </div>
                        <div style="display:flex;gap:14px;margin-top:14px;justify-content:center;">
                            <span style="font-size:11px;color:var(--q-ok);">● Low</span>
                            <span style="font-size:11px;color:var(--q-warn);">● Medium</span>
                            <span style="font-size:11px;color:var(--q-danger);">● High</span>
                        </div>
                    </div>

                    {{-- Now serving strip --}}
                    <div class="card" style="margin-top:14px;text-align:center;">
                        <div style="font-size:11px;color:var(--q-muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px;">Now serving</div>
                        <div style="font-family:var(--font-head);font-size:48px;font-weight:700;color:var(--q-navy);line-height:1;" id="now-serving-big">
                            {{ $stats['now_serving'] }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- Ticket table --}}
            <div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <div class="section-title" style="margin:0;">Live queue</div>
                    <button onclick="refreshTickets()" class="btn btn-outline btn-sm">↻ Refresh</button>
                </div>

                {{-- Filter tabs --}}
                <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterTickets('all', this)">All</button>
                    <button class="filter-tab" onclick="filterTickets('waiting', this)">Waiting</button>
                    <button class="filter-tab" onclick="filterTickets('called', this)">Called</button>
                    <button class="filter-tab" onclick="filterTickets('serving', this)">Serving</button>
                    <button class="filter-tab" onclick="filterTickets('done', this)">Done</button>
                    <button class="filter-tab" onclick="filterTickets('noshow', this)">No-show</button>
                </div>

                <div class="table-wrap" id="tickets-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Position</th>
                                <th>AI Score</th>
                                <th>Wait</th>
                                <th>Counter</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody id="tickets-tbody">
                            @foreach($tickets as $ticket)
                            <tr data-status="{{ $ticket->status }}">
                                <td>
                                    <a href="/ticket/{{ $ticket->ticket_number }}"
                                       style="font-family:var(--font-head);font-weight:700;color:var(--q-navy);"
                                       target="_blank">
                                        {{ $ticket->ticket_number }}
                                    </a>
                                </td>
                                <td>
                                    <div style="font-weight:500;">{{ $ticket->customer_name }}</div>
                                    <div style="font-size:11px;color:var(--q-muted);">{{ $ticket->phone }}</div>
                                </td>
                                <td>
                                    <span style="text-transform:capitalize;font-size:13px;">{{ $ticket->service_type }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $ticket->statusBadgeClass() }}">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td style="font-weight:600;color:var(--q-navy);">#{{ $ticket->position }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:4px;">
                                        <div class="priority-bar" style="width:{{ $ticket->ai_priority_score * 0.4 }}px;"></div>
                                        <span style="font-size:12px;">{{ $ticket->ai_priority_score }}</span>
                                    </div>
                                </td>
                                <td style="font-size:13px;">{{ $ticket->estimated_wait }}m</td>
                                <td style="font-size:13px;color:var(--q-muted);">{{ $ticket->counter?->name ?? '—' }}</td>
                                <td style="font-size:12px;color:var(--q-muted);">{{ $ticket->created_at->format('H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- .admin-content --}}
    </main>
</div>{{-- .admin-layout --}}
@endsection

@push('scripts')
<script>
// ── Filter tickets table ──────────────────────────
function filterTickets(status, btn) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('#tickets-tbody tr').forEach(row => {
        row.style.display = (status === 'all' || row.dataset.status === status)
            ? '' : 'none';
    });
}

// ── Toggle counter open/closed ────────────────────
async function toggleCounter(id, btn) {
    try {
        const res  = await fetch('/api/admin/counter/' + id + '/toggle', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await res.json();
        if (data.success) {
            btn.textContent = data.is_open ? '🔴 Close counter' : '🟢 Open counter';
            btn.className   = 'btn btn-sm btn-full ' + (data.is_open ? 'btn-outline' : 'btn-success');
            const card = document.getElementById('counter-card-' + id);
            card.className  = 'counter-card ' + (data.is_open ? 'is-open' : 'is-closed');
        }
    } catch(e) { alert('Could not toggle counter.'); }
}

// ── Run AI manually ───────────────────────────────
async function runAi() {
    const btn = document.getElementById('ai-btn');
    btn.textContent = '⚡ Running...';
    btn.disabled    = true;
    try {
        const res  = await fetch('/api/admin/run-ai', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await res.json();
        alert(data.message);
        refreshStats();
    } catch(e) {}
    btn.textContent = '⚡ Run AI now';
    btn.disabled    = false;
}

// ── Dismiss alerts ────────────────────────────────
function dismissAlerts() {
    document.getElementById('alerts-container').innerHTML = '';
}

// ── Refresh KPIs ──────────────────────────────────
async function refreshStats() {
    try {
        const res  = await fetch('/api/admin/stats');
        const data = await res.json();

        document.getElementById('kpi-waiting').textContent  = data.total_waiting;
        document.getElementById('kpi-done').textContent     = data.done_today;
        document.getElementById('kpi-wait').textContent     = data.estimated_wait + 'm';
        document.getElementById('kpi-noshow').textContent   = data.noshow_today;
        document.getElementById('kpi-avgwait').textContent  = data.avg_wait + 'm';
        document.getElementById('kpi-counters').textContent = data.open_counters;
        document.getElementById('now-serving-big').textContent = data.now_serving;

        // Update counter cards
        data.counters.forEach(c => {
            const serving = document.getElementById('counter-serving-' + c.id);
            if (serving) {
                serving.innerHTML = c.is_busy
                    ? '🟢 Serving: <strong>' + c.serving + '</strong>'
                    : '⚪ Idle';
            }
        });

        // New alerts
        if (data.alerts && data.alerts.length > 0) {
            const container = document.getElementById('alerts-container');
            if (container) {
                container.innerHTML = data.alerts.map(a =>
                    `<div class="alert-item ${a.level}">
                        <span class="alert-icon">${a.level === 'danger' ? '🚨' : '⚠️'}</span>
                        <span>${a.message}</span>
                    </div>`
                ).join('');
            }
        }
    } catch(e) {}
}

// ── Refresh ticket table ──────────────────────────
async function refreshTickets() {
    try {
        const res  = await fetch('/api/admin/tickets');
        const data = await res.json();
        const tbody = document.getElementById('tickets-tbody');

        tbody.innerHTML = data.tickets.map(t => `
            <tr data-status="${t.status}">
                <td><a href="/ticket/${t.ticket_number}" style="font-family:var(--font-head);font-weight:700;color:var(--q-navy);" target="_blank">${t.ticket_number}</a></td>
                <td>
                    <div style="font-weight:500;">${t.customer_name}</div>
                </td>
                <td><span style="text-transform:capitalize;font-size:13px;">${t.service_type}</span></td>
                <td><span class="badge ${t.badge_class}">${t.status}</span></td>
                <td style="font-weight:600;color:var(--q-navy);">#${t.position}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:4px;">
                        <div class="priority-bar" style="width:${t.priority_score * 0.4}px;"></div>
                        <span style="font-size:12px;">${t.priority_score}</span>
                    </div>
                </td>
                <td style="font-size:13px;">${t.estimated_wait}m</td>
                <td style="font-size:13px;color:var(--q-muted);">${t.counter ?? '—'}</td>
                <td style="font-size:12px;color:var(--q-muted);">${t.joined_at}</td>
            </tr>
        `).join('');
    } catch(e) {}
}

// Auto-refresh every 20 seconds
setInterval(() => { refreshStats(); refreshTickets(); }, 20000);
</script>
@endpush