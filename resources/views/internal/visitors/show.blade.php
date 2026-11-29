<?php $title = 'Detail Kunjungan'; $breadcrumb = 'Detail Kunjungan'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#0F172A]">Detail Kunjungan</h2>
                <p class="text-[#64748B] text-sm">Nomor: {{ $visit->visit_number }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('internal.kunjungan.index') }}" class="px-5 py-2.5 bg-white border border-[#E2E8F0] shadow-sm text-[#64748B] rounded-lg font-medium hover:bg-[#F8FAFC] transition flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
                </a>
                @if ($visit->status === 'checked_in')
                    <form action="{{ route('internal.kunjungan.checkout', $visit) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex items-center gap-2" onclick="return confirm('Yakin check-out?')">
                            <i data-lucide="log-out" class="w-4 h-4"></i> Check-Out
                        </button>
                    </form>
                @endif
                <a href="{{ route('internal.kunjungan.edit', $visit) }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2">
                    <i data-lucide="edit" class="w-4 h-4"></i> Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Info -->
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-4">Informasi Tamu</h3>
                <div class="space-y-3">
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Nama</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->visitor->name }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Lembaga</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->visitor->organization ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Telepon</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->visitor->phone }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Yang Diunjungi</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->staff->name }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Kategori</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->category->name }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Tujuan</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->purpose }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Status</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded">{{ $visit->status }}</span>
                    </div>
                </div>
            </div>

            <!-- Timestamps -->
            <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-4">Waktu Kunjungan</h3>
                <div class="space-y-3">
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Check-In</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->check_in_at?->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Check-Out</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->check_out_at?->format('d/m/Y H:i:s') ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-[#F8FAFC] rounded-lg border border-[#E2E8F0]">
                        <span class="text-[#64748B] text-sm">Durasi</span>
                        <span class="text-sm text-[#0F172A]">{{ $visit->duration_minutes ?? '-' }} menit</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        @if ($visit->documents->count() > 0)
            <div class="mt-6 bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm">
                <h3 class="text-sm font-semibold text-[#0F172A] mb-4">Dokumen (Foto &amp; Tanda Tangan)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($visit->documents as $doc)
                        <div class="border border-[#E2E8F0] rounded-lg p-3">
                            <div class="text-xs font-semibold text-[#64748B] mb-2 uppercase">{{ $doc->type }}</div>
                            <img src="{{ asset('storage/' . $doc->path) }}"
                                 alt="{{ $doc->type }}"
                                 class="w-full h-32 object-cover rounded border border-[#E2E8F0]">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    @push('scripts')
        <script>
            lucide.createIcons();
        </script>
    @endpush

@endsection
