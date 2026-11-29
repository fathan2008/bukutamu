<?php $title = 'Kategori Kunjungan'; $breadcrumb = 'Kategori Kunjungan'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#0F172A]">Kategori Kunjungan</h2>
                <p class="text-[#64748B] text-sm">Kelola kategori jenis kunjungan tamu.</p>
            </div>
            <a href="{{ route('internal.kategori.create') }}"
               class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Kategori
            </a>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nama</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Slug</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Deskripsi</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Status</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($categories as $cat)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $cat->name }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B] font-mono">{{ $cat->slug }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $cat->description ?? '-' }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 {{ $cat->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} text-xs font-semibold rounded">
                                    {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('internal.kategori.edit', $cat) }}" class="text-sm text-blue-600 hover:underline mr-3">Edit</a>
                                <form action="{{ route('internal.kategori.destroy', $cat) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:underline" onclick="return confirm('Yakin?')">
                                        {{ $cat->is_active ? 'Nonaktifkan' : 'Hapus' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-[#64748B]" colspan="5">Tidak ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $categories->links() }}
        </div>
    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
