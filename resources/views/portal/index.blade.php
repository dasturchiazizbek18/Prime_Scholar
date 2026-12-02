@extends('layouts.prime')
@section('title', 'Ota-ona va O\'quvchi Portali — Prime Scholar')
@section('page_title', 'Ota-ona va O\'quvchi Portali + Telegram Bot')
@section('page_subtitle', 'Turniket keldi-ketdi, Jonli kundalik, Progress PDF, QR Elektron Spravka, To\'garaklar, Menyu va Anonim So\'rovnoma')

@section('content')
<div class="space-y-6">
    <!-- Child Switcher + Live Turniket Control -->
    <div class="ps-card p-5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET">
                <select name="student_id" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-sm font-extrabold text-indigoBrand">
                    @foreach($students as $stOpt)
                        <option value="{{ $stOpt->id }}" @selected($stOpt->id === $student->id)>{{ $stOpt->full_name }} ({{ $stOpt->schoolClass?->name }})</option>
                    @endforeach
                </select>
            </form>
            <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $student->turniket_status === 'in' ? 'bg-emerald-50 text-emeraldTone border border-emerald-200' : 'bg-canvas text-ink-muted border border-line' }}">
                {{ $student->turniket_status === 'in' ? '🟢 Maktabda' : '⚪ Maktabdan chiqqan' }} · {{ $student->last_turniket_at?->format('H:i') }}
            </span>
            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold bg-indigoBrand-soft text-indigoBrand-dark">
                🪙 {{ $student->scholar_coins }} ScholarCoins
            </span>
        </div>

        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('portal.turniket', $student) }}">
                @csrf
                <input type="hidden" name="direction" value="in">
                <button type="submit" class="ps-btn-secondary px-3.5 py-2 text-xs text-emeraldTone border-emerald-200">🟢 Turniket Kirish (Simulyatsiya)</button>
            </form>
            <form method="POST" action="{{ route('portal.turniket', $student) }}">
                @csrf
                <input type="hidden" name="direction" value="out">
                <button type="submit" class="ps-btn-secondary px-3.5 py-2 text-xs">🔵 Turniket Chiqish</button>
            </form>
        </div>
    </div>

    <!-- Main 2-Column Grid: Progress + Jonli Kundalik + Telegram Bot -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Left 7 cols: Progress Report + Live Diary + Homework -->
        <div class="lg:col-span-7 space-y-5">
            <!-- Monthly Progress Chart + Printable PDF -->
            <div class="ps-card p-5">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                    <div>
                        <h2 class="text-base font-extrabold text-ink">Haftalik va Oylik Progress Hisoboti</h2>
                        <p class="text-xs text-ink-muted">O'tgan oy ({{ $prevAvg }}%) → Joriy oy ({{ $currentAvg }}%) · <span class="text-emeraldTone font-bold">+{{ round($currentAvg - $prevAvg, 1) }}% o'sish</span></p>
                    </div>
                    <button type="button" onclick="window.print()" class="ps-btn-secondary px-3 py-1.5 text-xs no-print">🖨️ PDF Hisobot</button>
                </div>
                <svg viewBox="0 0 320 130" class="w-full h-[140px]" role="img" aria-label="O'quvchi progress grafigi">
                    <line x1="12" y1="108" x2="308" y2="108" stroke="#E3E5F2"></line>
                    @foreach($progressSeries as $idx => $pt)
                        @php $bx = 28 + $idx * 72; $bh = max(20, (int)round($pt['v'] * 0.9)); $by = 108 - $bh; @endphp
                        <rect x="{{ $bx }}" y="{{ $by }}" width="38" height="{{ $bh }}" rx="8" fill="{{ $idx === 3 ? '#3B3FD9' : '#C9CBF5' }}"></rect>
                        <text x="{{ $bx + 19 }}" y="{{ $by - 5 }}" text-anchor="middle" font-size="11" font-weight="800" fill="#12152F">{{ $pt['v'] }}%</text>
                        <text x="{{ $bx + 19 }}" y="124" text-anchor="middle" font-size="11" fill="#565B7A">{{ $pt['m'] }}</text>
                    @endforeach
                </svg>
            </div>

            <!-- Jonli Kundalik (Live Grades & Comments) -->
            <div class="ps-card p-5">
                <h2 class="text-base font-extrabold text-ink mb-3">📖 Jonli Kundalik (Baholar va Izohlar)</h2>
                <div class="space-y-2.5">
                    @forelse($student->grades->sortByDesc('graded_at')->take(8) as $gr)
                        <div class="p-3.5 rounded-2xl bg-canvas border border-line flex justify-between items-start gap-3">
                            <div>
                                <div class="text-sm font-extrabold text-ink">{{ $gr->subject?->name }} — {{ $gr->topic }}</div>
                                <div class="text-xs text-ink-muted mt-0.5">{{ $gr->comment ?: 'Izoh yo\'q' }}</div>
                                <div class="text-[11px] text-ink-muted mt-1">{{ $gr->graded_at?->format('d.m.Y H:i') }}</div>
                            </div>
                            <span class="shrink-0 px-3 py-1.5 rounded-xl bg-indigoBrand text-white text-sm font-extrabold">{{ $gr->score_display }}</span>
                        </div>
                    @empty
                        <div class="text-sm text-ink-muted">Hozircha baholar yo'q.</div>
                    @endforelse
                </div>
            </div>

            <!-- Homeworks + Direct Submission -->
            <div class="ps-card p-5 space-y-3">
                <h2 class="text-base font-extrabold text-ink">📝 Uy vazifalari va Topshirish</h2>
                @foreach($homeworks as $hw)
                    @php $mySub = $hw->submissions->first(); @endphp
                    <div class="p-4 rounded-2xl bg-canvas border border-line space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <span class="text-[11px] font-bold text-indigoBrand">{{ $hw->subject?->name }} · {{ strtoupper($hw->media_type) }}</span>
                                <div class="text-sm font-extrabold text-ink">{{ $hw->title }}</div>
                                <p class="text-xs text-ink-muted">{{ $hw->description }}</p>
                            </div>
                            <span class="text-[11px] font-bold text-amberTone shrink-0">{{ $hw->deadline?->format('d.m H:i') }}</span>
                        </div>
                        @if($mySub)
                            <div class="text-xs font-bold text-emeraldTone">✓ Topshirilgan ({{ $mySub->score ? $mySub->score . ' ball' : 'Tekshirilmoqda' }})</div>
                        @else
                            <form method="POST" action="{{ route('portal.homework.submit', $hw) }}" class="flex gap-2">
                                @csrf
                                <input type="hidden" name="student_id" value="{{ $student->id }}">
                                <input name="content" required placeholder="Javobingiz yoki rasm/audio havolasi..." class="ps-input text-xs py-1.5 flex-1">
                                <button type="submit" class="ps-btn-primary px-3.5 py-1.5 text-xs">Topshirish</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right 5 cols: QR Elektron Spravka + Live Telegram Bot + Turniket Timeline -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Elektron Ma'lumotnoma (QR Spravka) Generator -->
            <div class="ps-card p-5 space-y-3 border-indigoBrand/30">
                <div class="flex items-center gap-2">
                    <span class="w-9 h-9 rounded-xl bg-indigoBrand-soft text-indigoBrand flex items-center justify-center font-extrabold">QR</span>
                    <div>
                        <h2 class="text-base font-extrabold text-ink">Elektron Ma'lumotnoma (Spravka)</h2>
                        <p class="text-xs text-ink-muted">1 bosishda QR-kodli rasmiy PDF hujjat generatsiya qilinadi</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('portal.certificate.issue', $student) }}" class="space-y-2.5">
                    @csrf
                    <input name="purpose" required value="Bank / Elchixona / Ish joyiga taqdim etish uchun" class="ps-input text-xs">
                    <button type="submit" class="ps-btn-primary w-full py-2.5 text-xs">📄 QR-kodli Spravka yaratish (PDF)</button>
                </form>
                @if($student->certificates->isNotEmpty())
                    <div class="pt-2 border-t border-line space-y-1.5">
                        <div class="text-[11px] font-bold text-ink-muted">Oldingi ma'lumotnomalar:</div>
                        @foreach($student->certificates->take(3) as $c)
                            <div class="flex justify-between items-center text-xs bg-canvas px-3 py-2 rounded-xl">
                                <span class="font-mono font-bold text-indigoBrand">{{ $c->code }}</span>
                                <div class="flex gap-2">
                                    <a href="{{ route('portal.certificate.print', $c) }}" class="font-bold text-ink hover:text-indigoBrand">PDF ↗</a>
                                    <a href="{{ route('verify.certificate', $c->code) }}" class="font-bold text-emeraldTone">Tekshirish</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Live Telegram Bot Feed -->
            <div class="ps-card p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-ink">🤖 @PrimeScholarBot (Jonli xabarlar)</h2>
                    <span class="text-[11px] font-bold text-emeraldTone">● Ulangan</span>
                </div>
                <div class="space-y-2.5 max-h-[340px] overflow-y-auto pr-1">
                    @foreach($telegramFeed as $msg)
                        <div class="p-3.5 rounded-2xl bg-canvas border border-line text-xs space-y-1.5">
                            <div class="flex justify-between text-[11px] font-bold text-indigoBrand uppercase">
                                <span>{{ $msg->category }}</span>
                                <span class="text-ink-muted">{{ $msg->sent_at?->format('d.m H:i') }}</span>
                            </div>
                            <p class="text-ink leading-snug">{{ $msg->message }}</p>
                            @if(!empty($msg->action_links_json))
                                <div class="flex gap-1.5 pt-1">
                                    <span class="px-2 py-1 rounded-lg bg-indigoBrand-soft text-indigoBrand-dark font-bold text-[11px]">Payme</span>
                                    <span class="px-2 py-1 rounded-lg bg-indigoBrand-soft text-indigoBrand-dark font-bold text-[11px]">Click</span>
                                    <span class="px-2 py-1 rounded-lg bg-indigoBrand-soft text-indigoBrand-dark font-bold text-[11px]">Uzum</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Booking Consultation with Teacher -->
            <div class="ps-card p-5 space-y-3">
                <h2 class="text-base font-extrabold text-ink">📅 O'qituvchi bilan suhbatga yozilish</h2>
                @forelse($availableBookings as $slot)
                    <form method="POST" action="{{ route('portal.booking.book', $slot) }}" class="p-3 rounded-xl bg-canvas border border-line space-y-2 text-xs">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <div class="font-bold text-ink">{{ $slot->teacher?->name }} · {{ $slot->date?->format('d.m') }} {{ $slot->start_time }} ({{ strtoupper($slot->mode) }})</div>
                        <div class="flex gap-2">
                            <input name="topic" required placeholder="Suhbat mavzusi..." class="ps-input text-xs py-1.5 flex-1">
                            <button type="submit" class="ps-btn-primary px-3 py-1.5 text-xs">Band qilish</button>
                        </div>
                    </form>
                @empty
                    <div class="text-xs text-ink-muted">Hozircha bo'sh qabul soatlari yo'q.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Clubs, Canteen Menu & Anonymous Monthly Survey -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Clubs -->
        <div class="ps-card p-5 space-y-3">
            <h2 class="text-base font-extrabold text-ink">🎨 To'garaklarga yozilish</h2>
            @foreach($clubs as $club)
                @php $enrolled = in_array($club->id, $enrolledClubIds, true); @endphp
                <div class="p-3.5 rounded-2xl bg-canvas border border-line flex justify-between items-center gap-2 text-xs">
                    <div>
                        <div class="font-extrabold text-sm text-ink">{{ $club->name }}</div>
                        <div class="text-ink-muted">{{ $club->schedule_text }} · {{ $club->coach_name }}</div>
                        <div class="text-indigoBrand font-bold mt-0.5">{{ $club->monthly_fee > 0 ? number_format($club->monthly_fee, 0, '.', ' ') . " so'm/oy" : 'Bepul' }}</div>
                    </div>
                    @if($enrolled)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emeraldTone font-bold shrink-0">✓ Yozilgan</span>
                    @else
                        <form method="POST" action="{{ route('portal.clubs.enroll', $club) }}">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <button type="submit" class="ps-btn-primary px-3 py-1.5 text-xs shrink-0">Yozilish</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Weekly Canteen Menu -->
        <div class="ps-card p-5 space-y-3">
            <h2 class="text-base font-extrabold text-ink">🍽️ Oshxona haftalik menyusi</h2>
            @php $dLbl = [1=>'Dush',2=>'Sesh',3=>'Chor',4=>'Pay',5=>'Juma',6=>'Shanba']; @endphp
            <div class="space-y-2 max-h-[340px] overflow-y-auto">
                @foreach($menus as $m)
                    <div class="p-3 rounded-xl bg-canvas border border-line text-xs">
                        <div class="flex justify-between font-extrabold text-indigoBrand"><span>{{ $dLbl[$m->day_of_week] ?? $m->day_of_week }}</span><span>{{ $m->calories }} kkal</span></div>
                        <div class="text-ink mt-1"><strong>Nonushta:</strong> {{ $m->breakfast }}</div>
                        <div class="text-ink"><strong>Tushlik:</strong> {{ $m->lunch }}</div>
                        <div class="text-ink-muted"><strong>Poldnik:</strong> {{ $m->snack }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Anonymous Parent Survey -->
        <div class="ps-card p-5 space-y-3">
            <h2 class="text-base font-extrabold text-ink">⭐ Oylik Anonim Baholash</h2>
            <p class="text-xs text-ink-muted">Shaxsingiz 100% sir saqlanadi. Baholaringiz maktab sifati va o'qituvchilar KPI ga ta'sir qiladi.</p>
            <form method="POST" action="{{ route('portal.survey.submit') }}" class="space-y-2.5">
                @csrf
                <input type="hidden" name="branch_id" value="{{ $student->branch_id }}">
                <div>
                    <label class="text-xs font-bold">O'qituvchi</label>
                    <select name="teacher_id" class="ps-input mt-1 text-xs">@foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->name }} ({{ $t->subject_specialty }})</option>@endforeach</select>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div><label class="text-[11px] font-bold">Sharoit (1-5)</label><input name="facility_rating" type="number" min="1" max="5" value="5" class="ps-input text-xs py-1.5 mt-0.5"></div>
                    <div><label class="text-[11px] font-bold">Oshxona (1-5)</label><input name="canteen_rating" type="number" min="1" max="5" value="5" class="ps-input text-xs py-1.5 mt-0.5"></div>
                    <div><label class="text-[11px] font-bold">O'qituvchi</label><input name="teacher_rating" type="number" min="1" max="5" value="5" class="ps-input text-xs py-1.5 mt-0.5"></div>
                </div>
                <textarea name="comment" rows="2" placeholder="Taklif yoki fikringiz (anonim)..." class="ps-input text-xs"></textarea>
                <button type="submit" class="ps-btn-primary w-full py-2 text-xs">Anonim yuborish</button>
            </form>
        </div>
    </div>
</div>
@endsection
