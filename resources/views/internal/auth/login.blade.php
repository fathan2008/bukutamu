<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/orange-theme.css') }}" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-orange-muda min-h-screen flex items-center justify-center">

    <div class="max-w-md w-full px-6 py-12 mx-auto">
        <a href="{{ route('welcome') }}" data-back-button class="mb-4 flex items-center gap-2 px-3 py-2 bg-white border border-[#E2E8F0] shadow-sm rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition" aria-label="Kembali">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span class="text-sm font-medium">Kembali</span>
        </a>

        <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-8 md:p-12">
            <div class="text-center mb-8">
                <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="book-open" class="w-6 h-6 text-white"></i>
                </div>
                <h2 class="text-xl font-bold text-[#0F172A]">Masuk</h2>
                <p class="text-[#64748B] text-sm">Masuk ke sistem manajemen kunjungan sekolah</p>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6">
                    <ul class="list-disc list-inside sm:list-outside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('internal.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-[#64748B] mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                           placeholder="admin@sekolah.sch.id" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#64748B] mb-1">Kata Sandi</label>
                    <input type="password" name="password"
                           class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                           placeholder="••••••••" required>
                </div>
                <button type="submit"
                        class="w-full px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                    Masuk
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-[#E2E8F0] text-center">
                <p class="text-sm text-[#64748B]">Akun default:<br>
                <span class="block text-xs text-[#0F172A]">Admin: admin@sekolah.sch.id / password<br>
                Petugas: receptionist@sekolah.sch.id / password</span></p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
