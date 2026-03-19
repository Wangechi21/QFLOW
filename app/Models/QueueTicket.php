<?php
// Place at: app/Models/QueueTicket.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QueueTicket extends Model
{
    use HasFactory;

    protected $table = 'queue_tickets';

   protected $fillable = [
    'ticket_number',
    'customer_name',
    'phone',
    'request_details',
    'service_type',
    'language',
    'join_channel',
    'status',
    'position',
    'counter_id',
    'ai_priority_score',
    'estimated_wait',
    'almost_notified',
    'actual_wait',
    'called_at',
    'served_at',
    'done_at',
];

    protected $casts = [
        'called_at' => 'datetime',
        'served_at' => 'datetime',
        'done_at'   => 'datetime',
    ];

    // ── Relationships ──────────────────────────────

    public function counter()
    {
        return $this->belongsTo(QueueCounter::class, 'counter_id');
    }

    // ── Scopes ────────────────────────────────────

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['waiting', 'called', 'serving']);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeByPriority($query)
    {
        return $query->orderByDesc('ai_priority_score')->orderBy('position');
    }

    // ── Helpers ───────────────────────────────────

    public function isUrgent(): bool
    {
        return in_array($this->service_type, ['urgent', 'priority', 'disability']);
    }

    public function isWaiting(): bool
    {
        return $this->status === 'waiting';
    }

    public function waitMinutes(): int
    {
        if (!$this->created_at) return 0;
        return (int) $this->created_at->diffInMinutes(now());
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            'waiting' => 'badge-waiting',
            'called'  => 'badge-called',
            'serving' => 'badge-serving',
            'done'    => 'badge-done',
            'noshow'  => 'badge-noshow',
            default   => 'badge-waiting',
        };
    }

    // ── Ticket Number Generator ───────────────────

    public static function generateTicketNumber(): string
    {
        $prefix = 'A';
        $last = self::whereDate('created_at', today())
                    ->orderByDesc('id')
                    ->first();

        if (!$last) return $prefix . '001';

        $num = (int) substr($last->ticket_number, 1);
        return $prefix . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
    }
}