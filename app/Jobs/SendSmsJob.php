<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 2;
    public int $timeout = 30;

    public function __construct(
        public string $phone,
        public string $message
    ) {}

    public function handle(): void
    {
        try {
            $AT     = new AfricasTalking(env('AT_USERNAME'), env('AT_API_KEY'));
            $sms    = $AT->sms();
            $result = $sms->send([
                'to'      => $this->phone,
                'message' => $this->message,
                'from'    => env('AT_SENDER_ID', 'QFlow'),
            ]);
            Log::info("SMS sent to {$this->phone}: " . json_encode($result));
        } catch (\Exception $e) {
            Log::error("SMS job failed to {$this->phone}: " . $e->getMessage());
        }
    }
}