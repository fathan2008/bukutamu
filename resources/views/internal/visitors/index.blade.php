<?php $title = 'Data Kunjungan'; $breadcrumb = 'Data Kunjungan'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#0F172A]">Data Kunjungan</h2>
                <p class="text-[#64748B] text-sm">Kelola dan pantau semua kunjungan tamu ke sekolah.</p>
            </div>
            <a href="{{ route('internal.kunjungan.create') }}"
               class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Registrasi Manual
            </a>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                           placeholder="Nama, nomor, telepon...">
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
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Staf</label>
                    <select name="staff_id" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <option value="">Semua</option>
                        @foreach ($staffs as $s)
                            <option value="{{ $s->id }}" {{ request('staff_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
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
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Rentang Tanggal</label>
                    <div class="flex gap-2">
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                               class="w-1/2 px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                               class="w-1/2 px-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                    </div>
                </div>
                <div class="md:col-span-4 flex items-end gap-2">
                    <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Terapkan
                    </button>
                    <a href="{{ route('internal.kunjungan.index') }}"
                       class="px-5 py-2.5 bg-[#F8FAFC] text-[#64748B] rounded-lg font-medium hover:bg-[#E2E8F0] transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nomor Kunjungan</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nama Tamu</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Lembaga</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Telepon</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Yang Diunjungi</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Kategori</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Check-In</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Check-Out</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Durasi</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Status</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($visits as $visit)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="px-6 py-3 text-sm font-mono text-[#0F172A]">{{ $visit->visit_number }}</td>
                                <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $visit->visitor->name }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->visitor->organization ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->visitor->phone }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->staff->name }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->category->name }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->check_in_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->check_out_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->duration_minutes ?? '-' }} menit</td>
                                <td class="px-6 py-3">
                                    @php
                                        $badge = ['checked_in' => 'bg-blue-100 text-blue-700', 'checked_out' => 'bg-green-100 text-green-700', 'cancelled' => 'bg-red-100 text-red-700'][$visit->status] ?? 'bg-gray-100 text-gray-700';
                                        $label = ['checked_in' => 'Check-In', 'checked_out' => 'Check-Out', 'cancelled' => 'Dibatalkan'][$visit->status] ?? $visit->status;
                                    @endphp
                                    <span class="px-2 py-1 {{ $badge }} text-xs font-semibold rounded">{{ $label }}</span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('internal.kunjungan.show', $visit) }}"
                                       class="text-sm text-blue-600 hover:underline mr-3">Detail</a>
                                    @if ($visit->status === 'checked_in')
                                        <form action="{{ route('internal.kunjungan.checkout', $visit) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-sm text-red-600 hover:underline" onclick="return confirm('Yakin ingin check-out?')">Check-Out</button>
                                        </form>
                                    @else
                                        <form action="{{ route('internal.kunjungan.checkin', $visit) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-sm text-blue-600 hover:underline">Check-In</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-6 py-8 text-center text-[#64748B]" colspan="11">Tidak ada data kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $visits->links() }}
        </div>

    @push('scripts')
        <script>
            lucide.createIcons();
        </script>
    @endpush

@endsection
