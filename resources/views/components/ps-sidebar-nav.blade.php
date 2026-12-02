@php
    $user = auth()->user();
    $role = $user?->role;
    $curRoute = request()->route()?->getName() ?? '';

    $navGroups = [];

    if (in_array($role, ['director', 'admin'], true)) {
        $navGroups[] = [
            'label' => \App\Services\LocaleService::translate('director_section'),
            'items' => [
                ['route' => 'admin.dashboard', 'label' => \App\Services\LocaleService::translate('nav.overview'), 'icon' => 'M3 11l9-7 9 7v9H3z'],
                ['route' => 'admin.branches', 'label' => \App\Services\LocaleService::translate('nav.branches'), 'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
                ['route' => 'admin.schedule', 'label' => \App\Services\LocaleService::translate('nav.schedule'), 'icon' => 'M3 5h18v16H3zM3 10h18M8 3v4M16 3v4'],
                ['route' => 'admin.billing', 'label' => \App\Services\LocaleService::translate('nav.billing'), 'icon' => 'M3 6h18v12H3zM3 10h18M7 15h3'],
                ['route' => 'admin.hr', 'label' => \App\Services\LocaleService::translate('nav.hr'), 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.5-6 8-6s8 2 8 6'],
                ['route' => 'admin.logistics', 'label' => \App\Services\LocaleService::translate('nav.logistics'), 'icon' => 'M4 17h16M6 17V7h12v10M8 20v-3M16 20v-3M9 11h6'],
                ['route' => 'admin.users', 'label' => \App\Services\LocaleService::translate('nav.users', 'Foydalanuvchilar'), 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M8.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M20 8v6M23 11h-6'],
                ['route' => 'admin.audit', 'label' => \App\Services\LocaleService::translate('nav.audit'), 'icon' => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z'],
            ],
        ];
        $navGroups[] = [
            'label' => 'AI · Do\'kon · Dizayn',
            'items' => [
                ['route' => 'ai.studio', 'label' => \App\Services\LocaleService::translate('nav.ai_studio'), 'icon' => 'M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8z'],
                ['route' => 'gamification.index', 'label' => \App\Services\LocaleService::translate('nav.gamification'), 'icon' => 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z'],
                ['route' => 'mobile.designs', 'label' => \App\Services\LocaleService::translate('nav.mobile_designs'), 'icon' => 'M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm5 16h.01'],
            ],
        ];
    } elseif ($role === 'teacher') {
        $navGroups[] = [
            'label' => \App\Services\LocaleService::translate('teacher_section'),
            'items' => [
                ['route' => 'teacher.attendance', 'label' => \App\Services\LocaleService::translate('nav.teacher_attendance'), 'icon' => 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11'],
                ['route' => 'teacher.gradebook', 'label' => \App\Services\LocaleService::translate('nav.teacher_gradebook'), 'icon' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20M4 4.5A2.5 2.5 0 0 1 6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5z'],
                ['route' => 'teacher.homework', 'label' => \App\Services\LocaleService::translate('nav.teacher_homework'), 'icon' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 13h8M8 17h5'],
                ['route' => 'teacher.communication', 'label' => \App\Services\LocaleService::translate('nav.teacher_behavior'), 'icon' => 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'],
                ['route' => 'ai.studio', 'label' => \App\Services\LocaleService::translate('nav.ai_studio'), 'icon' => 'M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8z'],
                ['route' => 'gamification.index', 'label' => \App\Services\LocaleService::translate('nav.gamification'), 'icon' => 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z'],
            ],
        ];
    } elseif (in_array($role, ['parent', 'student'], true)) {
        $navGroups[] = [
            'label' => $role === 'parent' ? 'Ota-ona Kabineti' : 'O\'quvchi Kabineti',
            'items' => [
                ['route' => 'portal.index', 'label' => \App\Services\LocaleService::translate('nav.portal'), 'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8'],
                ['route' => 'gamification.index', 'label' => \App\Services\LocaleService::translate('nav.gamification'), 'icon' => 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z'],
                ['route' => 'mobile.designs', 'label' => \App\Services\LocaleService::translate('nav.mobile_designs'), 'icon' => 'M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm5 16h.01'],
            ],
        ];
    } else {
        $navGroups[] = [
            'label' => 'Prime Scholar',
            'items' => [
                ['route' => 'landing', 'label' => 'Bosh sahifa', 'icon' => 'M3 11l9-7 9 7v9H3z'],
                ['route' => 'mobile.designs', 'label' => \App\Services\LocaleService::translate('nav.mobile_designs'), 'icon' => 'M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm5 16h.01'],
                ['route' => 'login', 'label' => 'Kirish', 'icon' => 'M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3'],
            ],
        ];
    }
@endphp

<div class="flex flex-col h-full">
    <div class="px-5 py-5 border-b border-line flex items-center justify-between gap-2">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-[10px] bg-indigoBrand flex items-center justify-center shrink-0">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 9l10-5 10 5-10 5zM6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5M22 9v6"></path>
                </svg>
            </div>
            <div>
                <div class="text-[16px] font-extrabold tracking-tight text-ink leading-tight">Prime Scholar</div>
                <div class="text-[11px] font-bold text-indigoBrand uppercase tracking-wider">{{ $role ? ucfirst($role) . ' Panel' : 'Enterprise OS' }}</div>
            </div>
        </a>
        @if(!empty($isDrawer))
            <button id="ps-drawer-close" type="button" autofocus aria-label="Menyuni yopish" class="w-9 h-9 rounded-xl border border-line flex items-center justify-center text-ink-muted hover:bg-canvas">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        @endif
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5" aria-label="Asosiy navigatsiya">
        @foreach($navGroups as $group)
            <div>
                <div class="px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-ink-muted">{{ $group['label'] }}</div>
                <ul class="space-y-1">
                    @foreach($group['items'] as $item)
                        @php $active = $curRoute === $item['route']; @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                               @if($active) aria-current="page" @endif
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-semibold transition {{ $active ? 'bg-indigoBrand text-white shadow-sm' : 'text-ink-muted hover:bg-canvas hover:text-ink' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0">
                                    <path d="{{ $item['icon'] }}"></path>
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    @if($user)
        <div class="p-4 border-t border-line bg-canvas/60 space-y-2">
            <div class="text-xs font-extrabold text-ink truncate">{{ $user->name }}</div>
            <div class="text-[11px] text-ink-muted truncate">{{ $user->email }}</div>
            <div class="flex items-center justify-between pt-1">
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-indigoBrand-soft text-indigoBrand-dark uppercase">{{ $user->role }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-red-600 hover:underline">@pst('logout')</button>
                </form>
            </div>
        </div>
    @endif
</div>
