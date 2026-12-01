<aside id="sidebar"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-gradient-to-b from-[#0B7A7C] via-[#075557] to-[#043739] text-white border-r border-white/10 flex flex-col justify-between transition-transform duration-200 ease-in-out shadow-xl">

    <div>
        {{-- Brand Header (Cohesive gradient, no jarring white box) --}}
        <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-white/25 to-white/10 border border-white/25 flex items-center justify-center shadow-inner shrink-0">
                    <i data-lucide="layers" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold tracking-wide text-white leading-tight">YAP KONVEKSI</h1>
                    <p class="text-[10px] font-medium text-teal-200 uppercase tracking-wider mt-0.5">SPK Pemilihan Supplier</p>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-md text-teal-100 hover:bg-white/15">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        {{-- Navigation --}}
        <div class="px-3 py-5">
            <p class="px-3 text-[10px] font-semibold text-teal-200/70 uppercase tracking-widest mb-3">MENU UTAMA</p>
            <nav class="space-y-1.5">
                @php
                    $menus = [
                        ['num' => '01', 'icon' => 'layout-dashboard', 'label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard*'],
                        ['num' => '02', 'icon' => 'users', 'label' => 'Data Supplier', 'route' => 'suppliers.index', 'pattern' => 'suppliers*'],
                        ['num' => '03', 'icon' => 'database', 'label' => 'Master Data', 'route' => 'master.index', 'pattern' => 'master*'],
                        ['num' => '04', 'icon' => 'sliders-horizontal', 'label' => 'Perhitungan AHP', 'route' => 'ahp.index', 'pattern' => 'ahp*'],
                        ['num' => '05', 'icon' => 'shopping-bag', 'label' => 'Pesanan & Perangkingan TOPSIS', 'route' => 'orders.index', 'pattern' => 'orders*|recommendations*'],
                        ['num' => '06', 'icon' => 'git-compare', 'label' => 'What-If Analysis', 'route' => 'whatif.index', 'pattern' => 'what-if*'],
                        ['num' => '07', 'icon' => 'file-text', 'label' => 'Riwayat & Laporan', 'route' => 'history.index', 'pattern' => 'history*'],
                    ];
                @endphp

                @foreach ($menus as $menu)
                    @php $isActive = request()->is($menu['pattern']); @endphp
                    <a href="{{ route($menu['route']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all duration-150 {{ $isActive ? 'bg-gradient-to-r from-white/25 to-white/10 text-white font-semibold border border-white/25 shadow-sm' : 'text-teal-100/85 hover:bg-white/10 hover:text-white font-medium border border-transparent' }}">
                        <i data-lucide="{{ $menu['icon'] }}" class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-teal-200/80' }}"></i>
                        <span class="leading-snug flex-1">{{ $menu['label'] }}</span>
                        <span class="text-[10px] font-mono opacity-60">{{ $menu['num'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- Bottom Section --}}
    <div class="p-4 border-t border-white/10 space-y-3 bg-black/10">
        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 border border-white/15">
            <p class="text-[10px] font-semibold text-teal-200 uppercase tracking-wider mb-1">ALUR KEPUTUSAN</p>
            <p class="text-xs text-teal-50/90 leading-relaxed">
                Pesanan &rarr; Bobot AHP<br>
                &rarr; Ranking TOPSIS &rarr; Keputusan
            </p>
        </div>

        <div class="flex items-center justify-between pt-1">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-[11px] font-bold">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <p class="text-xs font-medium text-teal-50 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Logout" class="text-xs text-teal-200 hover:text-white font-medium flex items-center gap-1 px-2 py-1 rounded hover:bg-white/10 transition-colors">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>
