<?php
// Place at: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use App\Models\QueueTicket;
use App\Models\QueueCounter;
use App\Services\AiQueueEngine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    protected AiQueueEngine $ai;

    public function __construct(AiQueueEngine $ai)
    {
        $this->ai = $ai;
    }

    // ── Pages ─────────────────────────────────────

    // GET /admin
    public function dashboard()
    {
        $stats    = $this->ai->getQueueStats();
        $alerts   = $this->ai->detectAnomalies();
        $forecast = $this->ai->getPeakForecast();
        $counters = QueueCounter::with('currentTicket')->get();

        $tickets = QueueTicket::today()
            ->with('counter')
            ->orderByDesc('ai_priority_score')
            ->orderBy('position')
            ->get();

        $recentDone = QueueTicket::today()
            ->where('status', 'done')
            ->orderByDesc('done_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'alerts', 'forecast',
            'counters', 'tickets', 'recentDone'
        ));
    }

    // GET /admin/counter/{id}
    public function counterView(int $id)
    {
        $counter  = QueueCounter::findOrFail($id);
        $stats    = $this->ai->getQueueStats();
        $alerts   = $this->ai->detectAnomalies();

        // Next tickets for this counter
        $waiting = QueueTicket::today()
            ->waiting()
            ->where(function ($q) use ($counter) {
                $q->where('counter_id', $counter->id)
                  ->orWhereNull('counter_id');
            })
            ->byPriority()
            ->limit(10)
            ->get();

        $allCounters = QueueCounter::all();

        return view('admin.counter', compact(
            'counter', 'stats', 'alerts', 'waiting', 'allCounters'
        ));
    }

    // ── API ───────────────────────────────────────

    // GET /api/admin/stats
    public function stats(): JsonResponse
    {
        $stats    = $this->ai->getQueueStats();
        $alerts   = $this->ai->detectAnomalies();
        $counters = QueueCounter::with('currentTicket')->get()->map(fn($c) => [
            'id'           => $c->id,
            'name'         => $c->name,
            'agent'        => $c->agent_name,
            'is_open'      => $c->is_open,
            'is_busy'      => $c->isBusy(),
            'serving'      => $c->currentTicket?->ticket_number,
            'avg_time'     => $c->avg_service_time,
            'served_today' => $c->tickets_served_today,
        ]);

        return response()->json([
            ...$stats,
            'alerts'   => $alerts,
            'counters' => $counters,
        ]);
    }

    // GET /api/admin/tickets
    public function tickets(Request $request): JsonResponse
    {
        $query = QueueTicket::today()->with('counter');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->service_type) {
            $query->where('service_type', $request->service_type);
        }

        $tickets = $query
            ->orderByDesc('ai_priority_score')
            ->orderBy('position')
            ->get()
            ->map(fn($t) => [
                'id'             => $t->id,
                'ticket_number'  => $t->ticket_number,
                'customer_name'  => $t->customer_name,
                'service_type'   => $t->service_type,
                'status'         => $t->status,
                'position'       => $t->position,
                'priority_score' => $t->ai_priority_score,
                'estimated_wait' => $t->estimated_wait,
                'waited_minutes' => $t->waitMinutes(),
                'counter'        => $t->counter?->name,
                'joined_at'      => $t->created_at->format('H:i'),
                'badge_class'    => $t->statusBadgeClass(),
            ]);

        return response()->json(['tickets' => $tickets]);
    }

    // POST /api/admin/counter/{id}/toggle
    public function toggleCounter(int $id): JsonResponse
    {
        $counter = QueueCounter::findOrFail($id);
        $counter->update(['is_open' => !$counter->is_open]);

        return response()->json([
            'success' => true,
            'is_open' => $counter->is_open,
            'message' => $counter->name . ' is now ' . ($counter->is_open ? 'open' : 'closed'),
        ]);
    }

    // POST /api/admin/run-ai
    public function runAi(): JsonResponse
    {
        // Manually trigger all AI processes
        $noShows = $this->ai->handleNoShows();
        $this->ai->reorderQueue();
        $alerts  = $this->ai->detectAnomalies();

        return response()->json([
            'success'          => true,
            'noshow_handled'   => $noShows,
            'alerts'           => $alerts,
            'message'          => "AI ran: {$noShows} no-shows handled, queue reordered.",
        ]);
    }

    // GET /api/admin/forecast
    public function forecast(): JsonResponse
    {
        return response()->json([
            'forecast' => $this->ai->getPeakForecast(),
        ]);
    }
}