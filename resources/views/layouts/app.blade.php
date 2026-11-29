<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/orange-theme.css') }}" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-orange-muda text-[#0F172A] min-h-screen overflow-x-hidden">

    <div id="sidebar-backdrop"
         onclick="toggleSidebar(false)"
         class="hidden fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden"></div>

    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#E2E8F0] transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:shadow-none lg:border-r lg:border-[#E2E8F0]">
        <div class="flex items-center justify-between h-16 px-4 border-b border-[#E2E8F0]">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                </div>
                <span class="font-bold text-lg text-[#0F172A] tracking-tight">SCHOOL<br><span class="text-xs text-[#64748B]">GUESTBOOK</span></span>
            </div>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1 text-[#64748B] hover:text-blue-600" aria-label="Tutup menu">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="mt-4 px-2 space-y-1">
            <div class="px-3 mb-2">
                <h3 class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Navigasi</h3>
            </div>
            <a href="{{ route('internal.dashboard') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('internal.kunjungan.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.kunjungan.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="user-check" class="w-5 h-5"></i><span>Data Kunjungan</span>
            </a>
            <a href="{{ route('internal.kunjungan.create') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition">
                <i data-lucide="user-plus" class="w-5 h-5"></i><span>Registrasi Tamu</span>
            </a>
            <a href="{{ route('internal.laporan.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.laporan.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i><span>Laporan</span>
            </a>
            <a href="{{ route('internal.staff.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.staff.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="users" class="w-5 h-5"></i><span>Guru &amp; Staf</span>
            </a>
            <a href="{{ route('internal.kategori.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.kategori.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="tag" class="w-5 h-5"></i><span>Kategori Kunjungan</span>
            </a>
            @can('manage users')
            <a href="{{ route('internal.users.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.users.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="user-cog" class="w-5 h-5"></i><span>Manajemen Pengguna</span>
            </a>
            @endcan
            <a href="{{ route('internal.notifikasi.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.notifikasi.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="bell" class="w-5 h-5"></i><span>Notifikasi</span>
            </a>
            <a href="{{ route('internal.activity-logs.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.activity-logs.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="activity" class="w-5 h-5"></i><span>Activity Logs</span>
            </a>
            <a href="{{ route('internal.pengaturan.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition {{ request()->routeIs('internal.pengaturan.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i data-lucide="settings" class="w-5 h-5"></i><span>Pengaturan</span>
            </a>
            <div class="px-3 mb-2 mt-6">
                <h3 class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Akun</h3>
            </div>
            <a href="{{ route('internal.logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#64748B] hover:bg-red-50 hover:text-red-600 transition">
                <i data-lucide="log-out" class="w-5 h-5"></i><span>Keluar</span>
            </a>
        </div>
        </nav>
    </aside>

    <form id="logout-form" action="{{ route('internal.logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <div class="lg:pl-64">
    <header class="sticky top-0 z-40 bg-white border-b border-[#E2E8F0]">
        <div class="flex items-center gap-3 px-4 h-16 sm:px-6 lg:px-12">
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 text-[#64748B] hover:text-blue-600" aria-label="Buka menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <button type="button" data-back-button onclick="goBack()" class="flex items-center gap-2 px-3 py-2 bg-white border border-[#E2E8F0] shadow-sm rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition" aria-label="Kembali">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline text-sm font-medium">Kembali</span>
                </button>
            </div>
            <div class="hidden lg:flex flex-1 items-center gap-2 text-xs text-[#64748B]">
                <a href="{{ route('internal.dashboard') }}" class="hover:text-blue-600">Beranda</a>
                <span>/</span>
                <span class="text-[#0F172A] font-medium">{{ $breadcrumb ?? 'Dashboard' }}</span>
            </div>
            <div class="flex items-center gap-4 ml-auto">
                <button class="relative p-2 text-[#64748B] hover:text-blue-600">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
                <div class="relative group">
                    <button class="flex items-center gap-2 px-3 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#E2E8F0] text-[#64748B] transition">
                        <span class="w-8 h-8 rounded-full bg-[#E2E8F0] flex items-center justify-center text-[10px] text-[#64748B]"><i data-lucide="user" class="w-4 h-4"></i></span>
                        <span class="text-sm font-medium text-[#0F172A] hidden sm:block">{{ optional(Auth::user())->name ?? 'Pengguna' }}</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-[#64748B]"></i>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white border border-[#E2E8F0] rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity py-2">
                        <div class="px-4 py-2 border-b border-[#E2E8F0]">
                            <p class="text-xs font-medium text-[#0F172A]">{{ optional(Auth::user())->name ?? 'Pengguna' }}</p>
                            <p class="text-xs text-[#64748B] capitalize">{{ auth()->user()?->getRoleNames()->first() ?? '-' }}</p>
                        </div>
                        <a href="{{ route('internal.logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="block px-4 py-2 text-sm text-[#64748B] hover:bg-red-50 hover:text-red-600 transition">
                            Keluar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="p-4 lg:p-6 min-h-screen">
        <div class="mx-auto w-full max-w-7xl">
            @yield('content')
        </div>
    </main>
    </div>

    <script>
        function toggleSidebar(open = true) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        }

        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '{{ route('internal.dashboard') }}';
            }
        }

        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
