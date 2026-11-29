<?php $title = 'Activity Logs'; $breadcrumb = 'Activity Logs'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <h2 class="text-xl font-bold text-[#0F172A] mb-6">Activity Logs</h2>
        <p class="text-[#64748B] text-sm mb-6">Riwayat aktivitas penting dalam sistem (audit trail).</p>

        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Waktu</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">User</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Aksi</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Subjek</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Deskripsi</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $log->user?->name ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B] capitalize">{{ $log->action }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $log->subject_type ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B] max-w-[300px] truncate">{{ $log->description ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-[#64748B]" colspan="6">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $logs->links() }}
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
