<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInternalVisitRequest;
use App\Http\Services\VisitorRegistrationService;
use App\Models\Staff;
use App\Models\Visit;
use App\Models\VisitCategory;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorController extends Controller
{
    protected VisitorRegistrationService $service;

    public function __construct(VisitorRegistrationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        if ($request->boolean('live')) {
            $visits = Visit::checkedIn()->with(['visitor', 'staff', 'category'])->get();
            return response()->json(['visits' => $visits]);
        }

        $query = Visit::with(['visitor', 'staff', 'category'])
            ->orderByDesc('check_in_at');

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('visit_number', 'like', "%{$s}%")
                    ->orWhereHas('visitor', fn ($vq) => $vq->where('name', 'like', "%{$s}%"))
                    ->orWhereHas('visitor', fn ($vq) => $vq->where('phone', 'like', "%{$s}%"))
                    ->orWhereHas('staff', fn ($vq) => $vq->where('name', 'like', "%{$s}%"));
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('visit_category_id')) {
            $query->where('visit_category_id', $request->visit_category_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('check_in_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('check_in_at', '<=', $request->date_to);
        }

        $visits = $query->paginate(15)->withQueryString();

        $staffs = Staff::active()->orderBy('name')->get();
        $categories = VisitCategory::active()->orderBy('name')->get();

        return view('internal.visitors.index', compact('visits', 'staffs', 'categories'));
    }

    public function create()
    {
        $staffs = Staff::active()->orderBy('name')->get();
        $categories = VisitCategory::active()->orderBy('name')->get();
        return view('internal.visitors.create', compact('staffs', 'categories'));
    }

    public function store(StoreInternalVisitRequest $request)
    {
        $visit = $this->service->register($request->validated());

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => 'visit',
            'subject_id' => $visit->id,
            'description' => "Registrasi kunjungan manual untuk {$visit->visitor->name} (Nomor: {$visit->visit_number}).",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.kunjungan.show', $visit)
            ->with('success', 'Kunjungan berhasil terdaftar.');
    }

    public function show(Visit $visit)
    {
        $visit->load(['visitor', 'staff', 'category', 'documents']);
        return view('internal.visitors.show', compact('visit'));
    }

    public function edit(Visit $visit)
    {
        $visit->load(['visitor', 'staff', 'category']);
        $staffs = Staff::active()->orderBy('name')->get();
        $categories = VisitCategory::active()->orderBy('name')->get();
        return view('internal.visitors.edit', compact('visit', 'staffs', 'categories'));
    }

    public function update(Request $request, Visit $visit)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'staff_id' => ['required', 'exists:staffs,id'],
            'visit_category_id' => ['required', 'exists:visit_categories,id'],
            'purpose' => ['required', 'string', 'max:1000'],
            'status' => ['required', 'in:checked_in,checked_out,cancelled'],
        ]);

        $oldStatus = $visit->status;
        $visit->visitor->update([
            'name' => $request->name,
            'organization' => $request->organization,
            'phone' => $request->phone,
        ]);
        $visit->update([
            'staff_id' => $request->staff_id,
            'visit_category_id' => $request->visit_category_id,
            'purpose' => $request->purpose,
            'status' => $request->status,
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => 'visit',
            'subject_id' => $visit->id,
            'description' => "Perbarui kunjungan {$visit->visit_number} (status: {$oldStatus} → {$request->status}).",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.kunjungan.show', $visit)
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Request $request, Visit $visit)
    {
        $visitNumber = $visit->visit_number;
        $visitorName = $visit->visitor->name;

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => 'visit',
            'subject_id' => $visit->id,
            'description' => "Hapus kunjungan {$visitNumber} untuk {$visitorName}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $visitor = $visit->visitor;
        $visit->delete();

        if ($visitor->visits()->count() === 0) {
            $visitor->delete();
        }

        return redirect()->route('internal.kunjungan.index')
            ->with('success', "Kunjungan {$visitNumber} berhasil dihapus.");
    }

    public function checkIn(Request $request, Visit $visit)
    {
        if ($visit->status !== 'checked_in') {
            $visit->update([
                'status' => 'checked_in',
                'check_in_at' => now(),
                'check_out_at' => null,
                'duration_minutes' => null,
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'check_in',
                'subject_type' => 'visit',
                'subject_id' => $visit->id,
                'description' => "Check-in manual untuk {$visit->visitor->name}.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->with('success', 'Check-in berhasil dicatat.');
        }

        return back()->with('warning', 'Kunjungan sudah dalam status check-in.');
    }

    public function checkOut(Request $request, Visit $visit)
    {
        if ($visit->status !== 'checked_out') {
            $checkOutAt = now();
            $duration = (int) $visit->check_in_at?->diffInMinutes($checkOutAt);

            $visit->update([
                'check_out_at' => $checkOutAt,
                'duration_minutes' => $duration,
                'status' => 'checked_out',
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'check_out',
                'subject_type' => 'visit',
                'subject_id' => $visit->id,
                'description' => "Check-out manual untuk {$visit->visitor->name}.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->with('success', 'Check-out berhasil dicatat.');
        }

        return back()->with('warning', 'Kunjungan sudah check-out.');
    }
}
