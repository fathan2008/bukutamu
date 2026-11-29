<?php $title = 'Notifikasi'; $breadcrumb = 'Notifikasi'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <h2 class="text-xl font-bold text-[#0F172A] mb-6">Log Notifikasi</h2>
        <p class="text-[#64748B] text-sm mb-6">Riwayat pengiriman notifikasi WhatsApp dan Email kepada staf.</p>

        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Waktu</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Saluran</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Penerima</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nomor Kunjungan</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Status</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Pesan</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Error</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($notifications as $n)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $n->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ ucfirst($n->channel) }}</td>
                            <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $n->recipient }}</td>
                            <td class="px-6 py-3 text-sm font-mono text-[#0F172A]">{{ $n->visit->visit_number ?? '-' }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 {{ $n->status === 'sent' ? 'bg-green-100 text-green-700' : ($n->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }} text-xs font-semibold rounded capitalize">
                                    {{ $n->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-sm text-[#64748B] max-w-[300px] truncate">{{ $n->message }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B] text-red-600">{{ $n->error ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-[#64748B]" colspan="7">Belum ada notifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $notifications->links() }}
        </div>

        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
            <strong>Catatan simulasi:</strong> Jika kredensial WhatsApp/API tidak dikonfigurasi, sistem berjalan dalam mode simulasi. Notifikasi tidak benar-benar terkirim ke luar namun dicatat sebagai "simulated".
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
