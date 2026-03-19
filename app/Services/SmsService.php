<?php
// Place at: app/Services/SmsService.php

namespace App\Services;

use App\Models\QueueTicket;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function send(string $phone, string $message): bool
    {
        if (!$this->isValidPhone($phone)) {
            Log::info("SMS skipped — invalid phone: {$phone}");
            return false;
        }

        // Dispatch as background job so it never blocks the queue
        \App\Jobs\SendSmsJob::dispatch(
            $this->formatPhone($phone),
            $message
        );

        Log::info("SMS queued → {$phone}");
        return true;
    }

    public function sendTicketConfirmation(QueueTicket $ticket): bool
    {
        if ($ticket->language === 'sw') {
            $message = "QFlow: Umejiunga na foleni!\n"
                . "Tiketi: *{$ticket->ticket_number}*\n"
                . "Nafasi: #{$ticket->position}\n"
                . "Muda: ~{$ticket->estimated_wait} dakika\n"
                . "Fuatilia: " . url("/ticket/{$ticket->ticket_number}");
        } else {
            $message = "QFlow: You have joined the queue!\n"
                . "Ticket: *{$ticket->ticket_number}*\n"
                . "Position: #{$ticket->position}\n"
                . "Est. wait: ~{$ticket->estimated_wait} mins\n"
                . "Track live: " . url("/ticket/{$ticket->ticket_number}");
        }
        return $this->send($ticket->phone, $message);
    }

    public function sendAlmostYourTurn(QueueTicket $ticket): bool
    {
        $counter = $ticket->counter?->name ?? 'your counter';
        if ($ticket->language === 'sw') {
            $message = "QFlow: Watu 2 wanabaki mbele yako!\n"
                . "Tiketi: *{$ticket->ticket_number}*\n"
                . "Tafadhali jiandae — nenda {$counter} hivi karibuni.";
        } else {
            $message = "QFlow: Only 2 people ahead of you!\n"
                . "Ticket: *{$ticket->ticket_number}*\n"
                . "Please get ready — head to {$counter} soon.";
        }
        return $this->send($ticket->phone, $message);
    }

    public function sendCalledToCounter(QueueTicket $ticket): bool
    {
        $counter = $ticket->counter?->name ?? 'the counter';
        if ($ticket->language === 'sw') {
            $message = "QFlow: ZAMU YAKO!\n"
                . "Tiketi: *{$ticket->ticket_number}*\n"
                . "Nenda: {$counter} SASA.\n"
                . "Una dakika 5 tu.";
        } else {
            $message = "QFlow: IT'S YOUR TURN!\n"
                . "Ticket: *{$ticket->ticket_number}*\n"
                . "Please go to: {$counter} NOW.\n"
                . "You have 5 minutes.";
        }
        return $this->send($ticket->phone, $message);
    }

    public function sendNoShow(QueueTicket $ticket): bool
    {
        if ($ticket->language === 'sw') {
            $message = "QFlow: Umekosa zamu yako.\n"
                . "Tiketi *{$ticket->ticket_number}* imefutwa.\n"
                . "Jiunga tena: " . url('/join');
        } else {
            $message = "QFlow: You missed your turn.\n"
                . "Ticket *{$ticket->ticket_number}* has been cancelled.\n"
                . "Rejoin the queue: " . url('/join');
        }
        return $this->send($ticket->phone, $message);
    }

    private function isValidPhone(string $phone): bool
    {
        if (empty($phone) || $phone === 'walk-in' || $phone === 'none') return false;
        return strlen(preg_replace('/\D/', '', $phone)) >= 9;
    }

    private function formatPhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
            return '+254' . substr($digits, 1);
        }
        if (strlen($digits) === 12 && str_starts_with($digits, '254')) {
            return '+' . $digits;
        }
        if (str_starts_with($phone, '+')) return $phone;
        return '+' . $digits;
    }
}