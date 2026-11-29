<?php $title = 'Laporan'; $breadcrumb = 'Laporan'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <h2 class="text-xl font-bold text-[#0F172A] mb-6">Laporan &amp; Analitik Kunjungan</h2>
        <p class="text-[#64748B] text-sm mb-6">Buat laporan kunjungan dengan filter dan ekspor data.</p>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase">Total</p>
                <p class="text-2xl font-bold text-[#0F172A]">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase">Check-In</p>
                <p class="text-2xl font-bold text-[#0F172A]">{{ $stats['checked_in'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase">Check-Out</p>
                <p class="text-2xl font-bold text-[#0F172A]">{{ $stats['checked_out'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase">Rata-Rata Durasi</p>
                <p class="text-2xl font-bold text-[#0F172A]">{{ number_format($stats['avg_duration'] ?? 0, 1) }} menit</p>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm mb-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ old('date_from', request('date_from')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ old('date_to', request('date_to')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Nama Tamu</label>
                    <input type="text" name="visitor_name" value="{{ old('visitor_name', request('visitor_name')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Staf</label>
                    <select name="staff_id" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <option value="">Semua</option>
                        @foreach ($staffs as $s)
                            <option value="{{ $s->id }}" {{ request('staff_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Organisasi</label>
                    <input type="text" name="organization" value="{{ old('organization', request('organization')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Kategori</label>
                    <select name="visit_category_id" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <option value="">Semua</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" {{ request('visit_category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <option value="">Semua</option>
                        <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Check-In</option>
                        <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Check-Out</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="md:col-span-4 flex items-end gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('internal.laporan.export.csv', request()->query()) }}" class="px-5 py-2.5 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition">
                        <i data-lucide="download" class="w-4 h-4 mr-2"></i> Export CSV
                    </a>
                    <a href="{{ route('internal.laporan.export.pdf', request()->query()) }}" class="px-5 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition">
                        <i data-lucide="file-text" class="w-4 h-4 mr-2"></i> Export PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nomor</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nama Tamu</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Lembaga</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Yang Diunjungi</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Kategori</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Check-In</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Durasi</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($visits as $v)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-6 py-3 text-sm font-mono text-[#0F172A]">{{ $v->visit_number }}</td>
                            <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $v->visitor->name }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $v->visitor->organization ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $v->staff->name }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $v->category->name }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $v->check_in_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $v->duration_minutes ?? '-' }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 {{ $v->status === 'checked_in' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} text-xs font-semibold rounded capitalize">
                                    {{ $v->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-[#64748B]" colspan="8">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $visits->links() }}
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
