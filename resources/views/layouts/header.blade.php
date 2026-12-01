<header class="bg-gradient-to-r from-[#0B7A7C] via-[#0D8B8D] to-[#139FA1] text-white border-b border-white/10 px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between sticky top-0 z-20 shadow-sm">
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-1.5 rounded-md text-teal-50 hover:bg-white/15">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        {{-- Breadcrumb --}}
        <nav class="text-xs sm:text-sm text-teal-100 flex items-center gap-1.5">
            <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Yap Konveksi</a>
            <span class="opacity-60">/</span>
            <span class="text-white font-semibold">@yield('breadcrumb', 'Dashboard')</span>
        </nav>
    </div>

    <div class="flex items-center gap-3 text-xs sm:text-sm">
        {{-- Notifications dropdown --}}
        @php
            $unreadNotifications = \App\Models\Notification::unread()->latest()->take(5)->get();
            $unreadCount = $unreadNotifications->count();
        @endphp
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-full text-white font-medium flex items-center gap-1.5 transition-colors">
                <i data-lucide="bell" class="w-3.5 h-3.5"></i>
                <span class="text-xs">Notifikasi ({{ $unreadCount }})</span>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak
                 class="absolute right-0 mt-2 w-80 bg-white text-gray-800 border border-gray-200 rounded-xl shadow-xl py-2 z-50">
                <div class="px-4 py-2 border-b border-gray-100 font-semibold text-xs text-gray-700">Notifikasi Sistem</div>
                @forelse ($unreadNotifications as $notif)
                    <div class="px-4 py-2.5 border-b border-gray-50 hover:bg-teal-50/40 transition-colors">
                        <p class="text-xs font-semibold text-gray-800">{{ $notif->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $notif->message }}</p>
                    </div>
                @empty
                    <div class="px-4 py-3 text-xs text-gray-500">Tidak ada notifikasi baru.</div>
                @endforelse
            </div>
        </div>

        {{-- Admin profile dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-full text-white font-medium flex items-center gap-1.5 transition-colors">
                <i data-lucide="user" class="w-3.5 h-3.5"></i>
                <span class="text-xs">{{ auth()->user()->name ?? 'Admin' }}</span>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-teal-100"></i>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak
                 class="absolute right-0 mt-2 w-48 bg-white text-gray-800 border border-gray-200 rounded-xl shadow-xl py-1 z-50">
                <div class="px-4 py-2.5 border-b border-gray-100">
                    <p class="text-xs font-semibold text-gray-800">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[11px] text-gray-500">{{ auth()->user()->email ?? '' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
