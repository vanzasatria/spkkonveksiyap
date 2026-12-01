<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK YAP KONVEKSI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes floatUp {
            0% { transform: translateY(100vh) scale(0.8); opacity: 0; }
            15% { opacity: 0.35; }
            85% { opacity: 0.35; }
            100% { transform: translateY(-20vh) scale(1.15); opacity: 0; }
        }
        .floating-circle {
            position: absolute;
            bottom: -150px;
            border-radius: 9999px;
            background: radial-gradient(circle at 30% 30%, rgba(91, 181, 183, 0.45), rgba(13, 139, 141, 0.15));
            animation: floatUp linear infinite;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-[#075E60] min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    {{-- Animated Floating Circles --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="floating-circle w-24 h-24 left-[8%]" style="animation-duration: 14s; animation-delay: 0s;"></div>
        <div class="floating-circle w-40 h-40 left-[22%]" style="animation-duration: 20s; animation-delay: 2s;"></div>
        <div class="floating-circle w-16 h-16 left-[38%]" style="animation-duration: 12s; animation-delay: 4s;"></div>
        <div class="floating-circle w-32 h-32 left-[55%]" style="animation-duration: 18s; animation-delay: 1s;"></div>
        <div class="floating-circle w-48 h-48 left-[72%]" style="animation-duration: 22s; animation-delay: 3s;"></div>
        <div class="floating-circle w-20 h-20 left-[88%]" style="animation-duration: 15s; animation-delay: 5s;"></div>
        <div class="floating-circle w-28 h-28 left-[15%]" style="animation-duration: 17s; animation-delay: 7s;"></div>
        <div class="floating-circle w-36 h-36 left-[65%]" style="animation-duration: 19s; animation-delay: 6s;"></div>
    </div>

    <div class="w-full max-w-md bg-white rounded-lg border border-teal-100 shadow-lg p-8 relative z-10">
        <div class="mb-6">
            <p class="text-xs font-semibold text-[#0D8B8D] uppercase tracking-wider">YAP KONVEKSI</p>
            <h1 class="text-xl font-bold text-gray-900 mt-1">SPK Pemilihan Supplier Kain</h1>
            <p class="text-sm text-gray-500 mt-1">Masuk ke dashboard administrasi metode AHP-TOPSIS</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@yapkonveksi.com') }}" required autofocus
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D8B8D]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D8B8D]">
            </div>
            <div class="flex items-center justify-between">
                <label class="inline-flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#0D8B8D] mr-2">
                    Ingat saya
                </label>
            </div>
            <button type="submit"
                    class="w-full bg-[#0D8B8D] hover:bg-[#09696B] text-white font-medium py-2.5 px-4 rounded-md text-sm transition-colors">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-gray-400 text-center">
            SPK YAP KONVEKSI &middot; Metode AHP-TOPSIS
        </div>
    </div>
</body>
</html>
