<?php $title = 'Edit Staf'; $breadcrumb = 'Edit Staf'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="max-w-lg mx-auto">
            <h2 class="text-xl font-bold text-[#0F172A] mb-6">Edit Staf</h2>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <form action="{{ route('internal.staff.update', $staff) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">NIP</label>
                            <input type="text" name="nip" value="{{ old('nip', $staff->nip) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $staff->name) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Jabatan <span class="text-red-500">*</span></label>
                            <input type="text" name="position" value="{{ old('position', $staff->position) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Departemen</label>
                            <input type="text" name="department" value="{{ old('department', $staff->department) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Nomor Telepon</label>
                            <input type="tel" name="phone" value="{{ old('phone', $staff->phone) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $staff->email) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Foto Saat Ini</label>
                            @if ($staff->photo_path)
                                <img src="{{ asset('storage/' . $staff->photo_path) }}" class="w-24 h-24 object-cover rounded border border-[#E2E8F0] mb-2">
                            @endif
                            <input type="file" name="photo" accept="image/*"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1" {{ $staff->is_active ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                            <label class="text-sm text-[#64748B]">Aktif</label>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-[#E2E8F0] flex gap-3">
                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">Simpan</button>
                        <a href="{{ route('internal.staff.index') }}" class="px-6 py-3 border border-[#E2E8F0] text-[#64748B] font-semibold rounded-lg hover:bg-[#F8FAFC] transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
