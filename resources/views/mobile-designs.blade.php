@extends('layouts.prime')
@section('title', 'Prime Scholar — Mobil Ilova 100% UI Dizaynlari (Indigo Enterprise)')
@section('page_title', 'Mobil Ilova UI Dizayn Tizimi (390×844)')
@section('page_subtitle', 'D2-Mobile Indigo Enterprise asosida: Direktor, O\'qituvchi, Ota-ona/O\'quvchi va Telegram Bot 100% tayyor ekranlar')

@section('content')
<div x-data="{
    appRole: 'director',
    directorTab: 'moliya',
    teacherTab: 'davomat',
    parentTab: 'kundalik',
    selectedBranch: 'Barcha filiallar'
}" class="space-y-6">

    <!-- Role Switcher & Design Specs Header -->
    <div class="ps-card p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 text-xs font-bold bg-indigoBrand-soft text-indigoBrand-dark px-3 py-1 rounded-full mb-2">
                Flutter / React Native / SwiftUI uchun 100% tayyor dizayn spetsifikatsiyasi
            </div>
            <h2 class="text-xl font-extrabold text-ink">4 ta mobil ilova oqimi — jonli interaktiv prototip</h2>
            <p class="text-sm text-ink-muted mt-0.5">Har bir telefon ekranidagi pastki tablar va tugmalar jonli bosiladi. O'zingiz mobil ilovani shu dizaynlar asosida 1:1 qurishingiz mumkin.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="appRole = 'director'" :class="appRole === 'director' ? 'bg-indigoBrand text-white' : 'bg-canvas text-ink border border-line'" class="px-4 py-2.5 rounded-xl text-sm font-bold transition">Direktor Ilovasi</button>
            <button type="button" @click="appRole = 'teacher'" :class="appRole === 'teacher' ? 'bg-indigoBrand text-white' : 'bg-canvas text-ink border border-line'" class="px-4 py-2.5 rounded-xl text-sm font-bold transition">O'qituvchi Ilovasi</button>
            <button type="button" @click="appRole = 'parent'" :class="appRole === 'parent' ? 'bg-indigoBrand text-white' : 'bg-canvas text-ink border border-line'" class="px-4 py-2.5 rounded-xl text-sm font-bold transition">Ota-ona & O'quvchi</button>
            <button type="button" @click="appRole = 'telegram'" :class="appRole === 'telegram' ? 'bg-indigoBrand text-white' : 'bg-canvas text-ink border border-line'" class="px-4 py-2.5 rounded-xl text-sm font-bold transition">Telegram Bot UI</button>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Left: Interactive 390x844 Phone Frame (Exact D2-Mobile Indigo Styling!) -->
        <div class="xl:col-span-5 flex justify-center">
            <div class="p-3 bg-[#12152F] rounded-[46px] shadow-2xl border-4 border-[#272B4D]">
                <div class="w-[360px] sm:w-[390px] h-[790px] rounded-[36px] overflow-hidden bg-[#F5F6FB] text-[#12152F] flex flex-col relative">

                    <!-- ==================== 1. DIRECTOR MOBILE APP ==================== -->
                    <template x-if="appRole === 'director'">
                        <div class="flex flex-col h-full">
                            <!-- Indigo Rounded Header (Exact D2-Mobile) -->
                            <div class="flex-none bg-[#3B3FD9] text-white px-5 pt-7 pb-6 rounded-b-[28px]">
                                <div class="flex justify-between items-center">
                                    <button type="button" @click="selectedBranch = selectedBranch === 'Barcha filiallar' ? 'Chilonzor filiali' : 'Barcha filiallar'"
                                            class="flex items-center gap-2 bg-white/15 rounded-full px-3.5 py-2 text-[13px] font-bold">
                                        <span x-text="selectedBranch"></span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"><path d="M6 9l6 6 6-6"/></svg>
                                    </button>
                                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center relative">
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"><path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4zM10 21h4"/></svg>
                                        <span class="absolute top-1.5 right-2 w-2 h-2 bg-amber-300 rounded-full"></span>
                                    </div>
                                </div>

                                <template x-if="directorTab === 'moliya' || directorTab === 'bosh'">
                                    <div>
                                        <div class="text-[14px] text-[#E4E5FF] mt-5">Dekabr · to'lovlar</div>
                                        <div class="text-[34px] font-extrabold tracking-tight mt-0.5">{{ $totalPaidMln }} mln <span class="text-[17px] font-semibold">so'm</span></div>
                                        <div class="h-2 rounded-full bg-white/25 mt-4 overflow-hidden">
                                            <div class="h-full bg-white rounded-full" style="width: {{ $overallPct }}%"></div>
                                        </div>
                                        <div class="flex justify-between text-[13px] text-[#E4E5FF] mt-2">
                                            <span>{{ $overallPct }}% to'langan</span>
                                            <span>Qarzdorlik: {{ $totalDebtMln }} mln</span>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="directorTab === 'jadval'">
                                    <div class="mt-5">
                                        <div class="text-[13px] text-[#E4E5FF]">Auto-Scheduler & Zamena</div>
                                        <div class="text-[26px] font-extrabold mt-0.5">18 ta faol dars · 0 konflikt</div>
                                        <div class="mt-3 flex gap-2 text-xs font-bold">
                                            <span class="bg-white/20 px-3 py-1 rounded-full">1 ta ochiq zamena</span>
                                            <span class="bg-emerald-400/25 px-3 py-1 rounded-full">Avto-topish faol</span>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="directorTab === 'xodimlar'">
                                    <div class="mt-5">
                                        <div class="text-[13px] text-[#E4E5FF]">HR FaceID / QR & KPI</div>
                                        <div class="text-[26px] font-extrabold mt-0.5">94.8% o'rtacha KPI</div>
                                        <div class="mt-3 text-xs text-[#E4E5FF]">Bugun 6/6 o'qituvchi ishda · Bonuslar avto-hisoblangan</div>
                                    </div>
                                </template>
                            </div>

                            <!-- Scrollable Body -->
                            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                                <template x-if="directorTab === 'moliya' || directorTab === 'bosh'">
                                    <div class="space-y-3">
                                        <div class="text-[15px] font-extrabold">Filiallar bo'yicha</div>
                                        @foreach($branches as $br)
                                            <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5">
                                                <div class="flex justify-between text-[14px] font-bold">
                                                    <span>{{ $br->name }}</span>
                                                    <span>{{ $br->paid_pct }}%</span>
                                                </div>
                                                <div class="h-1.5 rounded-full bg-[#E8E9FB] mt-2.5 overflow-hidden">
                                                    <div class="h-full bg-[#3B3FD9] rounded-full" style="width: {{ $br->paid_pct }}%"></div>
                                                </div>
                                            </div>
                                        @endforeach

                                        <div class="flex justify-between items-center pt-2">
                                            <span class="text-[15px] font-extrabold">Qarzdorlar</span>
                                            <a href="{{ route('admin.billing') }}" class="text-[13px] font-bold text-[#2B2FB5]">Hammasiga eslatma</a>
                                        </div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl px-3.5 divide-y divide-[#E3E5F2]">
                                            @foreach($debtors as $d)
                                                <div class="flex justify-between items-center py-2.5">
                                                    <div>
                                                        <div class="text-[14px] font-bold">{{ $d->student?->full_name }}</div>
                                                        <div class="text-[12px] text-[#565B7A]">{{ $d->student?->schoolClass?->name }} · {{ $d->status }}</div>
                                                    </div>
                                                    <div class="text-[13px] font-extrabold text-[#A33A00]">{{ number_format(($d->net_amount - $d->paid_amount)/1000000, 1, ',', ' ') }} mln</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </template>

                                <template x-if="directorTab === 'jadval'">
                                    <div class="space-y-2.5">
                                        <div class="text-[15px] font-extrabold">Bugungi Zamena taklifi</div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5 space-y-2">
                                            <div class="flex justify-between text-xs font-bold">
                                                <span class="text-[#3B3FD9]">9-B · Ingliz tili (09:25)</span>
                                                <span class="text-[#A33A00]">Ochiq</span>
                                            </div>
                                            <div class="text-sm font-bold">Sardorbek Alimov o'rniga bo'sh o'qituvchi topildi:</div>
                                            <div class="text-xs text-[#565B7A]">Tavsiya: <strong>Jasur Rustamov</strong> (+150 000 so'm bonus)</div>
                                            <a href="{{ route('admin.schedule') }}" class="block text-center bg-[#3B3FD9] text-white text-xs font-bold py-2 rounded-xl">1 bosishda tasdiqlash</a>
                                        </div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5">
                                            <div class="text-xs font-bold text-[#565B7A] mb-1">Xonalar bandligi</div>
                                            <div class="text-sm font-bold">101-Smart · Band (9-B)</div>
                                            <div class="text-xs text-[#0B6B45] font-semibold mt-0.5">204-IT Lab · Bo'sh (10:25 gacha)</div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="directorTab === 'xodimlar'">
                                    <div class="space-y-2.5">
                                        <div class="text-[15px] font-extrabold">O'qituvchilar KPI & FaceID</div>
                                        @foreach([['Malika Karimova', 'Matematika · 07:45 FaceID', '96.4%', '+2.4 mln'], ['Jasur Rustamov', 'Informatika · 07:53 FaceID', '97.2%', '+2.6 mln'], ['Sardorbek Alimov', 'IELTS · 07:49 QR', '94.8%', '+2.1 mln']] as $hr)
                                            <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5 flex justify-between items-center">
                                                <div>
                                                    <div class="text-sm font-bold">{{ $hr[0] }}</div>
                                                    <div class="text-xs text-[#565B7A]">{{ $hr[1] }}</div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-xs font-extrabold text-[#3B3FD9]">KPI {{ $hr[2] }}</div>
                                                    <div class="text-[11px] font-bold text-[#0B6B45]">{{ $hr[3] }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </template>
                            </div>

                            <!-- Exact D2-Mobile Bottom Tab Bar -->
                            <div class="flex-none flex justify-around px-3 pt-2.5 pb-5 bg-white border-t border-[#E3E5F2]">
                                @foreach([
                                    ['id' => 'bosh', 'label' => 'Bosh', 'icon' => 'M3 11l9-7 9 7v9H3z'],
                                    ['id' => 'moliya', 'label' => 'Moliya', 'icon' => 'M3 6h18v12H3zM3 10h18M7 15h3'],
                                    ['id' => 'jadval', 'label' => 'Jadval', 'icon' => 'M3 5h18v16H3zM3 10h18M8 3v4M16 3v4'],
                                    ['id' => 'xodimlar', 'label' => 'Xodimlar', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.5-6 8-6s8 2 8 6'],
                                ] as $mt)
                                    <button type="button" @click="directorTab = '{{ $mt['id'] }}'"
                                            :class="directorTab === '{{ $mt['id'] }}' ? 'text-[#3B3FD9] font-extrabold' : 'text-[#565B7A] font-semibold'"
                                            class="flex flex-col items-center gap-1 min-w-[64px] min-h-[46px] text-[12px]">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $mt['icon'] }}"/></svg>
                                        <span>{{ $mt['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </template>

                    <!-- ==================== 2. TEACHER MOBILE APP ==================== -->
                    <template x-if="appRole === 'teacher'">
                        <div class="flex flex-col h-full">
                            <div class="flex-none bg-[#3B3FD9] text-white px-5 pt-7 pb-6 rounded-b-[28px]">
                                <div class="flex justify-between items-center">
                                    <span class="bg-white/15 px-3 py-1.5 rounded-full text-xs font-bold">9-B sinf · Matematika</span>
                                    <span class="bg-emerald-400/25 text-white px-2.5 py-1 rounded-full text-[11px] font-bold">● Oflayn tayyor</span>
                                </div>
                                <div class="text-[24px] font-extrabold mt-4">Malika Karimova</div>
                                <div class="text-xs text-[#E4E5FF] mt-1">1-Click Davomat · AI Vision OMR · Rubrika Jurnal</div>
                            </div>

                            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                                <template x-if="teacherTab === 'davomat'">
                                    <div class="space-y-2.5">
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm font-extrabold">1-Click Davomat (Bugun)</span>
                                            <span class="text-xs font-bold text-[#0B6B45]">4/5 keldi</span>
                                        </div>
                                        @foreach($students->take(5) as $idx => $st)
                                            <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3 flex items-center justify-between gap-2">
                                                <div class="min-w-0">
                                                    <div class="text-sm font-bold truncate">{{ $st->full_name }}</div>
                                                    <div class="text-[11px] text-[#565B7A]">{{ $st->student_code }}</div>
                                                </div>
                                                <div class="flex gap-1 shrink-0">
                                                    <span class="px-2 py-1 rounded-lg text-[11px] font-bold {{ $idx === 4 ? 'bg-[#F5F6FB] text-[#565B7A]' : 'bg-emerald-100 text-[#0B6B45]' }}">Keldi</span>
                                                    <span class="px-2 py-1 rounded-lg text-[11px] font-bold {{ $idx === 4 ? 'bg-amber-100 text-[#A33A00]' : 'bg-[#F5F6FB] text-[#565B7A]' }}">Kasal</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </template>

                                <template x-if="teacherTab === 'omr'">
                                    <div class="space-y-3">
                                        <div class="bg-[#12152F] text-white rounded-2xl p-4 text-center space-y-2">
                                            <div class="w-14 h-14 mx-auto rounded-2xl bg-[#3B3FD9] flex items-center justify-center">
                                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M4 7V5a2 2 0 0 1 2-2h2M20 7V5a2 2 0 0 0-2-2h-2M4 17v2a2 2 0 0 0 2 2h2M20 17v2a2 2 0 0 1-2 2h-2M8 12h8"/></svg>
                                            </div>
                                            <div class="text-sm font-extrabold">AI Vision · OMR & Qo'lyozma Skaner</div>
                                            <div class="text-xs text-[#C9CBF5]">Test varaqasini kameraga tuting — 1 soniyada baho jurnalga tushadi</div>
                                            <a href="{{ route('ai.studio') }}" class="inline-block bg-white text-[#2B2FB5] text-xs font-extrabold px-4 py-2 rounded-xl mt-1">Skanerni ochish</a>
                                        </div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5 text-xs space-y-1">
                                            <div class="font-extrabold text-sm">Oxirgi skan: Karimov Anvar</div>
                                            <div class="text-[#0B6B45] font-bold">18/20 to'g'ri · 90 ball (A) · Jurnalga yozildi</div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="teacherTab === 'teglar'">
                                    <div class="space-y-2.5">
                                        <div class="text-sm font-extrabold">Xulq-atvor & Faollik teglari</div>
                                        <div class="flex flex-wrap gap-1.5">
                                            <span class="px-3 py-1.5 rounded-full bg-emerald-50 text-[#0B6B45] text-xs font-bold">#lider (+20 coin)</span>
                                            <span class="px-3 py-1.5 rounded-full bg-[#E8E9FB] text-[#2B2FB5] text-xs font-bold">#yordamchi (+15 coin)</span>
                                            <span class="px-3 py-1.5 rounded-full bg-amber-50 text-[#A33A00] text-xs font-bold">#intizom_buzildi (-5)</span>
                                        </div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5 text-xs">
                                            <div class="font-bold text-sm">AI Smart Report tayyor</div>
                                            <p class="text-[#565B7A] mt-1">Qo'yilgan baho va teglar asosida ota-onaga muloyim xulosa 1 bosishda yuboriladi.</p>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="flex-none flex justify-around px-3 pt-2.5 pb-5 bg-white border-t border-[#E3E5F2]">
                                @foreach([
                                    ['id' => 'davomat', 'label' => 'Davomat', 'icon' => 'M9 11l3 3L22 4'],
                                    ['id' => 'omr', 'label' => 'AI Skaner', 'icon' => 'M4 7V5a2 2 0 0 1 2-2h2M20 7V5a2 2 0 0 0-2-2h-2M4 17v2a2 2 0 0 0 2 2h2M20 17v2a2 2 0 0 1-2 2h-2'],
                                    ['id' => 'teglar', 'label' => 'Teglar', 'icon' => 'M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z'],
                                ] as $tt)
                                    <button type="button" @click="teacherTab = '{{ $tt['id'] }}'"
                                            :class="teacherTab === '{{ $tt['id'] }}' ? 'text-[#3B3FD9] font-extrabold' : 'text-[#565B7A] font-semibold'"
                                            class="flex flex-col items-center gap-1 min-w-[74px] min-h-[46px] text-[12px]">
                                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="{{ $tt['icon'] }}"/></svg>
                                        <span>{{ $tt['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </template>

                    <!-- ==================== 3. PARENT & STUDENT MOBILE APP ==================== -->
                    <template x-if="appRole === 'parent'">
                        @php $demoChild = $students->first(); @endphp
                        <div class="flex flex-col h-full">
                            <div class="flex-none bg-[#3B3FD9] text-white px-5 pt-7 pb-6 rounded-b-[28px]">
                                <div class="flex justify-between items-center">
                                    <span class="bg-white/15 px-3 py-1.5 rounded-full text-xs font-bold">{{ $demoChild?->full_name }} · {{ $demoChild?->schoolClass?->name }}</span>
                                    <span class="bg-emerald-400/25 px-2.5 py-1 rounded-full text-[11px] font-bold">🟢 Maktabda (08:05)</span>
                                </div>
                                <div class="mt-4 flex items-end justify-between">
                                    <div>
                                        <div class="text-xs text-[#E4E5FF]">ScholarCoins balansi</div>
                                        <div class="text-[32px] font-extrabold leading-tight">{{ $demoChild?->scholar_coins ?? 640 }} <span class="text-sm font-semibold">SC</span></div>
                                    </div>
                                    <a href="{{ route('gamification.index') }}" class="bg-white text-[#2B2FB5] text-xs font-extrabold px-3.5 py-2 rounded-xl">Do'kon →</a>
                                </div>
                            </div>

                            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                                <template x-if="parentTab === 'kundalik'">
                                    <div class="space-y-2.5">
                                        <div class="text-sm font-extrabold">Jonli Kundalik & Baholar</div>
                                        @foreach(($demoChild?->grades ?? collect())->take(4) as $gr)
                                            <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3 flex justify-between items-center">
                                                <div>
                                                    <div class="text-sm font-bold">{{ $gr->subject?->name }}</div>
                                                    <div class="text-xs text-[#565B7A]">{{ $gr->topic }}</div>
                                                </div>
                                                <span class="w-10 h-10 rounded-xl bg-[#E8E9FB] text-[#2B2FB5] font-extrabold text-sm flex items-center justify-center">{{ $gr->score_display }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </template>

                                <template x-if="parentTab === 'xavfsizlik'">
                                    <div class="space-y-2.5">
                                        <div class="text-sm font-extrabold">Turniket & Avtobus Nazorati</div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5 space-y-2 text-xs">
                                            <div class="flex justify-between"><span class="font-bold text-[#0B6B45]">● Maktabga kirdi</span><span class="font-bold">08:05</span></div>
                                            <div class="text-[#565B7A]">Chilonzor filiali · Asosiy turniket #1 (QR)</div>
                                        </div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3.5 space-y-2 text-xs">
                                            <div class="flex justify-between"><span class="font-bold text-[#3B3FD9]">🚌 Avtobusdan tushdi</span><span class="font-bold">08:03</span></div>
                                            <div class="text-[#565B7A]">1-marshrut · 01 A 774 PS · Maktab hovlisi</div>
                                        </div>
                                        <a href="{{ route('portal.index') }}" class="block text-center bg-[#3B3FD9] text-white text-xs font-bold py-2.5 rounded-xl">QR-kodli Elektron Spravka olish</a>
                                    </div>
                                </template>

                                <template x-if="parentTab === 'dokon'">
                                    <div class="space-y-2.5">
                                        <div class="text-sm font-extrabold">Reward Store & Nishonlar</div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3 flex justify-between items-center">
                                            <div>
                                                <div class="text-sm font-bold">1 kun uy vazifasidan ozod</div>
                                                <div class="text-xs text-[#565B7A]">Kupon · 50 ta mavjud</div>
                                            </div>
                                            <span class="bg-[#E8E9FB] text-[#2B2FB5] px-3 py-1.5 rounded-xl text-xs font-extrabold">300 SC</span>
                                        </div>
                                        <div class="bg-white border border-[#E3E5F2] rounded-2xl p-3 flex justify-between items-center">
                                            <div>
                                                <div class="text-sm font-bold">Prime Brendlangan Futbolka</div>
                                                <div class="text-xs text-[#565B7A]">Indigo kolleksiya</div>
                                            </div>
                                            <span class="bg-[#E8E9FB] text-[#2B2FB5] px-3 py-1.5 rounded-xl text-xs font-extrabold">450 SC</span>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="flex-none flex justify-around px-3 pt-2.5 pb-5 bg-white border-t border-[#E3E5F2]">
                                @foreach([
                                    ['id' => 'kundalik', 'label' => 'Kundalik', 'icon' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20M4 4.5A2.5 2.5 0 0 1 6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5z'],
                                    ['id' => 'xavfsizlik', 'label' => 'Xavfsizlik', 'icon' => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z'],
                                    ['id' => 'dokon', 'label' => 'Do\'kon', 'icon' => 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z'],
                                ] as $pt)
                                    <button type="button" @click="parentTab = '{{ $pt['id'] }}'"
                                            :class="parentTab === '{{ $pt['id'] }}' ? 'text-[#3B3FD9] font-extrabold' : 'text-[#565B7A] font-semibold'"
                                            class="flex flex-col items-center gap-1 min-w-[74px] min-h-[46px] text-[12px]">
                                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="{{ $pt['icon'] }}"/></svg>
                                        <span>{{ $pt['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </template>

                    <!-- ==================== 4. TELEGRAM BOT UI ==================== -->
                    <template x-if="appRole === 'telegram'">
                        <div class="flex flex-col h-full bg-[#E9EDF5]">
                            <div class="flex-none bg-[#3B3FD9] text-white px-5 pt-7 pb-4 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center font-extrabold">PS</div>
                                <div>
                                    <div class="text-sm font-extrabold">@PrimeScholarBot ✓</div>
                                    <div class="text-[11px] text-[#E4E5FF]">Rasmiy maktab boti · Jonli bildirishnomalar</div>
                                </div>
                            </div>
                            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                                @foreach($telegramFeed as $msg)
                                    <div class="bg-white rounded-2xl rounded-tl-sm p-3.5 shadow-sm border border-[#E3E5F2] space-y-2">
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#3B3FD9]">{{ $msg->category }}</div>
                                        <p class="text-[13px] leading-snug text-[#12152F]">{{ $msg->message }}</p>
                                        @if(!empty($msg->action_links_json))
                                            <div class="grid grid-cols-3 gap-1.5 pt-1">
                                                <span class="text-center bg-[#E8E9FB] text-[#2B2FB5] text-[11px] font-bold py-1.5 rounded-lg">Payme</span>
                                                <span class="text-center bg-[#E8E9FB] text-[#2B2FB5] text-[11px] font-bold py-1.5 rounded-lg">Click</span>
                                                <span class="text-center bg-[#E8E9FB] text-[#2B2FB5] text-[11px] font-bold py-1.5 rounded-lg">Uzum</span>
                                            </div>
                                        @endif
                                        <div class="text-[10px] text-[#565B7A] text-right">{{ $msg->sent_at?->format('H:i') }}</div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex-none bg-white border-t border-[#E3E5F2] p-3 grid grid-cols-2 gap-2">
                                <a href="{{ route('portal.index') }}" class="text-center bg-[#F5F6FB] border border-[#E3E5F2] rounded-xl py-2 text-xs font-bold">📄 /spravka (PDF)</a>
                                <a href="{{ route('portal.index') }}" class="text-center bg-[#F5F6FB] border border-[#E3E5F2] rounded-xl py-2 text-xs font-bold">📊 /progress</a>
                            </div>
                        </div>
                    </template>

                </div>
            </div>
        </div>

        <!-- Right: Complete Mobile App Screen Blueprint & Indigo Design Tokens -->
        <div class="xl:col-span-7 space-y-5">
            <div class="ps-card p-6">
                <h3 class="text-lg font-extrabold text-ink mb-4">Indigo Enterprise Mobile Design Tokens (1:1 ilova uchun)</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach([
                        ['Primary Indigo', '#3B3FD9', 'Header, CTA, Active Tab'],
                        ['Indigo Dark', '#2B2FB5', 'Pressed state, Links'],
                        ['Soft Tint', '#E8E9FB', 'Chips, Progress track'],
                        ['Canvas BG', '#F5F6FB', 'App scaffold background'],
                        ['Surface', '#FFFFFF', 'Cards, Bottom Bar'],
                        ['Border Line', '#E3E5F2', '1px card dividers'],
                        ['Emerald', '#0B6B45', 'Paid, Present, +Coins'],
                        ['Amber Debt', '#A33A00', 'Overdue, Warning tags'],
                    ] as $tk)
                        <div class="border border-line rounded-2xl p-3 bg-canvas/50">
                            <div class="h-9 rounded-xl border border-black/5 mb-2" style="background: {{ $tk[1] }}"></div>
                            <div class="text-xs font-extrabold text-ink">{{ $tk[0] }}</div>
                            <div class="text-[11px] font-mono font-bold text-indigoBrand">{{ $tk[1] }}</div>
                            <div class="text-[11px] text-ink-muted">{{ $tk[2] }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-canvas rounded-2xl p-4">
                    <div><span class="font-bold text-ink">Font:</span> Plus Jakarta Sans (400–800)</div>
                    <div><span class="font-bold text-ink">Header Radius:</span> 0 0 28px 28px</div>
                    <div><span class="font-bold text-ink">Cards / Buttons:</span> 16px / 12px · 48px touch target</div>
                </div>
            </div>

            <div class="ps-card p-6">
                <h3 class="text-lg font-extrabold text-ink mb-3">Mobil Ilova Ekranlar Xaritasi (All 6 Modules Covered)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="p-4 rounded-2xl bg-canvas border border-line">
                        <div class="font-extrabold text-indigoBrand mb-1">1. Direktor Mobile App (4 Tab)</div>
                        <p class="text-xs text-ink-muted leading-relaxed">Bosh KPI, Moliya + Qarzdorlar + 1-click Telegram eslatma, Auto-Scheduler & Zamena tasdiqlash, Xodimlar FaceID/QR KPI.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-canvas border border-line">
                        <div class="font-extrabold text-indigoBrand mb-1">2. O'qituvchi Mobile App (Offline-First)</div>
                        <p class="text-xs text-ink-muted leading-relaxed">1-Click Davomat (+kasallik rasm yuklash), 5/100/Harf/Rubrika jurnal, AI Vision OMR & Qo'lyozma kamera skaneri, Xulq-atvor teglari, Booking.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-canvas border border-line">
                        <div class="font-extrabold text-indigoBrand mb-1">3. Ota-ona & O'quvchi App</div>
                        <p class="text-xs text-ink-muted leading-relaxed">Jonli Turniket & Avtobus push, Jonli kundalik, Oylik progress grafik, QR Spravka PDF, ScholarCoins Hamyon va Reward Store.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-canvas border border-line">
                        <div class="font-extrabold text-indigoBrand mb-1">4. Telegram Bot Integratsiya UI</div>
                        <p class="text-xs text-ink-muted leading-relaxed">Payme/Click/Uzum inline to'lov tugmalari, `/spravka` komandasi, AI Smart Report haftalik xulosalari va turniket kirish-chiqish xabarlari.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
