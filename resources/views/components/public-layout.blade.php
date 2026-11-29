<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<body class="bg-orange-muda text-[#0F172A] min-h-screen">

    <div class="mx-auto w-full max-w-6xl px-4 pt-4">
        <button type="button" data-back-button onclick="goBack()" class="flex items-center gap-2 px-3 py-2 bg-white border border-[#E2E8F0] shadow-sm rounded-lg text-[#64748B] hover:bg-[#F8FAFC] hover:text-blue-600 transition" aria-label="Kembali">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span class="hidden sm:inline text-sm font-medium">Kembali</span>
        </button>
    </div>

    {{ $slot ?? '' }}
    @yield('content')

    <script>
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '{{ route('welcome') }}';
            }
        }

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
