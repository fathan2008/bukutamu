<x-public-layout title="Check-Out Berhasil">
    <div slot="content">
        <div class="max-w-2xl mx-auto px-6 py-12">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-8 md:p-12 text-center">
                <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="log-out" class="w-8 h-8"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#0F172A] mb-3">Check-Out Berhasil</h1>
                <p class="text-[#64748B] mb-8">Terima kasih telah mengunjungi. Kunjungan Anda telah dicatat selesai.</p>

                <div class="space-y-4 text-left mb-8">
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Nama Tamu</span>
                        <span class="font-semibold text-[#0F172A]">{{ $visit->visitor->name }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Nomor Kunjungan</span>
                        <span class="font-mono font-semibold text-blue-600 text-sm">{{ $visit->visit_number }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Waktu Check-Out</span>
                        <span class="font-semibold text-[#0F172A]">{{ $visit->check_out_at?->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Durasi Kunjungan</span>
                        <span class="font-semibold text-[#0F172A]">{{ $visit->duration_minutes }} menit</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Status</span>
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded">Check-Out</span>
                    </div>
                </div>

                <a href="{{ route('welcome') }}"
                   class="px-6 py-3 bg-white border border-[#E2E8F0] shadow-sm text-[#64748B] font-semibold rounded-xl hover:bg-[#F8FAFC] transition flex items-center gap-2 mx-auto">
                    <i data-lucide="home" class="w-4 h-4"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <div slot="scripts">
        <script>
            lucide.createIcons();
        </script>
    </div>
</x-public-layout>
