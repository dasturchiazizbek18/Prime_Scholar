@extends('layouts.prime')
@section('title', 'Aqlli Dars Jadvali va Zamena — Prime Scholar')
@section('page_title', 'Aqlli Dars Jadvali (Auto-Scheduler) & Zamena')
@section('page_subtitle', 'Konfliktsiz avtomatik jadval tuzish, bo\'sh o\'qituvchini topish va zamena bonusini maoshga avtomatik qo\'shish')

@section('content')
<div class="space-y-6">
    <!-- Top Controls -->
    <div class="ps-card p-5 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-2.5">
            <label for="class_filter" class="text-xs font-bold text-ink-muted">Sinf bo'yicha filtr:</label>
            <select id="class_filter" name="class_id" onchange="this.form.submit()" class="ps-input !w-auto py-2">
                <option value="">Barcha sinflar</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected((string)$selectedClassId === (string)$c->id)>{{ $c->name }} ({{ $c->branch?->name }})</option>
                @endforeach
            </select>
        </form>

        <div class="flex flex-wrap gap-2.5">
            <form method="POST" action="{{ route('admin.schedule.auto') }}">
                @csrf
                <button type="submit" class="ps-btn-primary text-xs sm:text-sm px-4 py-2.5 inline-flex items-center gap-2">
                    ⚡ Avto-jadval tuzish (Konfliktsiz)
                </button>
            </form>
            <button type="button" data-open-dialog="dlg-slot" class="ps-btn-secondary text-xs sm:text-sm px-4 py-2.5">+ Dars qo'shish</button>
            <button type="button" data-open-dialog="dlg-sub" class="ps-btn-secondary text-xs sm:text-sm px-4 py-2.5 text-amberTone border-amber-200">+ Zamena ochish</button>
        </div>
    </div>

    <!-- Zamena (Substitutions) Smart Matcher -->
    <div class="ps-card p-5">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
            <div>
                <h2 class="text-base font-extrabold text-ink">Zamena (O'rinbosarlik) va Avtomatik Taqsimot</h2>
                <p class="text-xs text-ink-muted">Tizim aynan shu dars soatida bo'sh turgan o'qituvchilarni avtomatik ajratib ko'rsatadi va bonusni maoshiga qo'shadi.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @forelse($substitutions as $sub)
                <div class="p-4 rounded-2xl border {{ $sub->status === 'open' ? 'border-amber-300 bg-amber-50/40' : 'border-line bg-canvas' }} space-y-3">
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $sub->status === 'open' ? 'bg-amber-100 text-amberTone' : 'bg-emerald-100 text-emeraldTone' }}">
                                {{ $sub->status === 'open' ? 'Ochiq zamena' : 'Tasdiqlangan' }}
                            </span>
                            <div class="text-sm font-extrabold text-ink mt-1.5">
                                {{ $sub->scheduleSlot?->schoolClass?->name }} · {{ $sub->scheduleSlot?->subject?->name }}
                                ({{ $days[$sub->scheduleSlot?->day_of_week ?? 1] }}, {{ $sub->scheduleSlot?->start_time }})
                            </div>
                            <div class="text-xs text-ink-muted mt-0.5">
                                Kela olmaydigan: <strong>{{ $sub->absentTeacher?->name }}</strong> · Sabab: {{ $sub->reason }}
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs text-ink-muted">Qo'shimcha haq</div>
                            <div class="text-sm font-extrabold text-emeraldTone">+{{ number_format($sub->extra_pay, 0, '.', ' ') }} so'm</div>
                        </div>
                    </div>

                    @if($sub->status === 'open')
                        <form method="POST" action="{{ route('admin.substitutions.assign', $sub) }}" class="flex flex-wrap items-center gap-2 pt-2 border-t border-amber-200/70">
                            @csrf
                            <select name="substitute_teacher_id" required class="ps-input flex-1 min-w-[200px] py-2 text-xs">
                                <option value="">Bo'sh o'qituvchini tanlang ({{ $sub->free_teachers->count() }} ta bo'sh)</option>
                                @foreach($sub->free_teachers as $ft)
                                    <option value="{{ $ft->id }}">{{ $ft->name }} — {{ $ft->subject_specialty }} (Bo'sh ✓)</option>
                                @endforeach
                            </select>
                            <button type="submit" class="ps-btn-primary px-4 py-2 text-xs">Tayinlash & Maoshga qo'shish</button>
                        </form>
                    @else
                        <div class="text-xs font-bold text-emeraldTone pt-2 border-t border-line">
                            ✓ O'rinbosar: {{ $sub->substituteTeacher?->name }} (Bonus maoshiga avtomatik qo'shildi)
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-2 text-sm text-ink-muted py-4">Hozircha zamena so'rovlari yo'q.</div>
            @endforelse
        </div>
    </div>

    <!-- Weekly Timetable Grid -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-4">Haftalik Dars Jadvali ({{ $slots->count() }} ta dars)</h2>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Haftalik dars jadvali">
            <table class="ps-table">
                <thead>
                    <tr>
                        <th>Soat / Vaqt</th>
                        @foreach($days as $dNum => $dName)
                            <th>{{ $dName }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($periods as $pNum => [$stTime, $enTime])
                        <tr>
                            <th class="whitespace-nowrap">
                                <div class="text-xs font-extrabold text-indigoBrand">{{ $pNum }}-dars</div>
                                <div class="text-[11px] text-ink-muted font-normal">{{ $stTime }}–{{ $enTime }}</div>
                            </th>
                            @foreach($days as $dNum => $dName)
                                @php $cellSlots = $slots->where('day_of_week', $dNum)->where('period_number', $pNum); @endphp
                                <td class="align-top min-w-[175px]">
                                    <div class="space-y-1.5">
                                        @forelse($cellSlots as $sl)
                                            <div class="p-2.5 rounded-xl bg-canvas border border-line text-xs relative group">
                                                <div class="flex justify-between items-start gap-1">
                                                    <span class="font-extrabold text-ink">{{ $sl->subject?->name }}</span>
                                                    <form method="POST" action="{{ route('admin.schedule.delete', $sl) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" title="O'chirish" class="text-ink-muted hover:text-red-600 text-[11px] font-bold">✕</button>
                                                    </form>
                                                </div>
                                                <div class="text-[11px] font-bold text-indigoBrand">{{ $sl->schoolClass?->name }} · {{ $sl->room?->name }}</div>
                                                <div class="text-[11px] text-ink-muted">{{ $sl->teacher?->name }}</div>
                                            </div>
                                        @empty
                                            <span class="text-[11px] text-ink-muted/50">—</span>
                                        @endforelse
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Slot Dialog -->
<dialog id="dlg-slot" closedby="any" aria-labelledby="dlg-slot-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-slot-h" class="text-base font-extrabold">Jadvalga dars qo'shish (Konflikt tekshiruvi bilan)</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.schedule.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Sinf</label><select name="school_class_id" class="ps-input mt-1">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">O'qituvchi</label><select name="teacher_id" class="ps-input mt-1">@foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->name }} ({{ $t->subject_specialty }})</option>@endforeach</select></div>
            <div><label class="text-xs font-bold">Xona</label><select name="room_id" class="ps-input mt-1">@foreach($rooms as $r)<option value="{{ $r->id }}">{{ $r->name }} ({{ $r->capacity }} o'rin)</option>@endforeach</select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Kun</label><select name="day_of_week" class="ps-input mt-1">@foreach($days as $k => $d)<option value="{{ $k }}">{{ $d }}</option>@endforeach</select></div>
            <div><label class="text-xs font-bold">Dars soati</label><select name="period_number" class="ps-input mt-1">@foreach($periods as $k => $p)<option value="{{ $k }}">{{ $k }}-dars ({{ $p[0] }}–{{ $p[1] }})</option>@endforeach</select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Saqlash</button>
        </div>
    </form>
</dialog>

<!-- Create Substitution Dialog -->
<dialog id="dlg-sub" closedby="any" aria-labelledby="dlg-sub-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-sub-h" class="text-base font-extrabold">Zamena (O'rinbosarlik) ochish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.substitutions.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div>
            <label class="text-xs font-bold">Qaysi dars uchun?</label>
            <select name="schedule_slot_id" class="ps-input mt-1">
                @foreach($slots as $sl)
                    <option value="{{ $sl->id }}">{{ $days[$sl->day_of_week] }} {{ $sl->start_time }} · {{ $sl->schoolClass?->name }} · {{ $sl->subject?->name }} ({{ $sl->teacher?->name }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Sana</label><input name="date" type="date" value="{{ today()->format('Y-m-d') }}" required class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Qo'shimcha haq (so'm)</label><input name="extra_pay" type="number" value="150000" required class="ps-input mt-1"></div>
        </div>
        <div><label class="text-xs font-bold">Sababi *</label><input name="reason" required placeholder="O'qituvchi konferensiyada / betob" class="ps-input mt-1"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Zamena ochish</button>
        </div>
    </form>
</dialog>
@endsection
