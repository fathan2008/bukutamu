<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VisitsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::with(['visitor', 'staff', 'category']);

        // Filters
        if ($request->filled('date_from')) {
            $query->whereDate('check_in_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('check_in_at', '<=', $request->date_to);
        }
        if ($request->filled('visitor_name')) {
            $query->whereHas('visitor', fn ($q) => $q->where('name', 'like', "%{$request->visitor_name}%"));
        }
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('organization')) {
            $query->whereHas('visitor', fn ($q) => $q->where('organization', 'like', "%{$request->organization}%"));
        }
        if ($request->filled('visit_category_id')) {
            $query->where('visit_category_id', $request->visit_category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $visits = $query->orderByDesc('check_in_at')->paginate(20)->withQueryString();

        $staffs = \App\Models\Staff::active()->orderBy('name')->get();
        $categories = \App\Models\VisitCategory::active()->orderBy('name')->get();

        // Stats
        $stats = [
            'total' => $visits->total(),
            'checked_in' => $query->clone()->where('status', 'checked_in')->count(),
            'checked_out' => $query->clone()->where('status', 'checked_out')->count(),
            'avg_duration' => $query->clone()->where('status', 'checked_out')->whereNotNull('duration_minutes')->avg('duration_minutes'),
        ];

        return view('internal.laporan.index', compact('visits', 'staffs', 'categories', 'stats', 'request'));
    }

    public function exportCsv(Request $request)
    {
        return Excel::download(new VisitsExport($request->all()), 'laporan-kunjungan.csv');
    }

    public function exportPdf(Request $request)
    {
        $query = Visit::with(['visitor', 'staff', 'category']);
        if ($request->filled('date_from')) {
            $query->whereDate('check_in_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('check_in_at', '<=', $request->date_to);
        }
        if ($request->filled('visitor_name')) {
            $query->whereHas('visitor', fn ($q) => $q->where('name', 'like', "%{$request->visitor_name}%"));
        }
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('organization')) {
            $query->whereHas('visitor', fn ($q) => $q->where('organization', 'like', "%{$request->organization}%"));
        }
        if ($request->filled('visit_category_id')) {
            $query->where('visit_category_id', $request->visit_category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $visits = $query->orderByDesc('check_in_at')->get();

        $pdf = Pdf::loadView('internal.laporan.pdf', compact('visits', 'request'))
            ->setPaper('a4', 'portrait');
        return $pdf->download('laporan-kunjungan.pdf');
    }
}
