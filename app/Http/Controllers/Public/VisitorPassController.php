<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;

class VisitorPassController extends Controller
{
    public function show(Visit $visit)
    {
        $visit->load(['visitor', 'staff', 'category']);
        return view('public.pass', compact('visit'));
    }

    public function pdf(Visit $visit)
    {
        $visit->load(['visitor', 'staff', 'category']);
        $pdf = Pdf::loadView('public.pass-pdf', compact('visit'))->setPaper('a4', 'portrait');
        return $pdf->download("pas-kunjungan-{$visit->visit_number}.pdf");
    }
}
