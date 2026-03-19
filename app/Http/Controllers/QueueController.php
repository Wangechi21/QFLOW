<?php
// Place at: app/Http/Controllers/QueueController.php

namespace App\Http\Controllers;

use App\Models\QueueTicket;
use App\Models\QueueCounter;
use App\Services\AiQueueEngine;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QueueController extends Controller
{
    protected AiQueueEngine $ai;
    protected SmsService $sms;

    public function __construct(AiQueueEngine $ai, SmsService $sms)
    {
        $this->ai  = $ai;
        $this->sms = $sms;
    }

    // ── Pages ─────────────────────────────────────

    public function joinPage(Request $request)
    {
        $stats = $this->ai->getQueueStats();
        return view('queue.join', compact('stats'));
    }

    public function ticketPage(string $ticketNumber)
    {
        $ticket = QueueTicket::where('ticket_number', $ticketNumber)->firstOrFail();
        $stats  = $this->ai->getQueueStats();
        return view('queue.ticket', compact('ticket', 'stats'));
    }

    public function displayBoard()
    {
        $stats   = $this->ai->getQueueStats();
        $serving = QueueTicket::today()
            ->whereIn('status', ['serving', 'called'])
            ->with('counter')
            ->get();
        return view('queue.display', compact('stats', 'serving'));
    }

    public function kioskPage()
    {
        $stats = $this->ai->getQueueStats();
        return view('queue.kiosk', compact('stats'));
    }

    // ── API ───────────────────────────────────────

    // POST /api/queue/join
    public function join(Request $request): JsonResponse
    {
        $request->validate([
            'customer_name'   => 'required|string|max:100',
            'phone'           => 'required|string|max:20',
            'service_type'    => 'required|in:general,billing,priority,disability,inquiry,urgent',
            'request_details' => 'required|string|max:300',
            'language'        => 'nullable|in:en,sw',
            'join_channel'    => 'nullable|string|max:20',
        ]);

        // Create ticket
        $ticket = QueueTicket::create([
            'ticket_number'   => QueueTicket::generateTicketNumber(),
            'customer_name'   => $request->customer_name,
            'phone'           => $request->phone,
            'service_type'    => $request->service_type,
            'request_details' => $request->request_details,
            'language'        => $request->language ?? 'en',
            'join_channel'    => $request->join_channel ?? 'web',
            'status'          => 'waiting',
        ]);

        // Run AI processing
        $ticket = $this->ai->processNewTicket($ticket);

        // Send confirmation SMS in background — never blocks response
        $this->sms->sendTicketConfirmation($ticket);

        return response()->json([
            'success'        => true,
            'ticket_number'  => $ticket->ticket_number,
            'position'       => $ticket->position,
            'estimated_wait' => $ticket->estimated_wait,
            'counter'        => $ticket->counter?->name,
            'message'        => 'You have joined the queue successfully.',
        ]);
    }

    // GET /api/queue/status
    public function status(): JsonResponse
    {
        return response()->json($this->ai->getQueueStats());
    }

    // GET /api/queue/ticket/{number}/status
    public function ticketStatus(string $ticketNumber): JsonResponse
    {
        $ticket = QueueTicket::where('ticket_number', $ticketNumber)->firstOrFail();

        // Recalculate wait time
        $ticket->estimated_wait = $this->ai->predictWaitTime($ticket);
        $ticket->save();

        // Send almost your turn SMS when 2 people ahead
        if (
            $ticket->position === 2 &&
            $ticket->status === 'waiting' &&
            !$ticket->almost_notified
        ) {
            $this->sms->sendAlmostYourTurn($ticket);
            $ticket->update(['almost_notified' => true]);
        }

        return response()->json([
            'ticket_number'  => $ticket->ticket_number,
            'status'         => $ticket->status,
            'position'       => $ticket->position,
            'estimated_wait' => $ticket->estimated_wait,
            'counter'        => $ticket->counter?->name,
            'called_at'      => $ticket->called_at?->toTimeString(),
            'waited_minutes' => $ticket->waitMinutes(),
        ]);
    }

    // POST /api/queue/call-next/{counterId}
    public function callNext(int $counterId): JsonResponse
    {
        $counter = QueueCounter::findOrFail($counterId);

        // Handle no-shows first
        $this->ai->handleNoShows();

        // Get next ticket by priority
        $next = QueueTicket::today()
            ->waiting()
            ->where(function ($q) use ($counter) {
                $q->where('counter_id', $counter->id)
                  ->orWhereNull('counter_id');
            })
            ->byPriority()
            ->first();

        if (!$next) {
            return response()->json([
                'success' => false,
                'message' => 'No tickets waiting.',
            ]);
        }

        // Update ticket
        $next->update([
            'status'     => 'called',
            'counter_id' => $counter->id,
            'called_at'  => now(),
        ]);

        // Update counter
        $counter->update(['current_ticket_id' => $next->id]);

        // Reorder queue
        $this->ai->reorderQueue();

        // Send called to counter SMS in background
        $next->load('counter');
        $this->sms->sendCalledToCounter($next);

        return response()->json([
            'success'        => true,
            'ticket_number'  => $next->ticket_number,
            'customer_name'  => $next->customer_name,
            'service_type'   => $next->service_type,
            'priority_score' => $next->ai_priority_score,
        ]);
    }

    // POST /api/queue/serve/{ticketId}
    public function markServing(int $ticketId): JsonResponse
    {
        $ticket = QueueTicket::findOrFail($ticketId);
        $ticket->update([
            'status'    => 'serving',
            'served_at' => now(),
        ]);
        return response()->json(['success' => true]);
    }

    // POST /api/queue/done/{ticketId}
    public function markDone(int $ticketId): JsonResponse
    {
        $ticket = QueueTicket::findOrFail($ticketId);

        $actualWait = $ticket->created_at
            ? (int) $ticket->created_at->diffInMinutes(now())
            : null;

        $ticket->update([
            'status'      => 'done',
            'done_at'     => now(),
            'actual_wait' => $actualWait,
        ]);

        // Update counter avg service time
        if ($ticket->counter_id && $ticket->served_at) {
            $serviceMinutes = (int) $ticket->served_at->diffInMinutes(now());
            $counter = QueueCounter::find($ticket->counter_id);
            $counter?->updateAvgServiceTime(max($serviceMinutes, 1));
            $counter?->update(['current_ticket_id' => null]);
        }

        return response()->json(['success' => true]);
    }

    // POST /api/queue/noshow/{ticketId}
    public function markNoShow(int $ticketId): JsonResponse
    {
        $ticket = QueueTicket::findOrFail($ticketId);
        $ticket->update(['status' => 'noshow']);

        if ($ticket->counter_id) {
            QueueCounter::where('id', $ticket->counter_id)
                ->where('current_ticket_id', $ticket->id)
                ->update(['current_ticket_id' => null]);
        }

        $this->ai->reorderQueue();

        // Send no-show SMS in background
        $this->sms->sendNoShow($ticket);

        return response()->json(['success' => true]);
    }
}