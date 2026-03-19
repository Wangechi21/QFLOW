<?php
// Place at: app/Services/AiQueueEngine.php

namespace App\Services;

use App\Models\QueueTicket;
use App\Models\QueueCounter;
use Carbon\Carbon;

class AiQueueEngine
{
    // ══════════════════════════════════════════════════
    //  1. PRIORITY SCORING
    //     Scores each ticket 0-100 so urgent/elderly
    //     customers automatically jump the queue
    // ══════════════════════════════════════════════════

    public function calculatePriorityScore(QueueTicket $ticket): int
    {
        $score = 0;

        // Service type weight
        $score += match($ticket->service_type) {
            'urgent'     => 50,
            'disability' => 45,
            'priority'   => 40,  // elderly
            'billing'    => 20,
            'inquiry'    => 10,
            'general'    => 10,
            default      => 10,
        };

        // Waiting time bonus — +1 point per minute waited (max 30)
        $waitedMinutes = $ticket->waitMinutes();
        $score += min($waitedMinutes, 30);

        // Peak hour bonus — queues grow faster, bump everyone slightly
        $hour = now()->hour;
        if (($hour >= 8 && $hour <= 10) || ($hour >= 12 && $hour <= 14)) {
            $score += 10;
        }

        // Keywords in request details
        if ($ticket->request_details) {
            $urgent_keywords = ['emergency', 'urgent', 'pain', 'sick', 'critical', 'haraka', 'dharura'];
            foreach ($urgent_keywords as $kw) {
                if (stripos($ticket->request_details, $kw) !== false) {
                    $score += 15;
                    break;
                }
            }
        }

        return min($score, 100); // cap at 100
    }

    // ══════════════════════════════════════════════════
    //  2. AUTO-ROUTING
    //     Picks the best available counter for a ticket
    //     based on service type + current load
    // ══════════════════════════════════════════════════

    public function assignBestCounter(QueueTicket $ticket): ?QueueCounter
    {
        $counters = QueueCounter::open()->get();

        if ($counters->isEmpty()) return null;

        $best       = null;
        $bestScore  = -1;

        foreach ($counters as $counter) {
            // Skip counters that can't handle this service type
            if (!$counter->canServe($ticket->service_type)) continue;

            // Score this counter (higher = better fit)
            $score = 0;

            // Prefer idle counters
            if (!$counter->isBusy()) $score += 50;

            // Prefer counters with lower avg service time
            $score += max(0, 20 - $counter->avg_service_time);

            // Prefer counters with fewer tickets today (load balancing)
            $score += max(0, 30 - $counter->tickets_served_today);

            // Prefer counters that recently served same service type
            $recentMatch = QueueTicket::where('counter_id', $counter->id)
                ->where('service_type', $ticket->service_type)
                ->where('status', 'done')
                ->whereDate('created_at', today())
                ->count();
            $score += min($recentMatch * 2, 10);

            if ($score > $bestScore) {
                $bestScore = $score;
                $best      = $counter;
            }
        }

        return $best;
    }

    // ══════════════════════════════════════════════════
    //  3. WAIT TIME PREDICTION
    //     Estimates how long a customer will wait
    //     using queue size + avg service time
    // ══════════════════════════════════════════════════

    public function predictWaitTime(QueueTicket $ticket): int
    {
        // How many people are ahead of this ticket?
        $ahead = QueueTicket::today()
            ->whereIn('status', ['waiting', 'called', 'serving'])
            ->where('position', '<', $ticket->position)
            ->count();

        // Get avg service time from active counters
        $openCounters = QueueCounter::open()->get();

        if ($openCounters->isEmpty()) {
            return $ahead * 5; // fallback: assume 5 min each
        }

        $avgServiceTime = $openCounters->avg('avg_service_time') ?? 5;
        $counterCount   = max($openCounters->count(), 1);

        // Base wait = (people ahead / counters) * avg service time
        $baseWait = ($ahead / $counterCount) * $avgServiceTime;

        // Peak hour multiplier
        $hour = now()->hour;
        $peakMultiplier = (($hour >= 8 && $hour <= 10) || ($hour >= 12 && $hour <= 14))
            ? 1.3
            : 1.0;

        // Priority tickets wait less
        $priorityDiscount = $ticket->isUrgent() ? 0.5 : 1.0;

        $estimated = (int) round($baseWait * $peakMultiplier * $priorityDiscount);

        return max($estimated, 1); // minimum 1 minute
    }

