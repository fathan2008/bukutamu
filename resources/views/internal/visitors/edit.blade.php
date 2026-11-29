<?php $title = 'Edit Kunjungan'; $breadcrumb = 'Edit Kunjungan'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="max-w-2xl mx-auto">
            <h2 class="text-xl font-bold text-[#0F172A] mb-6">Edit Kunjungan</h2>
            <p class="text-[#64748B] text-sm mb-6">Nomor: {{ $visit->visit_number }}</p>

            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <form action="{{ route('internal.kunjungan.update', $visit) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $visit->visitor->name) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Lembaga / Instansi</label>
                            <input type="text" name="organization" value="{{ old('organization', $visit->visitor->organization) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Nomor Telepon <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" value="{{ old('phone', $visit->visitor->phone) }}"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Yang Diunjungi <span class="text-red-500">*</span></label>
                            <select name="staff_id" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="">Pilih staf...</option>
                                @foreach ($staffs as $s)
                                    <option value="{{ $s->id }}" {{ old('staff_id', $visit->staff_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Kategori Kunjungan <span class="text-red-500">*</span></label>
                            <select name="visit_category_id" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="">Pilih kategori...</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}" {{ old('visit_category_id', $visit->visit_category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Tujuan Kunjungan <span class="text-red-500">*</span></label>
                            <textarea name="purpose" rows="3"
                                      class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none"
                                      required>{{ old('purpose', $visit->purpose) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#64748B] mb-1">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="checked_in" {{ old('status', $visit->status) == 'checked_in' ? 'selected' : '' }}>Check-In</option>
                                <option value="checked_out" {{ old('status', $visit->status) == 'checked_out' ? 'selected' : '' }}>Check-Out</option>
                                <option value="cancelled" {{ old('status', $visit->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-[#E2E8F0] flex gap-3">
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('internal.kunjungan.show', $visit) }}"
                           class="px-6 py-3 border border-[#E2E8F0] text-[#64748B] font-semibold rounded-lg hover:bg-[#F8FAFC] transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    @push('scripts')
        <script>
            lucide.createIcons();
        </script>
    @endpush

@endsection
