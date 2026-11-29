<x-public-layout title="Kartu Kunjungan">
    <div slot="styles">
        <style>
            .pass-card {
                width: 340px;
                min-height: 210px;
                background: #fff;
                border: 1px solid #E2E8F0;
                border-radius: 16px;
                box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
                overflow: hidden;
                position: relative;
            }
            .pass-header { background: #C2410C; color: white; padding: 16px; display: flex; justify-content: space-between; align-items: center; }
            .pass-body { padding: 16px; }
            .pass-field { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px; }
            .pass-label { color: #64748B; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
            .pass-value { font-weight: 600; color: #0F172A; }
            .pass-qr { text-align: center; margin-top: 12px; }
            .pass-status { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
            .status-checked-in { background: #D1FAE5; color: #065F46; }
            .no-print { display: none; }
            @media print {
                body { background: white !important; }
                .no-print { display: none !important; }
                .print-container { display: block; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: white; }
            }
        </style>
    </div>

    <div slot="content">
        <div class="max-w-md mx-auto px-6 py-12">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-8">
                <h2 class="text-xl font-bold text-[#0F172A] mb-6 flex items-center gap-2">
                    <i data-lucide="id-card" class="w-5 h-5 text-blue-600"></i> Kartu Kunjungan Digital
                </h2>

                <div class="flex justify-center mb-6">
                    <div class="pass-card">
                        <div class="pass-header">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-white/20 rounded flex items-center justify-center">
                                    <i data-lucide="school" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-sm">{{ config('services.school.name', 'Sekolah') }}</div>
                                    <div class="text-xs opacity-80">Kartu Kunjungan Tamu</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-sm">{{ $visit->visit_number }}</div>
                            </div>
                        </div>
                        <div class="pass-body">
                            <div class="pass-field">
                                <span class="pass-label">Nama Tamu</span>
                                <span class="pass-value">{{ $visit->visitor->name }}</span>
                            </div>
                            <div class="pass-field">
                                <span class="pass-label">Lembaga</span>
                                <span class="pass-value">{{ $visit->visitor->organization ?? '-' }}</span>
                            </div>
                            <div class="pass-field">
                                <span class="pass-label">Yang Diunjungi</span>
                                <span class="pass-value">{{ $visit->staff->name }}</span>
                            </div>
                            <div class="pass-field">
                                <span class="pass-label">Kategori</span>
                                <span class="pass-value">{{ $visit->category->name }}</span>
                            </div>
                            <div class="pass-field">
                                <span class="pass-label">Tanggal</span>
                                <span class="pass-value">{{ $visit->check_in_at?->format('d/m/Y') }}</span>
                            </div>
                            <div class="pass-field">
                                <span class="pass-label">Check-In</span>
                                <span class="pass-value">{{ $visit->check_in_at?->format('H:i:s') }}</span>
                            </div>
                            <div class="pass-qr">
                                <div class="text-xs text-[#64748B] mb-2">Scan untuk verifikasi</div>
                                <svg id="qrcode" class="w-24 h-24 mx-auto"></svg>
                            </div>
                            <span class="pass-status status-checked-in">AKTIF</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 justify-center">
                    <button onclick="window.print()"
                            class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2 no-print">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Kartu
                    </button>
                    <a href="{{ route('pas.pdf', $visit) }}"
                       class="px-6 py-2.5 bg-[#E2E8F0] text-[#64748B] rounded-lg font-medium hover:bg-[#CBD5E1] transition flex items-center gap-2">
                        <i data-lucide="download" class="w-4 h-4"></i> Unduh PDF
                    </a>
                    <a href="{{ route('welcome') }}"
                       class="px-6 py-2.5 border border-[#E2E8F0] text-[#64748B] rounded-lg font-medium hover:bg-[#F8FAFC] transition flex items-center gap-2">
                        <i data-lucide="home" class="w-4 h-4"></i> Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div slot="scripts">
        <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
        <script>
            lucide.createIcons();
            new QRCode(document.getElementById('qrcode'), {
                text: '{{ $visit->qr_token }}',
                width: 128,
                height: 128,
                colorDark: '#0F172A',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });
        </script>
    </div>
</x-public-layout>
