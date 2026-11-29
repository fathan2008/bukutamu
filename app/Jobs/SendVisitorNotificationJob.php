<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\Visit;
use App\Http\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendVisitorNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $visitId,
        public int $attempts = 1,
    ) {}

    public function handle(NotificationService $notificationService): void
    {
        $visit = Visit::with(['visitor', 'staff', 'category'])->find($this->visitId);

        if (! $visit) {
            return;
        }

        $notificationService->notifyVisitArrival($visit);
    }

    public function failed(\Throwable $exception): void
    {
        $visit = Visit::find($this->visitId);
        if (! $visit) {
            return;
        }

        Notification::create([
            'visit_id' => $this->visitId,
            'channel' => 'system',
            'recipient' => $visit->staff?->email ?? '-',
            'message' => 'Notifikasi gagal dikirim setelah semua percobaan.',
            'status' => 'failed',
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts,
        ]);
    }
}
