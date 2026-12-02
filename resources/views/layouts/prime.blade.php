<!doctype html>
<html lang="{{ app()->getLocale() === 'uz_cyrl' ? 'uz' : app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#3B3FD9">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Prime Scholar">
    <title>@yield('title', 'Prime Scholar — Enterprise Super-App')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink antialiased min-h-screen">
@php
    $user = auth()->user();
    $branchesList = \App\Models\Branch::orderBy('id')->get();
    $selectedBranchId = session('ps_branch_id');
    $curRoute = request()->route()?->getName() ?? '';
@endphp

<!-- Mobile Swipeable Navigation Drawer (Modern Web Guidance: Top-layer <dialog> + scroll-snap) -->
<dialog class="Drawer no-print" id="ps-mobile-drawer" aria-label="Asosiy menyu">
    <div class="Drawer-scroller">
        <aside class="Drawer-sheet">
            @include('components.ps-sidebar-nav', ['isDrawer' => true])
        </aside>
    </div>
</dialog>

<div class="min-h-screen flex">
    <!-- Desktop Persistent Sidebar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-72 lg:fixed lg:inset-y-0 bg-white border-r border-line no-print z-30">
        @include('components.ps-sidebar-nav', ['isDrawer' => false])
    </aside>

    <!-- Main Workspace Column -->
    <div class="flex-1 lg:pl-72 flex flex-col min-w-0 ps-has-bottom-nav">
        <!-- Top Enterprise Bar -->
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-line no-print">
            <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="ps-drawer-open" type="button" aria-label="Menyu" aria-expanded="false" aria-controls="ps-mobile-drawer"
                            class="lg:hidden w-10 h-10 rounded-xl border border-line flex items-center justify-center text-ink hover:bg-canvas shrink-0">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-extrabold tracking-tight text-ink truncate">@yield('page_title', 'Direktor paneli')</h1>
                        @hasSection('page_subtitle')
                            <p class="hidden sm:block text-xs text-ink-muted truncate">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    <!-- Multi-Branch Switcher -->
                    <form method="POST" action="{{ route('branch.switch') }}" class="hidden md:block">
                        @csrf
                        <select name="branch_id" onchange="this.form.submit()" aria-label="Filialni tanlash"
                                class="text-xs font-bold bg-canvas border border-line rounded-full py-1.5 pl-3.5 pr-8 text-ink focus:border-indigoBrand focus:ring-0">
                            <option value="">@pst('all_branches')</option>
                            @foreach($branchesList as $br)
                                <option value="{{ $br->id }}" @selected((string)$selectedBranchId === (string)$br->id)>{{ $br->name }}</option>
                            @endforeach
                        </select>
                    </form>

                    <!-- Install PWA Button (hidden until Web Install API or beforeinstallprompt is available) -->
                    <button type="button" data-install-app hidden
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-indigoBrand text-white text-xs font-bold hover:bg-indigoBrand-dark transition">
                        📲 Ilovani o'rnatish
                    </button>
                    <span data-install-status role="status" class="visually-hidden"></span>

                    <!-- Offline Mode Toggle & Live Sync Pill -->
                    <button type="button" onclick="window.PrimeOffline.toggleSimulatedOffline()" data-offline-pill
                            title="Oflayn rejimni yoqish / sinxronlash"
                            class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-canvas border border-line text-xs font-bold text-ink hover:border-indigoBrand/40 transition">
                        <span data-offline-dot class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span data-offline-label>@pst('offline_ready')</span>
                    </button>

                    <!-- Language Switcher (UZ Lat / UZ Cyrl / RU / EN) -->
                    <form method="POST" action="{{ route('locale.switch') }}">
                        @csrf
                        <select name="locale" onchange="this.form.submit()" aria-label="Tilni tanlash"
                                class="text-xs font-bold bg-canvas border border-line rounded-full py-1.5 pl-3 pr-7 text-ink focus:border-indigoBrand focus:ring-0">
                            @foreach($supportedLocales as $lCode => $lName)
                                <option value="{{ $lCode }}" @selected(app()->getLocale() === $lCode)>{{ $lName }}</option>
                            @endforeach
                        </select>
                    </form>

                    <!-- User Profile & Logout -->
                    @if($user)
                        <div class="flex items-center gap-2 pl-2 border-l border-line">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-extrabold shrink-0"
                                 style="background: {{ $user->avatar_color ?? '#3B3FD9' }}">
                                {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                            </div>
                            <div class="hidden xl:block leading-tight">
                                <div class="text-xs font-bold text-ink">{{ $user->name }}</div>
                                <div class="text-[11px] font-semibold text-indigoBrand capitalize">{{ $user->role }}</div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" title="@pst('logout')" class="w-8 h-8 rounded-lg hover:bg-canvas flex items-center justify-center text-ink-muted hover:text-ink">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </header>

        <!-- Flash Banners -->
        <div class="px-4 sm:px-6 lg:px-8 pt-4 space-y-2 no-print">
            @if(session('success'))
                <div role="status" class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emeraldTone text-sm font-semibold">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold opacity-70 hover:opacity-100">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold opacity-70 hover:opacity-100">✕</button>
                </div>
            @endif
            @if($errors->any())
                <div role="alert" class="px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <div class="font-bold mb-1">Xatoliklar aniqlandi:</div>
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Body -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-5 max-w-[1440px] w-full mx-auto">
            @yield('content')
        </main>
    </div>
</div>

<!-- D2-Mobile Exact Indigo Bottom Navigation Bar (Phones & Small Tablets) -->
<nav aria-label="Mobil pastki navigatsiya" class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-line px-2 py-2 pb-[max(0.6rem,env(safe-area-inset-bottom))] flex justify-around items-center no-print">
    @php
        $bottomTabs = [
            ['route' => 'admin.dashboard', 'label' => 'Bosh', 'icon' => 'M3 11l9-7 9 7v9H3z'],
            ['route' => 'admin.billing', 'label' => 'Moliya', 'icon' => 'M3 6h18v12H3zM3 10h18M7 15h3'],
            ['route' => 'admin.schedule', 'label' => 'Jadval', 'icon' => 'M3 5h18v16H3zM3 10h18M8 3v4M16 3v4'],
            ['route' => 'ai.studio', 'label' => 'AI', 'icon' => 'M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8z'],
            ['route' => 'portal.index', 'label' => 'Portal', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.5-6 8-6s8 2 8 6'],
        ];
    @endphp
    @foreach($bottomTabs as $tab)
        @php $isAct = $curRoute === $tab['route']; @endphp
        <a href="{{ route($tab['route']) }}"
           class="flex flex-col items-center justify-center gap-1 min-w-[58px] min-h-[46px] rounded-xl text-[11px] {{ $isAct ? 'text-indigoBrand font-extrabold' : 'text-ink-muted font-semibold' }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isAct ? '2.1' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="{{ $tab['icon'] }}"></path>
            </svg>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>

@stack('scripts')
</body>
</html>
