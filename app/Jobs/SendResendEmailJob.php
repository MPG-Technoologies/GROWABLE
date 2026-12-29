<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendResendEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * @var array<int, int>
     */
    public array $backoff = [10, 30, 60];

    /**
     * Create a new queued Resend email job.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $to,
        public string $subject,
        public string $html,
        public ?string $text = null,
        public array $metadata = [],
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $apiKey = config('services.resend.key');
        if (! $apiKey) {
            return;
        }

        $fromAddress = config('mail.from.address') ?: 'onboarding@resend.dev';
        if ($fromAddress === 'hello@example.com') {
            $fromAddress = 'onboarding@resend.dev';
        }
        $fromName = config('mail.from.name') ?: 'ReviewBoost';

        $payload = array_filter([
            'from' => "{$fromName} <{$fromAddress}>",
            'to' => [$this->to],
            'subject' => $this->subject,
            'html' => $this->html,
            'text' => $this->text,
        ], fn (mixed $value): bool => $value !== null && $value !== '');

        $response = Http::withToken($apiKey)
            ->timeout(10)
            ->post('https://api.resend.com/emails', $payload);

        if ($response->failed()) {
            Log::error('Resend email delivery failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
                'to' => $this->to,
                'subject' => $this->subject,
                'metadata' => $this->metadata,
            ]);

            $response->throw();
        }
    }
}
