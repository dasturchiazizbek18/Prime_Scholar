@extends('layouts.prime')
@section('title', 'AI Studiya — Prime Scholar Enterprise')
@section('page_title', 'Sun\'iy Intellekt (AI) Studiyasi — 5 ta To\'liq Modul')
@section('page_subtitle', 'AI Test Generatori (A/B/C/D), AI KTP & Word Export, AI Vision (OMR + Qo\'lyozma), AI Smart Report & AI Zaif Nuqtalar')

@section('content')
@php
    $activeTab = session('active_tab', 'test');
    $aiRes = session('ai_result');
@endphp
<div x-data="{ tab: '{{ $activeTab }}' }" class="space-y-6">

    <!-- 5 AI Module Tabs -->
    <div class="ps-card p-3 flex flex-wrap gap-2">
        @foreach([
            ['id' => 'test', 'label' => '1. AI Test Generatori (A/B/C/D)'],
            ['id' => 'ktp', 'label' => '2. AI KTP & Konspekt (Word/PDF)'],
            ['id' => 'vision', 'label' => '3. AI Vision (OMR & Qo\'lyozma)'],
            ['id' => 'report', 'label' => '4. AI Smart Report (Ota-ona)'],
            ['id' => 'weak', 'label' => '5. AI Zaif Nuqtalar Tahlili'],
        ] as $t)
            <button type="button" @click="tab = '{{ $t['id'] }}'"
                    :class="tab === '{{ $t['id'] }}' ? 'bg-indigoBrand text-white shadow-sm' : 'bg-canvas text-ink hover:bg-indigoBrand-soft/50'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition">
                {{ $t['label'] }}
            </button>
        @endforeach
    </div>

    <!-- ==================== 1. AI TEST GENERATOR ==================== -->
    <div x-show="tab === 'test'" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-4 ps-card p-5 space-y-4">
            <h2 class="text-base font-extrabold text-ink">⚡ 10 soniyada 4 variantli test tuzish</h2>
            <form method="POST" action="{{ route('ai.test') }}" class="space-y-3">
                @csrf
                <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="text-xs font-bold">Sinf</label><select name="school_class_id" class="ps-input mt-1 text-xs">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="text-xs font-bold">Mavzu *</label><input name="topic" required value="Kvadrat tenglamalar va Vieta teoremasi" class="ps-input mt-1 text-xs"></div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="text-xs font-bold">Qiyinlik</label>
                        <select name="difficulty" class="ps-input mt-1 text-xs">
                            <option value="easy">Oson</option>
                            <option value="medium" selected>O'rta</option>
                            <option value="hard">Qiyin</option>
                            <option value="olympiad">Olimpiada</option>
                        </select>
                    </div>
                    <div><label class="text-xs font-bold">Savollar soni</label><input name="questions_count" type="number" min="4" max="20" value="6" class="ps-input mt-1 text-xs"></div>
                </div>
                <button type="submit" class="ps-btn-primary w-full py-2.5 text-xs">A, B, C, D variantlarni yaratish</button>
            </form>
        </div>

        <div class="lg:col-span-8 ps-card p-5 space-y-4">
            @if($aiRes && $aiRes->module === 'test_generator')
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <h3 class="text-base font-extrabold text-indigoBrand">{{ $aiRes->title }}</h3>
                    <button type="button" onclick="window.print()" class="ps-btn-secondary px-3 py-1.5 text-xs no-print">🖨️ Chop etish / PDF</button>
                </div>
                <div x-data="{ v: 'A' }" class="space-y-3">
                    <div class="flex gap-2">
                        @foreach(['A', 'B', 'C', 'D'] as $vn)
                            <button type="button" @click="v = '{{ $vn }}'" :class="v === '{{ $vn }}' ? 'bg-indigoBrand text-white' : 'bg-canvas text-ink'" class="px-3.5 py-1.5 rounded-lg text-xs font-extrabold">{{ $vn }}-variant</button>
                        @endforeach
                    </div>
                    @foreach(($aiRes->output_json['variants'] ?? []) as $vKey => $vBody)
                        <div x-show="v === '{{ $vKey }}'" class="space-y-3">
                            @foreach($vBody['mcq'] ?? [] as $q)
                                <div class="p-3.5 rounded-2xl bg-canvas border border-line text-xs space-y-1.5">
                                    <div class="font-bold text-ink">{{ $q['question'] }}</div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-ink-muted">
                                        @foreach($q['options'] as $ok => $ov)
                                            <div><strong>{{ $ok }})</strong> {{ $ov }}</div>
                                        @endforeach
                                    </div>
                                    <div class="text-[11px] font-bold text-emeraldTone">To'g'ri javob: {{ $q['answer'] }}</div>
                                </div>
                            @endforeach
                            <div class="p-3.5 rounded-2xl bg-indigoBrand-soft/40 border border-indigoBrand/20 text-xs space-y-1">
                                <div><strong>Ochiq savol:</strong> {{ $vBody['open_question'] ?? '' }}</div>
                                <div><strong>Amaliy mashq:</strong> {{ $vBody['practical_task'] ?? '' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center text-sm text-ink-muted">Chap tomondan fan va mavzuni kiriting — AI 1 soniyada A, B, C, D variantlar, ochiq savollar va kalitlarni yaratib beradi.</div>
            @endif
        </div>
    </div>

    <!-- ==================== 2. AI KTP & LESSON PLAN ==================== -->
    <div x-show="tab === 'ktp'" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-4 ps-card p-5 space-y-4">
            <h2 class="text-base font-extrabold text-ink">📄 AI KTP va Dars Konspekti</h2>
            <form method="POST" action="{{ route('ai.ktp') }}" class="space-y-3">
                @csrf
                <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="text-xs font-bold">Sinf</label><select name="school_class_id" class="ps-input mt-1 text-xs">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="text-xs font-bold">Dars mavzusi *</label><input name="topic" required value="Python algoritmlari va rekursiya" class="ps-input mt-1 text-xs"></div>
                <div>
                    <label class="text-xs font-bold">Reja turi</label>
                    <select name="plan_type" class="ps-input mt-1 text-xs">
                        <option value="daily">Kundalik dars konspekti (45 daq)</option>
                        <option value="annual">Yillik KTP moduli</option>
                    </select>
                </div>
                <button type="submit" class="ps-btn-primary w-full py-2.5 text-xs">KTP & Konspektni yaratish</button>
            </form>
        </div>

        <div class="lg:col-span-8 ps-card p-5 space-y-4">
            @if($aiRes && $aiRes->module === 'ktp_plan')
                @php $ktp = $aiRes->output_json; @endphp
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <h3 class="text-base font-extrabold text-indigoBrand">{{ $aiRes->title }}</h3>
                    <div class="flex gap-2 no-print">
                        <a href="{{ route('ai.ktp.word', $aiRes) }}" class="ps-btn-primary px-3.5 py-1.5 text-xs">⬇ Word (.doc) yuklash</a>
                        <button type="button" onclick="window.print()" class="ps-btn-secondary px-3.5 py-1.5 text-xs">🖨️ PDF</button>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-canvas border border-line text-xs space-y-1.5">
                    <div class="font-extrabold text-sm text-ink">Dars maqsadlari:</div>
                    @foreach($ktp['objectives'] ?? [] as $ob)
                        <div>• {{ $ob }}</div>
                    @endforeach
                </div>
                <div class="table-wrapper">
                    <table class="ps-table">
                        <thead><tr><th>Vaqt</th><th>Bosqich</th><th>O'qituvchi va o'quvchi faoliyati</th></tr></thead>
                        <tbody>
                            @foreach($ktp['stages'] ?? [] as $stg)
                                <tr>
                                    <th class="whitespace-nowrap text-xs text-indigoBrand">{{ $stg['time'] }}</th>
                                    <td class="font-bold text-xs">{{ $stg['stage'] }}</td>
                                    <td class="text-xs text-ink-muted">{{ $stg['activity'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-12 text-center text-sm text-ink-muted">KTP mavzusini kiriting — tayyor 45 daqiqalik texnologik xarita va yuklab olinadigan Word (.doc) shablon yaratiladi.</div>
            @endif
        </div>
    </div>

    <!-- ==================== 3. AI VISION (OMR + HANDWRITING) ==================== -->
    <div x-show="tab === 'vision'" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- OMR Test Scanner -->
        <div class="ps-card p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-base font-extrabold text-ink">📷 AI Vision: OMR Test Skaner (1 soniyada)</h2>
                <span class="text-[11px] font-bold bg-emerald-50 text-emeraldTone px-2.5 py-0.5 rounded-full">Jurnalga avto-yozish</span>
            </div>
            <form method="POST" action="{{ route('ai.omr') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold">O'quvchi</label><select name="student_id" class="ps-input mt-1 text-xs">@foreach($students as $st)<option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->schoolClass?->name }})</option>@endforeach</select></div>
                    <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="text-xs font-bold">Nazorat mavzusi</label><input name="topic" required value="2-chorak OMR Test (10 savol)" class="ps-input mt-1 text-xs"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold">To'g'ri kalit (A-D)</label><input name="answer_key" required value="ABCDABCDAB" class="ps-input mt-1 text-xs font-mono font-bold uppercase"></div>
                    <div><label class="text-xs font-bold">Kamera o'qigan javoblar</label><input name="student_answers" required value="ABCDABCCAB" class="ps-input mt-1 text-xs font-mono font-bold uppercase"></div>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold text-ink">
                    <input type="checkbox" name="save_to_gradebook" value="1" checked class="rounded border-line text-indigoBrand">
                    Bahoni avtomatik elektron jurnalga tushirish
                </label>
                <button type="submit" class="ps-btn-primary w-full py-2.5 text-xs">⚡ OMR varaqasini tekshirish & Jurnalga yozish</button>
            </form>

            @if($aiRes && $aiRes->module === 'omr_scan')
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2 text-xs">
                    <div class="font-extrabold text-emeraldTone text-sm">Natija: {{ $aiRes->output_json['correct'] }}/{{ $aiRes->output_json['total'] }} to'g'ri · {{ $aiRes->output_json['score'] }}% ({{ $aiRes->output_json['grade5'] }} baho)</div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($aiRes->output_json['details'] ?? [] as $dt)
                            <span class="px-2 py-1 rounded-lg font-mono font-bold {{ $dt['ok'] ? 'bg-white text-emeraldTone border border-emerald-300' : 'bg-red-100 text-red-700' }}">
                                #{{ $dt['q'] }}: {{ $dt['student'] }}{{ $dt['ok'] ? '✓' : '≠'.$dt['key'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Handwriting Checker -->
        <div class="ps-card p-5 space-y-4">
            <h2 class="text-base font-extrabold text-ink">✍️ AI Vision: Qo'lyozma va Insho Tekshiruvchi</h2>
            <form method="POST" action="{{ route('ai.handwriting') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold">O'quvchi</label><select name="student_id" class="ps-input mt-1 text-xs">@foreach($students as $st)<option value="{{ $st->id }}">{{ $st->full_name }}</option>@endforeach</select></div>
                    <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                </div>
                <div>
                    <label class="text-xs font-bold">Daftar rasmi (ixtiyoriy yuklash) + OCR matni</label>
                    <textarea name="sample_text" rows="4" required class="ps-input mt-1 text-xs">x^2 - 5x + 6 = 0 tenglamani yechish uchun x1 = 2 va x2 = 3 deb oldim, chunki 2+3=5 va 2*3=6.</textarea>
                </div>
                <button type="submit" class="ps-btn-secondary w-full py-2.5 text-xs border-indigoBrand text-indigoBrand">🔍 Xatolarni aniqlash va izoh berish</button>
            </form>

            @if($aiRes && $aiRes->module === 'handwriting_scan')
                <div class="p-4 rounded-2xl bg-canvas border border-line space-y-2 text-xs">
                    <div class="font-extrabold text-indigoBrand text-sm">Tavsiya etilgan ball: {{ $aiRes->output_json['estimated_score'] }}/100</div>
                    <ul class="list-disc pl-4 space-y-1 text-ink">
                        @foreach($aiRes->output_json['findings'] ?? [] as $fn)
                            <li>{{ $fn }}</li>
                        @endforeach
                    </ul>
                    <div class="text-ink-muted pt-1">{{ $aiRes->output_json['recommendation'] ?? '' }}</div>
                </div>
            @endif
        </div>
    </div>

    <!-- ==================== 4. AI SMART REPORT ==================== -->
    <div x-show="tab === 'report'" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-4 ps-card p-5 space-y-4">
            <h2 class="text-base font-extrabold text-ink">✨ AI Smart Report (Ota-ona uchun)</h2>
            <p class="text-xs text-ink-muted">O'quvchining haqiqiy baholari, davomati va #teglarini tahlil qilib muloyim, tavsiyali xulosa yozadi.</p>
            <form method="POST" action="{{ route('ai.smart-report') }}" class="space-y-3">
                @csrf
                <div><label class="text-xs font-bold">O'quvchini tanlang</label><select name="student_id" class="ps-input mt-1 text-xs">@foreach($students as $st)<option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->schoolClass?->name }})</option>@endforeach</select></div>
                <label class="flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="send_telegram" value="1" checked class="rounded border-line text-indigoBrand">
                    Ota-onaning Telegram botiga ham yuborish
                </label>
                <button type="submit" class="ps-btn-primary w-full py-2.5 text-xs">✨ Xulosa yozish & Yuborish</button>
            </form>
        </div>

        <div class="lg:col-span-8 ps-card p-5 space-y-4">
            @if($aiRes && $aiRes->module === 'smart_report')
                <div class="p-5 rounded-2xl bg-indigoBrand-soft/40 border border-indigoBrand/25 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-extrabold text-indigoBrand">{{ $aiRes->title }}</span>
                        <span class="text-xs font-bold bg-emerald-50 text-emeraldTone px-2.5 py-0.5 rounded-full">✓ Telegramga yuborildi</span>
                    </div>
                    <p class="text-sm leading-relaxed text-ink">{{ $aiRes->output_json['summary'] ?? '' }}</p>
                </div>
            @endif
            <h3 class="text-sm font-extrabold text-ink">Oldingi AI Generatsiyalar tarixi</h3>
            <div class="space-y-2">
                @foreach($history as $h)
                    <div class="p-3 rounded-xl bg-canvas border border-line text-xs flex justify-between items-center gap-2">
                        <div>
                            <span class="font-bold text-indigoBrand uppercase">[{{ $h->module }}]</span>
                            <span class="font-bold text-ink ml-1">{{ $h->title }}</span>
                        </div>
                        <span class="text-ink-muted shrink-0">{{ $h->created_at?->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ==================== 5. AI WEAK-SPOT DETECTOR ==================== -->
    <div x-show="tab === 'weak'" class="ps-card p-5 space-y-4">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <div>
                <h2 class="text-base font-extrabold text-ink">🎯 AI Zaif Nuqtalarni Aniqlash (Real Jurnal Ma'lumotlari Asosida)</h2>
                <p class="text-xs text-ink-muted">Qaysi sinf va o'quvchi qaysi mavzularda oqsayotgani avtomatik hisoblanadi va keyingi dars uchun tavsiya beriladi.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($weakTopics as $wt)
                @php $isWeak = $wt['avg'] < 75; @endphp
                <div class="p-4 rounded-2xl border {{ $isWeak ? 'border-amber-300 bg-amber-50/40' : 'border-line bg-canvas' }} space-y-2.5">
                    <div class="flex justify-between items-start gap-2">
                        <div class="text-sm font-extrabold text-ink">{{ $wt['label'] }}</div>
                        <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-extrabold {{ $isWeak ? 'bg-amber-100 text-amberTone' : 'bg-emerald-50 text-emeraldTone' }}">
                            {{ $wt['avg'] }}%
                        </span>
                    </div>
                    <div class="h-2 rounded-full bg-white overflow-hidden border border-line">
                        <div class="h-full rounded-full {{ $isWeak ? 'bg-amber-500' : 'bg-emeraldTone' }}" style="width: {{ min(100, $wt['avg']) }}%"></div>
                    </div>
                    <p class="text-xs text-ink leading-relaxed">{{ $wt['advice'] }}</p>
                    @if(!empty($wt['low_students']))
                        <div class="text-[11px] font-bold text-amberTone">
                            Qo'shimcha mashq kerak: {{ implode(', ', $wt['low_students']) }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
