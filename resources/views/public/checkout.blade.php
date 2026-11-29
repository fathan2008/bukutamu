<x-public-layout title="Check-Out Tamu">
    <div slot="content">
        <div class="max-w-3xl mx-auto px-6 py-8">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-8 md:p-12">
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-[#0F172A] mb-2 flex items-center gap-2">
                        <i data-lucide="log-out" class="w-6 h-6 text-blue-600"></i>
                        Check-Out Tamu
                    </h1>
                    <p class="text-[#64748B]">Masukkan nomor kunjungan untuk melakukan check-out.</p>
                </div>

                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-[#64748B] mb-1">Nomor kunjungan</label>
                        <input type="text" name="visit_number"
                               class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                               placeholder="Contoh: VIS-20261129-0001" required>
                    </div>
                    <button type="submit"
                            class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Cari &amp; Check-Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-public-layout>
