<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorCheckOutController extends Controller
{
    public function index()
    {
        return view('public.checkout');
    }

    public function store(Request $request)
    {
        $request->validate([
            'visit_number' => ['required', 'string'],
        ], [
            'visit_number.required' => 'Nomor kunjungan wajib diisi.',
            'visit_number.string' => 'Nomor kunjungan tidak valid.',
        ]);

        $visit = Visit::where('visit_number', $request->visit_number)
            ->where('status', 'checked_in')
            ->first();

        if (! $visit) {
            return back()
                ->withErrors(['Kunjungan tidak ditemukan atau sudah dilakukan check-out.'])
                ->withInput();
        }

        DB::transaction(function () use ($visit) {
            $checkOutAt = now();
            $duration = (int) $visit->check_in_at?->diffInMinutes($checkOutAt);

            $visit->update([
                'check_out_at' => $checkOutAt,
                'duration_minutes' => $duration,
                'status' => 'checked_out',
            ]);
        });

        $visit->load(['visitor', 'staff', 'category']);

        return redirect()
            ->route('checkout.success', $visit)
            ->with('success', 'Check-out berhasil. Terima kasih telah mengunjungi.');
    }

    public function success(Visit $visit)
    {
        $visit->load(['visitor', 'staff', 'category']);

        return view('public.checkout-success', compact('visit'));
    }
}
