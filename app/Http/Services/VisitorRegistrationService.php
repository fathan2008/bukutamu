<?php

namespace App\Http\Services;

use App\Models\Notification;
use App\Models\Staff;
use App\Models\Visit;
use App\Models\Visitor;
use App\Models\VisitCategory;
use App\Models\VisitDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Jobs\SendVisitorNotificationJob;

class VisitorRegistrationService
{
    public function register(array $data): Visit
    {
        return DB::transaction(function () use ($data) {
            $visitor = Visitor::create([
                'name' => $data['name'],
                'organization' => $data['organization'] ?? null,
                'phone' => $data['phone'],
                'consent_at' => now(),
            ]);

            $signaturePath = null;

            if (isset($data['signature'])) {
                $signaturePath = $this->storeBase64Image($data['signature'], 'visitor_signatures');
            }

            if ($signaturePath) {
                $visitor->update(['signature_path' => $signaturePath]);
            }

            $visitNumber = $this->generateVisitNumber();
            $qrToken = Str::random(40);

            $visit = Visit::create([
                'visitor_id' => $visitor->id,
                'staff_id' => $data['staff_id'],
                'visit_category_id' => $data['visit_category_id'],
                'visit_number' => $visitNumber,
                'qr_token' => $qrToken,
                'check_in_at' => now(),
                'status' => 'checked_in',
                'purpose' => $data['purpose'],
            ]);

            // Simpan dokumen tanda tangan terkait kunjungan
            if ($signaturePath) {
                VisitDocument::create([
                    'visit_id' => $visit->id,
                    'type' => 'signature',
                    'path' => $signaturePath,
                    'disk' => 'local',
                ]);
            }

            // Trigger notification (fire-and-forget, non-blocking)
            SendVisitorNotificationJob::dispatch($visit->id);

            return $visit->load(['visitor', 'staff', 'category']);
        });
    }

    private function generateVisitNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = "VIS-{$date}-";
        $last = \App\Models\Visit::where('visit_number', 'like', "{$prefix}%")
            ->orderByDesc('visit_number')
            ->first();

        $sequence = 1;
        if ($last) {
            $lastPart = (int) str_replace($prefix, '', $last->visit_number);
            $sequence = $lastPart + 1;
        }

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    private function storeBase64Image(string $dataUrl, string $folder): string
    {
        // Format: data:image/png;base64,XXXX
        $exploded = explode(',', $dataUrl, 2);
        $mime = '';
        if (isset($exploded[1])) {
            preg_match('/data:image\/([^;]+)/', $exploded[0] ?? '', $matches);
            $mime = $matches[1] ?? 'png';
        }

        $base64 = $exploded[1] ?? $dataUrl;
        $decoded = base64_decode($base64);

        $name = Str::random(24) . '.' . $mime;
        $path = $folder . '/' . $name;

        Storage::disk('local')->put($path, $decoded);

        return $path;
    }
}
