<x-public-layout title="Selamat Datang">
    <div slot="styles">
        <style>
            .glass { background: rgba(255,255,255,0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.3); }
        </style>
    </div>

    <div slot="content">
        <!-- Hero -->
        <div class="relative h-[60vh] lg:h-[70vh] flex items-center justify-center overflow-hidden">
            <img src="{{ asset('images/foto-sekolah-dwiguna.jpeg') }}"
                 alt="Gedung SMK TI Dwiguna"
                 class="absolute inset-0 w-full h-full object-cover -z-10 opacity-90"/>
            <div class="absolute inset-0 bg-black/20 -z-5"></div>
            <div class="text-center px-4 text-white z-10 max-w-2xl">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4 tracking-tight">SCHOOL GUESTBOOK</h1>
                <p class="text-lg lg:text-xl text-blue-50 mb-8">Sistem Manajemen Kunjungan Tamu Sekolah Digital</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('registrasi.create') }}"
                       class="px-6 py-3 bg-white text-blue-700 font-semibold rounded-lg hover:bg-blue-50 transition shadow-lg">
                        <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i>Daftar Kunjungan
                    </a>
                    <a href="{{ route('checkout.index') }}"
                       class="px-6 py-3 border border-white text-white font-semibold rounded-lg hover:bg-white/10 transition">
                        <i data-lucide="log-out" class="w-5 h-5 mr-2"></i>Check-Out
                    </a>
                    <a href="{{ route('internal.login') }}"
                       class="px-6 py-3 border border-white text-white font-semibold rounded-lg hover:bg-white/10 transition">
                        <i data-lucide="log-in" class="w-5 h-5 mr-2"></i>Masuk Admin / Petugas
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Sekolah -->
        <div class="max-w-6xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="p-6 rounded-xl bg-white border border-[#E2E8F0] shadow-sm">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <i data-lucide="school" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-semibold text-[#0F172A]">{{ config('services.school.name', 'Sekolah') }}</h3>
                    <p class="text-[#64748B] text-sm mt-2">{{ config('services.school.address', 'SMK TI Dwiguna Jalan Raya Citayam 16444 Bojong Pondok Terong West Java') }}</p>
                </div>
                <div class="p-6 rounded-xl bg-white border border-[#E2E8F0] shadow-sm">
                    <div class="w-10 h-10 bg-orange-100 text-orange-700 rounded-lg flex items-center justify-center mb-4">
                        <i data-lucide="phone" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-semibold text-[#0F172A]">Kontak</h3>
                    <p class="text-[#64748B] text-sm mt-2">{{ config('services.school.phone', '085693421227') }}</p>
                </div>
                <div class="p-6 rounded-xl bg-white border border-[#E2E8F0] shadow-sm">
                    <div class="w-10 h-10 bg-orange-100 text-orange-700 rounded-lg flex items-center justify-center mb-4">
                        <i data-lucide="clock" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-semibold text-[#0F172A]">Jam Operasional</h3>
                    <p class="text-[#64748B] text-sm mt-2">Senin - Jumat, 07:00 - 15:00 WIB</p>
                </div>
            </div>

            <!-- Panduan -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm p-8">
                <h2 class="text-xl font-bold text-[#0F172A] mb-6 flex items-center gap-2">
                    <i data-lucide="info" class="w-5 h-5 text-blue-600"></i> Panduan Registrasi Tamu
                </h2>
                <ol class="list-decimal list-inside space-y-4 text-[#64748B]">
                    <li>Isi formulir pendaftaran dengan data lengkap dan benar.</li>
                    <li>Buat tanda tangan digital.</li>
                    <li>Setuju dengan kebijakan privasi sebelum mengirimkan.</li>
                    <li>Setelah terdaftar, Anda akan menerima nomor kunjungan dan QR Code.</li>
                    <li>Tunjukkan QR Code saat check-out untuk mencatat waktu keluar.</li>
                </ol>
            </div>
        </div>
    </div>

    <div slot="scripts">
        <script>
            lucide.createIcons();
        </script>
    </div>
</x-public-layout>
