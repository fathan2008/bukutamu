<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\VisitCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VisitCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = VisitCategory::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == '1');
        }
        $categories = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('internal.kategori.index', compact('categories'));
    }

    public function create()
    {
        return view('internal.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:visit_categories'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $category = VisitCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => 'visit_category',
            'subject_id' => $category->id,
            'description' => "Tambah kategori kunjungan {$request->name}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(VisitCategory $category)
    {
        return view('internal.kategori.edit', compact('category'));
    }

    public function update(Request $request, VisitCategory $category)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:visit_categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => 'visit_category',
            'subject_id' => $category->id,
            'description' => "Perbarui kategori {$category->name}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('internal.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, VisitCategory $category)
    {
        if ($category->visits()->exists()) {
            $category->update(['is_active' => false]);
            return redirect()->route('internal.kategori.index')->with('success', 'Kategori dinonaktifkan (memiliki riwayat kunjungan).');
        }
        $category->delete();
        return redirect()->route('internal.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