    // ══════════════════════════════════════════════════
    //  4. ANOMALY DETECTION
    //     Detects problems in the queue automatically
    //     and returns alerts for the admin dashboard
    // ══════════════════════════════════════════════════

    public function detectAnomalies(): array
    {
        $alerts = [];

        // Alert 1: Counter idle too long while queue is growing
        $waitingCount = QueueTicket::today()->waiting()->count();
        if ($waitingCount > 3) {
            $idleCounters = QueueCounter::open()
                ->whereNull('current_ticket_id')
                ->where(function ($q) {
                    $q->whereNull('last_activity_at')
                      ->orWhere('last_activity_at', '<', now()->subMinutes(10));
                })
                ->get();

            foreach ($idleCounters as $counter) {
                $alerts[] = [
                    'type'    => 'idle_counter',
                    'level'   => 'warning',
                    'message' => "{$counter->name} has been idle for 10+ minutes while {$waitingCount} people are waiting.",
                    'counter' => $counter->name,
                ];
            }
        }

        // Alert 2: Queue spike — too many people waiting
        if ($waitingCount >= 10) {
            $alerts[] = [
                'type'    => 'queue_spike',
                'level'   => 'danger',
                'message' => "Queue spike detected: {$waitingCount} people waiting. Consider opening more counters.",
            ];
        }

        // Alert 3: Someone waiting too long (over 30 minutes)
        $longWaiters = QueueTicket::today()
            ->waiting()
            ->where('created_at', '<', now()->subMinutes(30))
            ->get();

        foreach ($longWaiters as $ticket) {
            $waited = $ticket->waitMinutes();
            $alerts[] = [
                'type'    => 'long_wait',
                'level'   => 'warning',
                'message' => "Ticket {$ticket->ticket_number} ({$ticket->customer_name}) has been waiting {$waited} minutes.",
                'ticket'  => $ticket->ticket_number,
            ];
        }

        // Alert 4: No-show rate too high today
        $totalToday  = QueueTicket::today()->count();
        $noshowToday = QueueTicket::today()->where('status', 'noshow')->count();
        if ($totalToday > 5 && ($noshowToday / $totalToday) > 0.2) {
            $pct = round(($noshowToday / $totalToday) * 100);
            $alerts[] = [
                'type'    => 'high_noshow',
                'level'   => 'warning',
                'message' => "High no-show rate today: {$pct}% of tickets are no-shows.",
            ];
        }

        return $alerts;
    }

    // ══════════════════════════════════════════════════
    //  5. NO-SHOW HANDLER
    //     Automatically marks tickets as no-show
    //     if customer hasn't arrived within 5 minutes
    //     of being called
    // ══════════════════════════════════════════════════

    public function handleNoShows(): int
    {
        $noShowTickets = QueueTicket::where('status', 'called')
            ->where('called_at', '<', now()->subMinutes(5))
            ->get();

        foreach ($noShowTickets as $ticket) {
            $ticket->update(['status' => 'noshow']);

            // Free up the counter
            if ($ticket->counter_id) {
                QueueCounter::where('id', $ticket->counter_id)
                    ->where('current_ticket_id', $ticket->id)
                    ->update(['current_ticket_id' => null]);
            }
        }

        return $noShowTickets->count();
    }

    // ══════════════════════════════════════════════════
    //  6. PEAK HOUR FORECAST
    //     Returns predicted busy periods based on
    //     historical ticket data for today
    // ══════════════════════════════════════════════════

