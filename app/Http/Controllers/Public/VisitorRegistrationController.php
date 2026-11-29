<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitorRegistrationRequest;
use App\Http\Services\VisitorRegistrationService;
use App\Models\Staff;
use App\Models\VisitCategory;
use App\Models\Visit;

class VisitorRegistrationController extends Controller
{
    protected VisitorRegistrationService $service;

    public function __construct(VisitorRegistrationService $service)
    {
        $this->service = $service;
    }

    public function create()
    {
        $categories = VisitCategory::active()->orderBy('name')->get();
        $staffs = Staff::active()->orderBy('name')->get();

        return view('public.register', compact('categories', 'staffs'));
    }

    public function store(StoreVisitorRegistrationRequest $request)
    {
        $visit = $this->service->register($request->validated());

        return redirect()
            ->route('registrasi.confirmation', $visit)
            ->with('success', 'Pendaftaran berhasil. Silakan tunggu konfirmasi kunjungan.');
    }

    public function confirmation(Visit $visit)
    {
        $visit->load(['visitor', 'staff', 'category']);
        return view('public.confirmation', compact('visit'));
    }
}
