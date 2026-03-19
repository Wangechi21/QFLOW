<?php
// Place at: app/Models/QueueCounter.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QueueCounter extends Model
{
    use HasFactory;

    protected $table = 'queue_counters';

    protected $fillable = [
        'name',
        'agent_name',
        'service_types',
        'is_active',
        'is_open',
        'current_ticket_id',
        'avg_service_time',
        'tickets_served_today',
        'last_activity_at',
    ];

    protected $casts = [
        'is_active'          => 'boolean',
        'is_open'            => 'boolean',
        'last_activity_at'   => 'datetime',
        'avg_service_time'   => 'float',
    ];

    // ── Relationships ──────────────────────────────

    public function currentTicket()
    {
        return $this->belongsTo(QueueTicket::class, 'current_ticket_id');
    }

    public function tickets()
    {
        return $this->hasMany(QueueTicket::class, 'counter_id');
    }

    // ── Scopes ────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->where('is_active', true)->where('is_open', true);
    }

    // ── Helpers ───────────────────────────────────

    public function serviceTypesList(): array
    {
        return explode(',', $this->service_types);
    }

    public function canServe(string $serviceType): bool
    {
        return in_array($serviceType, $this->serviceTypesList())
            || in_array('general', $this->serviceTypesList());
    }

    public function isBusy(): bool
    {
        return !is_null($this->current_ticket_id);
    }

    public function waitingCount(): int
    {
        return QueueTicket::where('counter_id', $this->id)
                          ->where('status', 'waiting')
                          ->count();
    }

    // ── Update avg service time after each ticket ──

    public function updateAvgServiceTime(int $minutesTaken): void
    {
        // Rolling average: weight new value at 30%
        $this->avg_service_time = round(
            ($this->avg_service_time * 0.7) + ($minutesTaken * 0.3),
            2
        );
        $this->tickets_served_today += 1;
        $this->last_activity_at = now();
        $this->save();
    }

    // ── Seed default counters ──────────────────────

    public static function seedDefaults(): void
    {
        $counters = [
            ['name' => 'Counter 1', 'agent_name' => 'Agent A', 'service_types' => 'general,inquiry'],
            ['name' => 'Counter 2', 'agent_name' => 'Agent B', 'service_types' => 'billing,general'],
            ['name' => 'Counter 3', 'agent_name' => 'Agent C', 'service_types' => 'priority,disability,urgent'],
        ];

        foreach ($counters as $counter) {
            self::firstOrCreate(['name' => $counter['name']], $counter);
        }
    }
}