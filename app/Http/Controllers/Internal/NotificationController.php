<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Visit;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('visit.visitor', 'visit.staff')
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('internal.notifikasi.index', compact('notifications'));
    }
}
