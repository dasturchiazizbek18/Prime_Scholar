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
    <meta name="apple-mobile-web-app-title" content="Prime Scholar">
    <title>Prime Scholar — Indigo Enterprise Super-App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink antialiased">

<!-- Top Indigo Enterprise Header (Matching D2-Web) -->
<header class="bg-white border-b border-line sticky top-0 z-30">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-8 lg:px-10 py-4 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-[10px] bg-indigoBrand flex items-center justify-center">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 9l10-5 10 5-10 5zM6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5M22 9v6"></path>
                </svg>
            </div>
            <span class="text-[18px] font-extrabold tracking-tight text-ink">Prime Scholar</span>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-[15px] font-medium text-ink-muted" aria-label="Bosh sahifa menyusi">
            <a href="#imkoniyatlar" class="hover:text-indigoBrand transition">@pst('features')</a>
            <a href="#ai-modullar" class="hover:text-indigoBrand transition">AI Modullar</a>
            <a href="{{ route('mobile.designs') }}" class="text-indigoBrand font-bold hover:text-indigoBrand-dark transition">Mobil Ilova Dizaynlari</a>
            <a href="#xavfsizlik" class="hover:text-indigoBrand transition">@pst('security')</a>
            <a href="#aloqa" class="hover:text-indigoBrand transition">@pst('contact')</a>
        </nav>

        <div class="flex items-center gap-2.5">
            <form method="POST" action="{{ route('locale.switch') }}">
                @csrf
                <select name="locale" onchange="this.form.submit()" aria-label="Til"
                        class="text-xs font-bold bg-canvas border border-line rounded-full py-1.5 pl-3 pr-7 text-ink">
                    @foreach($supportedLocales as $lCode => $lName)
                        <option value="{{ $lCode }}" @selected(app()->getLocale() === $lCode)>{{ $lName }}</option>
                    @endforeach
                </select>
            </form>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="ps-btn-primary text-sm px-4 py-2.5">Kabinetga kirish</a>
            @else
                <a href="{{ route('login') }}" class="text-ink text-sm font-semibold px-3 py-2 hover:text-indigoBrand">@pst('login')</a>
                <a href="{{ route('register') }}" class="text-indigoBrand text-sm font-bold px-3 py-2 hover:text-indigoBrand-dark">Ro'yxatdan o'tish</a>
                <button type="button" data-open-dialog="demo-dialog" class="ps-btn-primary text-sm px-4 py-2.5">@pst('demo_btn')</button>
            @endauth
        </div>
    </div>
</header>

@if(session('success'))
    <div class="max-w-[1200px] mx-auto px-4 sm:px-10 pt-5">
        <div role="status" class="px-5 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emeraldTone font-semibold text-sm flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="font-bold">✕</button>
        </div>
    </div>
@endif

<!-- Hero Section (Matching D2-Web.dc.html) -->
<section class="max-w-[920px] mx-auto px-4 sm:px-10 pt-12 sm:pt-14 pb-9 text-center">
    <div class="inline-block bg-indigoBrand-soft text-indigoBrand-dark text-[13px] font-bold px-4 py-1.5 rounded-full">
        @pst('tagline')
    </div>
    <h1 class="mt-5 mb-4 text-3xl sm:text-[52px] leading-[1.1] tracking-[-0.03em] font-extrabold text-ink">
        Butun maktab tarmog'i bitta boshqaruv markazida
    </h1>
    <p class="mx-auto mb-7 text-base sm:text-[17px] leading-relaxed text-ink-muted max-w-[650px]">
        Moliya, HR, aqlli dars jadvali, AI Vision va xavfsizlik nazorati direktor kabinetida. O'qituvchi, ota-ona va o'quvchilar esa mobil ilova hamda Telegram botda.
    </p>
    <div class="flex flex-wrap gap-3 justify-center">
        <button type="button" data-open-dialog="demo-dialog" class="ps-btn-primary text-[15px] sm:text-base px-7 py-3.5">
            @pst('demo_btn')
        </button>
        <a href="{{ route('mobile.designs') }}" class="ps-btn-secondary text-[15px] sm:text-base px-7 py-3.5">
            Mobil ilova dizaynlari (100% UI)
        </a>
        <button type="button" data-install-app hidden class="ps-btn-secondary border-indigoBrand text-indigoBrand text-[15px] sm:text-base px-6 py-3.5">
            📲 Ilovani o'rnatish
        </button>
    </div>
    <p data-install-status role="status" class="text-xs font-semibold text-indigoBrand mt-2 min-h-[1rem]"></p>

    <!-- 1-Click Live Portal Launcher -->
    <div class="mt-8 bg-white border border-line rounded-2xl p-4 sm:p-5 inline-block w-full max-w-[780px] shadow-soft-card">
        <div class="text-xs font-bold uppercase tracking-wider text-ink-muted mb-3">Tizimni 1 bosishda jonli sinab ko'ring (Real MySQL baza bilan)</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
            @foreach([
                ['role' => 'director', 'title' => 'Direktor / Admin', 'sub' => 'Multi-branch · Billing · HR'],
                ['role' => 'teacher', 'title' => 'O\'qituvchi', 'sub' => 'Davomat · Jurnal · AI'],
                ['role' => 'parent', 'title' => 'Ota-ona', 'sub' => 'Turniket · Bot · Spravka'],
                ['role' => 'student', 'title' => 'O\'quvchi', 'sub' => 'ScholarCoins · Do\'kon'],
            ] as $p)
                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $p['role'] }}">
                    <button type="submit" class="w-full text-left p-3 rounded-xl border border-line bg-canvas hover:border-indigoBrand hover:bg-indigoBrand-soft/40 transition group">
                        <div class="text-sm font-extrabold text-ink group-hover:text-indigoBrand">{{ $p['title'] }} →</div>
                        <div class="text-[11px] text-ink-muted mt-0.5">{{ $p['sub'] }}</div>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</section>

