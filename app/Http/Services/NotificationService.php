<?php

namespace App\Http\Services;

use App\Models\Notification;
use App\Models\Visit;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\VisitorArrivalMail;

class NotificationService
{
    public function notifyVisitArrival(Visit $visit): void
    {
        $staff = $visit->staff;
        $visitor = $visit->visitor;

        if (! $staff) {
            return;
        }

        $message = $this->buildMessage($visit);

        // WhatsApp
        if (config('services.whatsapp.enabled', false)) {
            $this->sendWhatsApp($staff, $visit, $message);
        } elseif (env('NOTIFICATION_SIMULATION', true)) {
            $this->logNotification($visit, 'whatsapp', $staff->phone ?? '-', $message, 'simulated');
            Log::info('[SIMULASI] WhatsApp notification tidak dikirim (kredensial tidak tersedia).');
        }

        // Email
        if ($staff->email) {
            try {
                Mail::to($staff->email)->send(new VisitorArrivalMail($visit));
                $this->logNotification($visit, 'email', $staff->email, $message, 'sent');
            } catch (\Throwable $e) {
                $this->logNotification($visit, 'email', $staff->email, $message, 'failed', $e->getMessage());
                Log::error('Email notification gagal: ' . $e->getMessage());
            }
        } elseif (env('NOTIFICATION_SIMULATION', true)) {
            $this->logNotification($visit, 'email', '-', $message, 'simulated');
            Log::info('[SIMULASI] Email notification tidak dikirim (tidak ada email staff).');
        }
    }

    private function buildMessage(Visit $visit): string
    {
        $v = $visit->visitor;
        $s = $visit->staff;
        $c = $visit->category;

        return "Kunjungan Baru - SCHOOL GUESTBOOK\n\n"
            . "Nama: {$v->name}\n"
            . "Lembaga: " . ($v->organization ?? '-') . "\n"
            . "Telepon: {$v->phone}\n"
            . "Yang diunjungi: " . ($s?->name ?? '-') . "\n"
            . "Kategori: " . ($c?->name ?? '-') . "\n"
            . "Tujuan: {$visit->purpose}\n"
            . "Waktu kedatangan: " . $visit->check_in_at?->format('d/m/Y H:i') . "\n"
            . "Nomor kunjungan: {$visit->visit_number}";
    }

    private function sendWhatsApp($staff, Visit $visit, string $message): void
    {
        try {
            // Placeholder untuk integrasi WhatsApp Business API sebenarnya
            $apiUrl = config('services.whatsapp.api_url');
            $apiKey = config('services.whatsapp.api_key');

            if (! $apiUrl || ! $apiKey) {
                throw new \Exception('WhatsApp API credentials tidak dikonfigurasi.');
            }

            // Contoh integrasi (diisi sesuai provider):
            // Http::withToken($apiKey)->post($apiUrl . '/messages', [
            //     'to' => $staff->phone,
            //     'text' => $message,
            // ]);

            $this->logNotification($visit, 'whatsapp', $staff->phone ?? '-', $message, 'sent');
        } catch (\Throwable $e) {
            $this->logNotification($visit, 'whatsapp', $staff->phone ?? '-', $message, 'failed', $e->getMessage());
            Log::error('WhatsApp notification gagal: ' . $e->getMessage());
        }
    }

    private function logNotification(
        Visit $visit,
        string $channel,
        string $recipient,
        string $message,
        string $status,
        ?string $error = null
    ): void {
        Notification::create([
            'visit_id' => $visit->id,
            'channel' => $channel,
            'recipient' => $recipient,
            'message' => $message,
            'status' => $status,
            'sent_at' => $status === 'sent' ? now() : null,
            'error' => $error,
            'attempts' => 1,
        ]);
    }
}
