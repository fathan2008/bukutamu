<?php $title = 'Dashboard'; $breadcrumb = 'Dashboard'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <!-- Statistic Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Total Visitor Hari Ini</p>
                <p class="text-3xl font-bold text-[#0F172A] mt-2">{{ $totalVisitorsToday }}</p>
                <p class="text-xs text-[#64748B] mt-1">Check-in hari ini</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Aktif Sekarang</p>
                <p class="text-3xl font-bold text-[#0F172A] mt-2">{{ $activeVisitors }}</p>
                <p class="text-xs text-[#64748B] mt-1">Sedang di dalam sekolah</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Selesai Hari Ini</p>
                <p class="text-3xl font-bold text-[#0F172A] mt-2">{{ $completedVisitsToday }}</p>
                <p class="text-xs text-[#64748B] mt-1">Check-out hari ini</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Total Bulan Ini</p>
                <p class="text-3xl font-bold text-[#0F172A] mt-2">{{ $totalVisitsThisMonth }}</p>
                <p class="text-xs text-[#64748B] mt-1">Sejak awal bulan</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Rata-Rata Durasi</p>
                <p class="text-3xl font-bold text-[#0F172A] mt-2">{{ number_format($avgDuration ?? 0, 1) }} menit</p>
                <p class="text-xs text-[#64748B] mt-1">Kunjungan selesai</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Daily Chart -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-[#E2E8F0] shadow-sm p-6">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-6 flex items-center gap-2">
                    <i data-lucide="activity" class="w-4 h-4 text-blue-600"></i> Tren Kunjungan Harian (7 Hari Terakhir)
                </h3>
                <canvas id="dailyChart" class="w-full h-48"></canvas>
            </div>

            <!-- Category Distribution -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm p-6">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-6">Distribusi Kategori Kunjungan</h3>
                <div class="space-y-3">
                    @foreach ($categoryDistribution as $cat)
                        <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9] last:border-0">
                            <span class="text-sm text-[#64748B]">{{ $cat->category }}</span>
                            <span class="text-sm font-semibold text-[#0F172A]">{{ $cat->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Monthly Chart -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-[#E2E8F0] shadow-sm p-6">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-6 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-blue-600"></i> Tren Kunjungan Bulanan (12 Bulan Terakhir)
                </h3>
                <canvas id="monthlyChart" class="w-full h-48"></canvas>
            </div>

            <!-- Top Staff -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm p-6">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-6">Staf Paling Sering Dikunjungi</h3>
                <div class="space-y-3">
                    @foreach ($topStaff as $staff)
                        <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9] last:border-0">
                            <span class="text-sm text-[#64748B]">{{ $staff->staff }}</span>
                            <span class="text-sm font-semibold text-[#0F172A]">{{ $staff->total }} kali</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Live Visitor Monitoring -->
        <div class="mt-8 bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#0F172A] flex items-center gap-2">
                    <i data-lucide="user-check" class="w-4 h-4 text-blue-600"></i> Pemantau Tamu Aktif (Real-Time)
                </h3>
                <span class="text-xs text-[#64748B]">Diperbarui otomatis setiap 30 detik</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nama Tamu</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Lembaga</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Yang Diunjungi</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Tujuan</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Check-In</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Durasi</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Status</th>
                        </tr>
                    </thead>
                    <tbody id="live-visitors-body">
                        @forelse ($liveVisitors as $visit)
                            <tr class="border-b border-[#F1F5F9] hover:bg-[#F8FAFC] transition">
                                <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $visit->visitor->name }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->visitor->organization ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->staff->name }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B] max-w-[200px] truncate">{{ $visit->purpose }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $visit->check_in_at?->format('H:i:s') }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]" id="duration-{{ $visit->id }}">0 menit</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded">Check-In</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-6 py-8 text-center text-[#64748B]">Tidak ada tamu aktif saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            lucide.createIcons();

            // Daily Chart
            const dailyCtx = document.getElementById('dailyChart').getContext('2d');
            new Chart(dailyCtx, {
                type: 'line',
                data: {
                    labels: {{ json_encode($dailyChart->pluck('date')->toArray()) }},
                    datasets: [{
                        label: 'Kunjungan',
                        data: {{ json_encode($dailyChart->pluck('total')->toArray()) }},
                        borderColor: '#C2410C',
                        backgroundColor: 'rgba(194, 65, 12, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });

            // Monthly Chart
            const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: {{ json_encode($monthlyChart->pluck('month')->toArray()) }},
                    datasets: [{
                        label: 'Kunjungan',
                        data: {{ json_encode($monthlyChart->pluck('total')->toArray()) }},
                        backgroundColor: '#C2410C',
                        borderRadius: 6
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });

            // Live visitor polling
            function refreshLiveVisitors() {
                fetch('{{ route('internal.kunjungan.index') }}?live=1')
                    .then(r => r.json())
                    .then(data => {
                        const body = document.getElementById('live-visitors-body');
                        body.innerHTML = '';
                        data.visits.forEach(v => {
                            const row = document.createElement('tr');
                            row.className = 'border-b border-[#F1F5F9] hover:bg-[#F8FAFC] transition';
                            const checkIn = new Date(v.check_in_at);
                            const now = new Date();
                            const mins = Math.floor((now - checkIn) / 60000);
                            row.innerHTML = `
                                <td class="px-6 py-3 text-sm text-[#0F172A]">${v.visitor.name}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">${v.visitor.organization || '-'}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">${v.staff.name}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B] max-w-[200px] truncate">${v.purpose}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">${v.check_in_at}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">${mins} menit</td>
                                <td class="px-6 py-3"><span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded">Check-In</span></td>
                            `;
                            body.appendChild(row);
                        });
                    });
            }
            setInterval(refreshLiveVisitors, 30000);
        </script>
    @endpush

@endsection