<!-- Live Director Dashboard Preview Card (Exact D2-Web Visual + Real DB Metrics!) -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-8 lg:px-10">
    <div class="bg-white border border-line rounded-[24px] p-4 sm:p-5 shadow-indigo-card">
        <div class="flex flex-wrap justify-between items-center gap-3 px-1 pb-4">
            <div class="text-base font-bold text-ink">Direktor paneli · Barcha filiallar ({{ $branchesCount }} ta)</div>
            <div class="text-xs text-emeraldTone bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full font-bold">
                ● Jonli MySQL ma'lumotlari
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-canvas rounded-2xl p-4">
                <div class="text-[13px] text-ink-muted font-medium">Jami o'quvchilar</div>
                <div class="text-2xl sm:text-[28px] font-extrabold tracking-tight my-1">{{ number_format($totalStudents, 0, '.', ' ') }}</div>
                <div class="text-xs font-bold text-emeraldTone">{{ $branchesCount }} ta faol filial</div>
            </div>
            <div class="bg-canvas rounded-2xl p-4">
                <div class="text-[13px] text-ink-muted font-medium">To'langan (Dekabr)</div>
                <div class="text-2xl sm:text-[28px] font-extrabold tracking-tight my-1">{{ $paidPct }}%</div>
                <div class="text-xs font-bold text-emeraldTone">Payme · Click · Uzum</div>
            </div>
            <div class="bg-canvas rounded-2xl p-4">
                <div class="text-[13px] text-ink-muted font-medium">Qarzdorlik</div>
                <div class="text-2xl sm:text-[28px] font-extrabold tracking-tight my-1">{{ number_format($debtSum / 1000000, 1, '.', ' ') }} mln</div>
                <div class="text-xs font-bold text-amberTone">{{ $debtorCount }} ta o'quvchi</div>
            </div>
            <div class="bg-canvas rounded-2xl p-4">
                <div class="text-[13px] text-ink-muted font-medium">Bugungi davomat</div>
                <div class="text-2xl sm:text-[28px] font-extrabold tracking-tight my-1">{{ $attPct }}%</div>
                <div class="text-xs font-bold text-indigoBrand-dark">Turniket + 1-Click</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mt-4">
            <!-- Monthly Payments SVG Chart -->
            <div class="lg:col-span-7 border border-line rounded-2xl p-4 sm:p-5">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-sm font-bold text-ink">Oylik to'lovlar (mln so'm)</div>
                    <span class="text-xs text-ink-muted font-semibold">Iyul — Dekabr 2026</span>
                </div>
                <svg viewBox="0 0 360 175" class="w-full h-[175px]" role="img" aria-label="Oylik to'lovlar diagrammasi: iyuldan dekabrgacha">
                    <line x1="8" y1="150" x2="352" y2="150" stroke="#E3E5F2"></line>
                    @foreach($monthlyTotals as $i => $m)
                        @php $x = 18 + $i * 58; $y = 150 - $m['bar_h']; @endphp
                        <rect x="{{ $x }}" y="{{ $y }}" width="34" height="{{ $m['bar_h'] }}" rx="7" fill="{{ $m['is_current'] ? '#3B3FD9' : '#C9CBF5' }}"></rect>
                        <text x="{{ $x + 17 }}" y="{{ $y - 5 }}" text-anchor="middle" font-size="10" font-weight="700" fill="#12152F">{{ $m['paid_mln'] }}</text>
                        <text x="{{ $x + 17 }}" y="168" text-anchor="middle" font-size="11" fill="#565B7A">{{ $m['month'] }}</text>
                    @endforeach
                </svg>
            </div>

            <!-- Live Debtors List -->
            <div class="lg:col-span-5 border border-line rounded-2xl p-4 sm:p-5 flex flex-col justify-between">
                <div>
                    <div class="text-sm font-bold text-ink mb-2">Qarzdorlar (Avto-eslatma tayyor)</div>
                    <div class="divide-y divide-[#EEF0F8]">
                        @foreach($debtors as $inv)
                            <div class="flex justify-between items-center gap-2 py-2.5">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-ink truncate">{{ $inv->student?->full_name }}</div>
                                    <div class="text-xs text-ink-muted">
                                        {{ $inv->student?->schoolClass?->name }} · {{ number_format($inv->net_amount - $inv->paid_amount, 0, '.', ' ') }} so'm
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs font-bold text-indigoBrand-dark bg-indigoBrand-soft px-3 py-1 rounded-full">Eslatma</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 mt-3 text-xs font-bold text-ink-muted">
                    <span class="border border-[#D5D8EE] rounded-lg px-2.5 py-1">Payme</span>
                    <span class="border border-[#D5D8EE] rounded-lg px-2.5 py-1">Click</span>
                    <span class="border border-[#D5D8EE] rounded-lg px-2.5 py-1">Uzum</span>
                    <span class="border border-indigoBrand/30 text-indigoBrand rounded-lg px-2.5 py-1 ml-auto">Telegram Bot API</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 Core Enterprise Modules Grid (Matching D2-Web.dc.html) -->
