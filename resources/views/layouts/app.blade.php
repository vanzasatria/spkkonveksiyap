<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPK YAP KONVEKSI') - Sistem Pendukung Keputusan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: {
                            50: '#effafa',
                            100: '#d7f2f2',
                            600: '#109B9D',
                            700: '#0D8B8D',
                            800: '#09696B',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
        @keyframes appFloatUp {
            0% { transform: translateY(100vh) scale(0.85); opacity: 0; }
            20% { opacity: 0.45; }
            80% { opacity: 0.45; }
            100% { transform: translateY(-20vh) scale(1.1); opacity: 0; }
        }
        .app-bg-circle {
            position: absolute;
            bottom: -160px;
            border-radius: 9999px;
            background: radial-gradient(circle at 30% 30%, rgba(13, 139, 141, 0.16), rgba(91, 181, 183, 0.05));
            animation: appFloatUp linear infinite;
        }
    </style>
</head>
<body class="bg-[#EEF5F5] text-gray-900 font-sans antialiased relative overflow-x-hidden" x-data="{ sidebarOpen: false }">
    {{-- Animated Floating Circles Background --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="app-bg-circle w-28 h-28 left-[18%]" style="animation-duration: 18s; animation-delay: 0s;"></div>
        <div class="app-bg-circle w-44 h-44 left-[36%]" style="animation-duration: 24s; animation-delay: 3s;"></div>
        <div class="app-bg-circle w-20 h-20 left-[54%]" style="animation-duration: 16s; animation-delay: 5s;"></div>
        <div class="app-bg-circle w-36 h-36 left-[72%]" style="animation-duration: 21s; animation-delay: 1s;"></div>
        <div class="app-bg-circle w-48 h-48 left-[86%]" style="animation-duration: 26s; animation-delay: 4s;"></div>
    </div>

    <div class="min-h-screen flex relative z-10">
        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 bg-gray-900/50 z-30 lg:hidden" x-cloak></div>

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            @include('layouts.header')

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-md text-sm flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
