<?php $title = 'Manajemen Pengguna'; $breadcrumb = 'Manajemen Pengguna'; ?>
@extends('layouts.app')

@section('content')
<?php unset($title, $breadcrumb); ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#0F172A]">Manajemen Pengguna</h2>
                <p class="text-[#64748B] text-sm">Kelola akun internal dan role akses.</p>
            </div>
            <a href="{{ route('internal.users.create') }}"
               class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah User
            </a>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Nama</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Email</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B]">Role</th>
                        <th class="px-6 py-3 text-xs font-semibold text-[#64748B] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($users as $user)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-6 py-3 text-sm text-[#0F172A]">{{ $user->name }}</td>
                            <td class="px-6 py-3 text-sm text-[#64748B]">{{ $user->email }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-[#F8FAFC] text-[#64748B] text-xs font-semibold rounded capitalize">
                                    {{ $user->getRoleNames()->first() ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('internal.users.edit', $user) }}" class="text-sm text-blue-600 hover:underline mr-3">Edit</a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('internal.users.destroy', $user) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:underline" onclick="return confirm('Yakin?')">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-[#64748B]" colspan="4">Tidak ada user.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $users->links() }}
        </div>

    @push('scripts')
    <script>lucide.createIcons();</script>
    @endpush

@endsection