    public function getPeakForecast(): array
    {
        // Get ticket counts grouped by hour for the past 7 days
        $hourlyData = QueueTicket::where('created_at', '>=', now()->subDays(7))
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('count', 'hour')
            ->toArray();

        $forecast = [];
        for ($h = 7; $h <= 18; $h++) {
            $count = $hourlyData[$h] ?? 0;
            $forecast[] = [
                'hour'  => $h,
                'label' => date('g A', mktime($h, 0, 0)),
                'count' => $count,
                'level' => $count > 20 ? 'high' : ($count > 10 ? 'medium' : 'low'),
            ];
        }

        return $forecast;
    }

    // ══════════════════════════════════════════════════
    //  7. QUEUE STATS
    //     Returns a summary object used by API and
    //     the live status strip
    // ══════════════════════════════════════════════════

    public function getQueueStats(): array
    {
        $waiting  = QueueTicket::today()->waiting()->count();
        $serving  = QueueTicket::today()->where('status', 'serving')->count();
        $done     = QueueTicket::today()->where('status', 'done')->count();
        $noshow   = QueueTicket::today()->where('status', 'noshow')->count();

        // Current "now serving" ticket number
        $nowServing = QueueTicket::today()
            ->where('status', 'serving')
            ->orderByDesc('updated_at')
            ->first();

        // Avg wait time for tickets completed today
        $avgWait = QueueTicket::today()
            ->where('status', 'done')
            ->whereNotNull('actual_wait')
            ->avg('actual_wait') ?? 0;

        // Estimated wait for next person joining
        $openCounters   = QueueCounter::open()->count();
        $avgServiceTime = QueueCounter::open()->avg('avg_service_time') ?? 5;
        $estimatedWait  = $openCounters > 0
            ? (int) round(($waiting / max($openCounters, 1)) * $avgServiceTime)
            : $waiting * 5;

        return [
            'total_waiting'  => $waiting,
            'now_serving'    => $nowServing?->ticket_number ?? '—',
            'serving_count'  => $serving,
            'done_today'     => $done,
            'noshow_today'   => $noshow,
            'estimated_wait' => max($estimatedWait, 1),
            'avg_wait'       => round($avgWait, 1),
            'open_counters'  => $openCounters,
            'alerts'         => $this->detectAnomalies(),
        ];
    }

    // ══════════════════════════════════════════════════
    //  8. FULL JOIN FLOW
    //     Called when a customer joins — runs all AI
    //     steps in sequence: score → route → predict
    // ══════════════════════════════════════════════════

    public function processNewTicket(QueueTicket $ticket): QueueTicket
    {
        // Step 1: Set position in queue
        $lastPosition = QueueTicket::today()->active()->max('position') ?? 0;
        $ticket->position = $lastPosition + 1;

        // Step 2: Calculate AI priority score
        $ticket->ai_priority_score = $this->calculatePriorityScore($ticket);

        // Step 3: Assign best counter
        $counter = $this->assignBestCounter($ticket);
        if ($counter) {
            $ticket->counter_id = $counter->id;
        }

        // Step 4: Predict wait time
        $ticket->estimated_wait = $this->predictWaitTime($ticket);

        $ticket->save();

        // Step 5: Re-sort queue by priority score
        $this->reorderQueue();

        return $ticket;
    }

    // ══════════════════════════════════════════════════
    //  9. QUEUE REORDER
    //     Re-assigns positions based on priority scores
    //     so urgent tickets bubble up automatically
    // ══════════════════════════════════════════════════

    public function reorderQueue(): void
    {
        $tickets = QueueTicket::today()
            ->waiting()
            ->orderByDesc('ai_priority_score')
            ->orderBy('created_at')
            ->get();

        foreach ($tickets as $index => $ticket) {
            $ticket->update(['position' => $index + 1]);
        }
    }
}