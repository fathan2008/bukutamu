<x-public-layout title="Konfirmasi Pendaftaran">
    <div slot="content">
        <div class="max-w-2xl mx-auto px-6 py-12">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-8 md:p-12 text-center">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#0F172A] mb-3">Pendaftaran Berhasil</h1>
                <p class="text-[#64748B] mb-8">Terima kasih telah mendaftar kunjungan. Berikut detail kunjungan Anda:</p>

                <div class="space-y-4 text-left mb-8">
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Nama</span>
                        <span class="font-semibold text-[#0F172A]">{{ $visit->visitor->name }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Nomor Kunjungan</span>
                        <span class="font-mono font-semibold text-blue-600 text-sm">{{ $visit->visit_number }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Yang Diunjungi</span>
                        <span class="font-semibold text-[#0F172A]">{{ $visit->staff->name }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Waktu Kedatangan</span>
                        <span class="font-semibold text-[#0F172A]">{{ $visit->check_in_at?->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Status</span>
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded">Check-In</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('pas.show', $visit) }}"
                       class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition flex items-center gap-2">
                        <i data-lucide="id-card" class="w-4 h-4"></i> Lihat Kartu Kunjungan
                    </a>
                    <a href="{{ route('welcome') }}"
                       class="px-6 py-3 bg-white border border-[#E2E8F0] shadow-sm text-[#64748B] font-semibold rounded-xl hover:bg-[#F8FAFC] transition flex items-center gap-2">
                        <i data-lucide="home" class="w-4 h-4"></i> Kembali ke Beranda
                    </a>
                </div>

                <div class="mt-10 pt-6 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
                    <p>Notifikasi telah dikirim secara otomatis kepada {{ $visit->staff->name }} melalui email dan WhatsApp.</p>
                    <p>Simpan nomor kunjungan atau tampilkan QR Code saat melakukan check-out.</p>
                </div>
            </div>
        </div>
    </div>

    <div slot="scripts">
        <script>
            lucide.createIcons();
        </script>
    </div>
</x-public-layout>
