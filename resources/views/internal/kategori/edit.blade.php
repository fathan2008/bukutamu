<?php $title = 'Edit Kategori'; $breadcrumb = 'Edit Kategori'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="max-w-lg mx-auto">
            <h2 class="text-xl font-bold text-[#0F172A] mb-6">Edit Kategori</h2>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <form action="{{ route('internal.kategori.update', $category) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Deskripsi</label>
                            <textarea name="description" rows="2"
                                      class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description', $category->description) }}</textarea>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                            <label class="text-sm text-[#64748B]">Aktif</label>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-[#E2E8F0] flex gap-3">
                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">Simpan</button>
                        <a href="{{ route('internal.kategori.index') }}" class="px-6 py-3 border border-[#E2E8F0] text-[#64748B] font-semibold rounded-lg hover:bg-[#F8FAFC] transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
