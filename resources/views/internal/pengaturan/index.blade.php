<?php $title = 'Pengaturan'; $breadcrumb = 'Pengaturan'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <h2 class="text-xl font-bold text-[#0F172A] mb-6">Pengaturan Aplikasi</h2>
        <p class="text-[#64748B] text-sm mb-6">Konfigurasi identitas sekolah dan perilaku notifikasi.</p>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm max-w-2xl">
            <form method="POST">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-[#64748B] mb-1">Nama Sekolah <span class="text-red-500">*</span></label>
                        <input type="text" name="school_name" value="{{ $settings['school_name'] }}"
                               class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#64748B] mb-1">Alamat Sekolah</label>
                        <input type="text" name="school_address" value="{{ $settings['school_address'] }}"
                               class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#64748B] mb-1">Telepon Sekolah</label>
                        <input type="text" name="school_phone" value="{{ $settings['school_phone'] }}"
                               class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#64748B] mb-1">Email Sekolah</label>
                        <input type="email" name="school_email" value="{{ $settings['school_email'] }}"
                               class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="whatsapp_enabled" value="1" {{ $settings['whatsapp_enabled'] ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                        <label class="text-sm text-[#64748B]">Aktifkan integrasi WhatsApp (perlu kredensial API)</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="notification_simulation" value="1" {{ $settings['notification_simulation'] ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                        <label class="text-sm text-[#64748B]">Mode simulasi notifikasi (hidupkan jika tidak ada kredensial API)</label>
                    </div>
                </div>
                <div class="mt-8 pt-6 border-t border-[#E2E8F0]">
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">Simpan Pengaturan</button>
                </div>
            </form>
        </div>

        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
            <strong>Penting:</strong> Pengaturan disimpan melalui file <code>.env</code> dan <code>config/services.php</code>. Form ini mencatat aktivitas perubahan sebagai audit log. Untuk perubahan persistens, edit langsung file konfigurasi di server.
        </div>
    @push('scripts')
    @endpush

@endsection
