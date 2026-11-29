<?php $title = 'Guru & Staf'; $breadcrumb = 'Guru & Staf'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#0F172A]">Guru &amp; Staf</h2>
                <p class="text-[#64748B] text-sm">Kelola data guru, kepala sekolah, dan staf administrasi.</p>
            </div>
            <a href="{{ route('internal.staff.create') }}"
               class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Staf
            </a>
        </div>

        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] shadow-sm mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div class="md:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Cari nama, NIP, email...">
                </div>
                <div class="flex gap-2">
                    <select name="is_active" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    <button type="submit" class="px-5 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Foto</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nama</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">NIP</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Jabatan</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Departemen</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Telepon</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Email</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Status</th>
                            <th class="px-6 py-3 text-xs font-semibold text-[#64748B] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($staffs as $staff)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="px-6 py-3">
                                    @if ($staff->photo_path)
                                        <img src="{{ asset('storage/' . $staff->photo_path) }}" class="w-8 h-8 rounded-full object-cover border border-[#E2E8F0]">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-[#E2E8F0] flex items-center justify-center text-[10px] text-[#64748B]">
                                            <i data-lucide="user" class="w-4 h-4"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $staff->name }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $staff->nip ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $staff->position }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $staff->department ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $staff->phone ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm text-[#64748B]">{{ $staff->email ?? '-' }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 {{ $staff->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} text-xs font-semibold rounded">
                                        {{ $staff->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('internal.staff.edit', $staff) }}" class="text-sm text-blue-600 hover:underline mr-3">Edit</a>
                                    <form action="{{ route('internal.staff.destroy', $staff) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:underline" onclick="return confirm('Yakin ingin menghapus/menonaktifkan staf ini?')">
                                            {{ $staff->is_active ? 'Nonaktifkan' : 'Hapus' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-6 py-8 text-center text-[#64748B]" colspan="9">Tidak ada data staf.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $staffs->links() }}
        </div>

    @push('scripts')
    <script>
        lucide.createIcons();
    </script>
    @endpush

@endsection
