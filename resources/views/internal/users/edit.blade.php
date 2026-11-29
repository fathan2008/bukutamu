<?php $title = 'Edit User'; $breadcrumb = 'Edit User'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="max-w-lg mx-auto">
            <h2 class="text-xl font-bold text-[#0F172A] mb-6">Edit User</h2>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <form action="{{ route('internal.users.update', $user) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Kata Sandi (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Role <span class="text-red-500">*</span></label>
                            <select name="role" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                                @foreach ($roles as $r)
                                    <option value="{{ $r->name }}" {{ old('role', $user->getRoleNames()->first()) == $r->name ? 'selected' : '' }}>{{ ucfirst($r->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-[#E2E8F0] flex gap-3">
                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">Simpan</button>
                        <a href="{{ route('internal.users.index') }}" class="px-6 py-3 border border-[#E2E8F0] text-[#64748B] font-semibold rounded-lg hover:bg-[#F8FAFC] transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