<section id="imkoniyatlar" class="max-w-[1200px] mx-auto px-4 sm:px-8 lg:px-10 pt-14">
    <div class="flex flex-wrap justify-between items-end gap-5 mb-7">
        <h2 class="text-3xl sm:text-[36px] leading-[1.12] tracking-[-0.025em] font-extrabold max-w-[520px]">Enterprise darajadagi nazorat</h2>
        <p class="text-base text-ink-muted max-w-[420px]">Har bir amal Audit Logda qayd etiladi, har bir filial ko'rinadi, har bir to'lov va o'quvchi nazoratda.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @php
            $enterpriseCards = [
                ['title' => "Ko'p filialli boshqaruv", 'text' => "Barcha filiallar, o'quv yili, choraklar, chuqurlashtirilgan guruhlar va xonalar bandligi bitta kabinetdan.", 'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
                ['title' => 'Aqlli Auto-Scheduler & Zamena', 'text' => "Konfliktsiz avtomatik dars jadvali va zamena: bo'sh o'qituvchi avtomatik topilib maoshiga bonus qo'shiladi.", 'icon' => 'M3 5h18v16H3zM3 10h18M8 3v4M16 3v4'],
                ['title' => "Moliya, Billing va Grantlar", 'text' => "Oylik to'lovlar, olimpiada 50% chegirmalari, Telegram bot orqali Payme/Click/Uzum havolalari.", 'icon' => 'M3 6h18v12H3zM3 10h18M7 15h3'],
                ['title' => "HR, FaceID/QR va KPI Bonus", 'text' => "O'qituvchilar kelib-ketishi, jurnal tezligi, o'quvchi natijasi va ota-ona bahosiga qarab avtomatik bonus.", 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.5-6 8-6s8 2 8 6'],
                ['title' => 'O\'qituvchi 1-Click + Doska', 'text' => "1 bosishda davomat (kasallik hujjati bilan), 5/100/Harf/Rubrika baholash, PPTX/PDF dars bazasi va Booking.", 'icon' => 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11'],
                ['title' => 'Oshxona, Transport & Turniket', 'text' => "Avtobusga chiqish-tushish, haftalik menyu, ovqatlanish va maktab eshigidan keldi-ketdi hisobotlari.", 'icon' => 'M4 17h16M6 17V7h12v10M8 20v-3M16 20v-3M9 11h6'],
            ];
        @endphp
        @foreach($enterpriseCards as $f)
            <div class="bg-white border border-line rounded-[20px] p-6 hover:border-indigoBrand/40 transition">
                <div class="w-11 h-11 rounded-xl bg-indigoBrand-soft flex items-center justify-center mb-4">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3B3FD9" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $f['icon'] }}"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-2 text-ink">{{ $f['title'] }}</h3>
                <p class="text-sm leading-relaxed text-ink-muted">{{ $f['text'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- AI Modules + Gamification + Security Showcase -->
<section id="ai-modullar" class="max-w-[1200px] mx-auto px-4 sm:px-8 lg:px-10 pt-14">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white border border-line rounded-[20px] p-6">
            <span class="inline-block text-xs font-bold bg-indigoBrand-soft text-indigoBrand-dark px-3 py-1 rounded-full mb-3">Sun'iy Intellekt (AI)</span>
            <h3 class="text-xl font-extrabold mb-3">5 ta to'liq AI modul</h3>
            <ul class="space-y-2 text-sm text-ink-muted">
                <li>• <strong>AI Test Generatori:</strong> 10 soniyada A/B/C/D variantlar</li>
                <li>• <strong>AI KTP & Konspekt:</strong> Tayyor Word/PDF dars rejasi</li>
                <li>• <strong>AI Vision OMR & Qo'lyozma:</strong> Kamera orqali 1 soniyada tekshirish</li>
                <li>• <strong>AI Smart Report:</strong> Ota-ona uchun muloyim tahliliy xulosa</li>
                <li>• <strong>AI Zaif Nuqtalar:</strong> Sinf oqsayotgan mavzularni aniqlash</li>
            </ul>
        </div>
        <div class="bg-white border border-line rounded-[20px] p-6">
            <span class="inline-block text-xs font-bold bg-emerald-50 text-emeraldTone px-3 py-1 rounded-full mb-3">Gamification & Portal</span>
            <h3 class="text-xl font-extrabold mb-3">ScholarCoins & Telegram Bot</h3>
            <ul class="space-y-2 text-sm text-ink-muted">
                <li>• <strong>ScholarCoins:</strong> Baho, 100% davomat va olimpiada uchun tangalar</li>
                <li>• <strong>Reward Store:</strong> Futbolka, kitob, tushlik va uy vazifasi kuponi</li>
                <li>• <strong>Reyting & Nishonlar:</strong> "Oyning eng yaxshi matematigi", "Kitobxon"</li>
                <li>• <strong>Elektron Spravka:</strong> Telegram botdan 1 bosishda QR-kodli PDF</li>
                <li>• <strong>Anonim So'rovnomalar:</strong> Ota-onalar bahosi HR KPI ga bog'langan</li>
            </ul>
        </div>
        <div id="xavfsizlik" class="bg-white border border-line rounded-[20px] p-6">
            <span class="inline-block text-xs font-bold bg-amber-50 text-amberTone px-3 py-1 rounded-full mb-3">Xavfsizlik & Texnik</span>
            <h3 class="text-xl font-extrabold mb-3">Offline Mode · Audit · 4 Til</h3>
            <ul class="space-y-2 text-sm text-ink-muted">
                <li>• <strong>Oflayn rejim:</strong> Internet o'chsa ham davomat/baho saqlanadi va avto-sinxronlanadi</li>
                <li>• <strong>100% Audit Log:</strong> Kim, qachon, qaysi bahoni o'zgartirgani qayd etiladi</li>
                <li>• <strong>4 ta til:</strong> O'zbek (Lotin / Кирилл), Русский, English</li>
                <li>• <strong>Mobil Ilova UI Kit:</strong> Direktor, O'qituvchi, Ota-ona va Bot ekranlari 100% tayyor</li>
            </ul>
        </div>
    </div>
</section>

<!-- Indigo CTA Section (Matching D2-Web.dc.html) -->
<section id="aloqa" class="max-w-[1200px] mx-auto px-4 sm:px-8 lg:px-10 pt-12">
    <div class="bg-indigoBrand text-white rounded-[28px] p-8 sm:p-12 flex flex-wrap items-center justify-between gap-7">
        <div class="max-w-[560px]">
            <h2 class="text-2xl sm:text-[34px] leading-tight tracking-tight font-extrabold mb-2.5">Tarmog'ingiz uchun shaxsiy demo</h2>
            <p class="text-base text-[#E4E5FF]">Filiallar soni, billing va AI jarayonlaringizga moslab to'liq ishlab beramiz.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="button" data-open-dialog="demo-dialog" class="bg-white text-indigoBrand-dark text-base font-bold px-7 py-4 rounded-[14px] hover:bg-indigoBrand-soft transition">
                @pst('demo_btn')
            </button>
            <a href="{{ route('mobile.designs') }}" class="bg-white/15 border border-white/30 text-white text-base font-bold px-6 py-4 rounded-[14px] hover:bg-white/25 transition">
                Mobil dizaynlarni ko'rish
            </a>
        </div>
    </div>
</section>

<footer class="max-w-[1200px] mx-auto px-4 sm:px-8 lg:px-10 py-8 flex flex-wrap justify-between gap-3 text-sm text-ink-muted">
    <span>© 2026 Prime Scholar Enterprise OS</span>
    <span>O'zbek (Lotin / Кирилл) · Русский · English</span>
</footer>

<!-- Native <dialog> Demo Request Modal (Modern Web Guidance compliant) -->
<dialog id="demo-dialog" closedby="any" aria-labelledby="demo-dialog-title" class="ps-dialog">
    <div class="px-6 py-5 border-b border-line flex items-center justify-between">
        <div>
            <h1 id="demo-dialog-title" class="text-lg font-extrabold text-ink">Shaxsiy demo so'rash</h1>
            <p class="text-xs text-ink-muted mt-0.5">Maktabingiz ma'lumotlarini qoldiring — 15 daqiqada bog'lanamiz.</p>
        </div>
        <form method="dialog">
            <button type="submit" aria-label="Yopish" class="w-9 h-9 rounded-xl border border-line flex items-center justify-center text-ink-muted hover:bg-canvas">✕</button>
        </form>
    </div>
    <form method="POST" action="{{ route('demo.request') }}" class="p-6 space-y-4 overflow-y-auto">
        @csrf
        <div>
            <label for="demo-school" class="block text-xs font-bold text-ink mb-1">Maktab yoki tarmoq nomi *</label>
            <input id="demo-school" name="school_name" type="text" required autofocus placeholder="Masalan: Al-Xorazmiy Xususiy Maktabi"
                   data-error="demo-school-err" class="ps-input">
            <div id="demo-school-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Maktab nomini kiriting.</div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="demo-contact" class="block text-xs font-bold text-ink mb-1">Mas'ul shaxs F.I.Sh *</label>
                <input id="demo-contact" name="contact_name" type="text" required placeholder="Azizbek Rahimov"
                       data-error="demo-contact-err" class="ps-input">
                <div id="demo-contact-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Ism-familiyani kiriting.</div>
            </div>
            <div>
                <label for="demo-phone" class="block text-xs font-bold text-ink mb-1">Telefon raqam *</label>
                <input id="demo-phone" name="phone" type="tel" required placeholder="+998 90 123 45 67"
                       data-error="demo-phone-err" class="ps-input">
                <div id="demo-phone-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Telefon raqamni kiriting.</div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3.5">
            <div>
                <label for="demo-branches" class="block text-xs font-bold text-ink mb-1">Filiallar soni</label>
                <input id="demo-branches" name="branches_count" type="number" min="1" value="3" required class="ps-input">
            </div>
            <div>
                <label for="demo-students" class="block text-xs font-bold text-ink mb-1">O'quvchilar soni</label>
                <input id="demo-students" name="students_count" type="number" min="10" value="650" required class="ps-input">
            </div>
        </div>
        <div>
            <label for="demo-msg" class="block text-xs font-bold text-ink mb-1">Qo'shimcha izoh</label>
            <textarea id="demo-msg" name="message" rows="2" placeholder="Qaysi modullar sizga eng muhim?" class="ps-input"></textarea>
        </div>
        <div class="flex justify-end gap-2.5 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2.5 text-sm">@pst('cancel')</button>
            <button type="submit" class="ps-btn-primary px-5 py-2.5 text-sm">So'rov yuborish</button>
        </div>
    </form>
</dialog>

</body>
</html>
