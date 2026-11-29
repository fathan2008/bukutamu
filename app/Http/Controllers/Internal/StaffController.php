<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%")
                ->orWhere('nip', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%");
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == '1');
        }
        $staffs = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('internal.staff.index', compact('staffs'));
    }

    public function create()
    {
        return view('internal.staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => ['nullable', 'string', 'max:50', 'unique:staffs'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:staffs'],
            'photo' => ['nullable', 'file', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $data = $request->only(['nip', 'name', 'position', 'department', 'phone', 'email']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('staff_photos', 'local');
        }

        $staff = Staff::create($data);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => 'staff',
            'subject_id' => $staff->id,
            'description' => "Tambah staf {$data['name']}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.staff.index')->with('success', 'Staf berhasil ditambahkan.');
    }

    public function edit(Staff $staff)
    {
        return view('internal.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'nip' => ['nullable', 'string', 'max:50', 'unique:staffs,nip,' . $staff->id],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:staffs,email,' . $staff->id],
            'photo' => ['nullable', 'file', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $data = $request->only(['nip', 'name', 'position', 'department', 'phone', 'email']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            if ($staff->photo_path) {
                Storage::disk('local')->delete($staff->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('staff_photos', 'local');
        }

        $staff->update($data);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => 'staff',
            'subject_id' => $staff->id,
            'description' => "Perbarui staf {$staff->name}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.staff.index')->with('success', 'Staf berhasil diperbarui.');
    }

    public function destroy(Request $request, Staff $staff)
    {
        // Soft deactivate instead of hard delete if has visits
        if ($staff->visits()->exists()) {
            $staff->update(['is_active' => false]);
            \App\Models\ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'update',
                'subject_type' => 'staff',
                'subject_id' => $staff->id,
                'description' => "Nonaktifkan staf {$staff->name} (memiliki riwayat kunjungan).",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            return redirect()->route('internal.staff.index')->with('success', 'Staf dinonaktifkan (memiliki riwayat kunjungan).');
        }

        $name = $staff->name;
        $staffId = $staff->id;
        $staff->delete();

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => 'staff',
            'subject_id' => $staffId,
            'description' => "Hapus staf {$name}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.staff.index')->with('success', 'Staf berhasil dihapus.');
    }
}
