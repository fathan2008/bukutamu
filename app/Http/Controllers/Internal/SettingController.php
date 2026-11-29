<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'school_name' => config('services.school.name'),
            'school_address' => config('services.school.address'),
            'school_phone' => config('services.school.phone'),
            'school_email' => config('services.school.email'),
            'school_logo_path' => config('services.school.logo_path'),
            'whatsapp_enabled' => config('services.whatsapp.enabled'),
            'notification_simulation' => env('NOTIFICATION_SIMULATION', true),
        ];
        return view('internal.pengaturan.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_address' => ['nullable', 'string'],
            'school_phone' => ['nullable', 'string'],
            'school_email' => ['nullable', 'email'],
            'whatsapp_enabled' => ['boolean'],
            'notification_simulation' => ['boolean'],
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => 'setting',
            'subject_id' => 0,
            'description' => 'Perbarui pengaturan aplikasi.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Pengaturan berhasil diperbarui (simulasi; ubah .env untuk persisten).');
    }
}
