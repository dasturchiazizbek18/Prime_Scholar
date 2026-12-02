@extends('layouts.prime')
@section('title', 'Filiallar va Akademik struktura — Prime Scholar')
@section('page_title', 'Ko\'p filialli boshqaruv va Akademik struktura')
@section('page_subtitle', 'Filiallar, o\'quv yili/choraklar, sinflar, chuqurlashtirilgan guruhlar, xonalar bandligi va o\'quvchilar')

@section('content')
<div class="space-y-6">
    <!-- Action Toolbar -->
    <div class="flex flex-wrap gap-2.5">
        <button type="button" data-open-dialog="dlg-branch" class="ps-btn-primary text-xs sm:text-sm px-4 py-2.5">+ Yangi filial</button>
        <button type="button" data-open-dialog="dlg-class" class="ps-btn-secondary text-xs sm:text-sm px-4 py-2.5">+ Sinf / Chuqurlashtirilgan guruh</button>
        <button type="button" data-open-dialog="dlg-room" class="ps-btn-secondary text-xs sm:text-sm px-4 py-2.5">+ Xona qo'shish</button>
        <button type="button" data-open-dialog="dlg-student" class="ps-btn-secondary text-xs sm:text-sm px-4 py-2.5">+ Yangi o'quvchi</button>
    </div>

    <!-- Branches Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($branches as $br)
            <div class="ps-card p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-[11px] font-mono font-bold text-indigoBrand bg-indigoBrand-soft px-2.5 py-0.5 rounded-full">{{ $br->code }}</span>
                        <h2 class="text-base font-extrabold text-ink mt-1.5">{{ $br->name }}</h2>
                        <p class="text-xs text-ink-muted">{{ $br->address }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.branches.toggle', $br) }}">
                        @csrf
                        <button type="submit" class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $br->is_active ? 'bg-emerald-50 text-emeraldTone' : 'bg-red-50 text-red-700' }}">
                            {{ $br->is_active ? 'Faol' : 'To\'xtatilgan' }}
                        </button>
                    </form>
                </div>
                <div class="grid grid-cols-3 gap-2 pt-2 border-t border-line text-center">
                    <div class="bg-canvas rounded-xl p-2"><div class="text-sm font-extrabold">{{ $br->students_count }}</div><div class="text-[10px] text-ink-muted">O'quvchi</div></div>
                    <div class="bg-canvas rounded-xl p-2"><div class="text-sm font-extrabold">{{ $br->classes_count }}</div><div class="text-[10px] text-ink-muted">Sinf/Guruh</div></div>
                    <div class="bg-canvas rounded-xl p-2"><div class="text-sm font-extrabold">{{ $br->rooms_count }}</div><div class="text-[10px] text-ink-muted">Xona</div></div>
                </div>
                <div class="text-xs text-ink-muted flex justify-between">
                    <span>Direktor: <strong>{{ $br->director_name }}</strong></span>
                    <span>Oylik: <strong>{{ number_format($br->monthly_fee_default / 1000000, 1) }} mln</strong></span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Academic Year & Quarters -->
    <div class="ps-card p-5">
        @foreach($academicYears as $ay)
            <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                <div>
                    <h2 class="text-base font-extrabold text-ink">{{ $ay->name }}</h2>
                    <p class="text-xs text-ink-muted">{{ $ay->start_date->format('d.m.Y') }} — {{ $ay->end_date->format('d.m.Y') }}</p>
                </div>
                <span class="text-xs font-bold bg-indigoBrand-soft text-indigoBrand-dark px-3 py-1 rounded-full">Joriy o'quv yili</span>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($ay->quarters as $q)
                    <div class="p-3.5 rounded-2xl border {{ $q->is_current ? 'border-indigoBrand bg-indigoBrand-soft/35' : 'border-line bg-canvas' }}">
                        <div class="flex justify-between items-center">
                            <span class="font-extrabold text-sm">{{ $q->name }}</span>
                            @if($q->is_current)
                                <span class="text-[11px] font-bold text-indigoBrand">● Faol</span>
                            @else
                                <form method="POST" action="{{ route('admin.quarters.activate', $q) }}">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-bold text-ink-muted hover:text-indigoBrand">Faollashtirish</button>
                                </form>
                            @endif
                        </div>
                        <div class="text-xs text-ink-muted mt-1">{{ $q->start_date->format('d.m.Y') }} — {{ $q->end_date->format('d.m.Y') }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <!-- Classes/Groups & Rooms Occupancy -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">Sinflar va Chuqurlashtirilgan Guruhlar</h2>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Sinflar jadvali">
                <table class="ps-table ps-table-stack">
                    <thead><tr><th>Sinf / Guruh</th><th>Yo'nalish</th><th>Filial</th><th>Rahbar / Xona</th><th>O'quvchilar</th></tr></thead>
                    <tbody>
                        @foreach($classes as $c)
                            <tr>
                                <th>{{ $c->name }}</th>
                                <td data-label="Yo'nalish">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-indigoBrand-soft text-indigoBrand-dark">{{ str_replace('_', ' ', $c->type) }}</span>
                                </td>
                                <td data-label="Filial">{{ $c->branch?->name }}</td>
                                <td data-label="Rahbar" class="text-xs">{{ $c->homeroomTeacher?->name ?? '—' }}<div class="text-ink-muted">{{ $c->room?->name }}</div></td>
                                <td data-label="O'quvchilar" class="font-bold">{{ $c->students_count }} / {{ $c->max_students }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">Xonalar sig'imi va bandligi</h2>
            <div class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
                @foreach($rooms as $r)
                    <div class="p-3 rounded-xl bg-canvas border border-line flex justify-between items-center gap-2">
                        <div>
                            <div class="text-sm font-bold text-ink">{{ $r->name }}</div>
                            <div class="text-xs text-ink-muted">{{ $r->branch?->name }} · {{ $r->building }} · {{ $r->capacity }} o'rin</div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-white border border-line">{{ $r->schedule_slots_count }} dars/hafta</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Students Roster -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">O'quvchilar ro'yxati ({{ $students->count() }} nafar)</h2>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="O'quvchilar ro'yxati">
            <table class="ps-table ps-table-stack">
                <thead><tr><th>F.I.Sh & ID</th><th>Filial / Sinf</th><th>Ota-ona</th><th>Shartnoma / Chegirma</th><th>ScholarCoins</th><th>Turniket</th></tr></thead>
                <tbody>
                    @foreach($students as $st)
                        <tr>
                            <th>
                                <div>{{ $st->full_name }}</div>
                                <div class="text-[11px] font-mono text-ink-muted font-normal">{{ $st->student_code }}</div>
                            </th>
                            <td data-label="Sinf">{{ $st->branch?->name }} · <strong>{{ $st->schoolClass?->name }}</strong></td>
                            <td data-label="Ota-ona" class="text-xs">{{ $st->parent_name }}<div class="text-ink-muted">{{ $st->parent_phone }}</div></td>
                            <td data-label="Shartnoma" class="text-xs">
                                <div class="font-bold">{{ number_format($st->monthly_tuition, 0, '.', ' ') }} so'm</div>
                                @if($st->discount_percent > 0)
                                    <span class="text-emeraldTone font-bold">-{{ $st->discount_percent }}% ({{ $st->discount_reason }})</span>
                                @endif
                            </td>
                            <td data-label="Coins" class="font-extrabold text-indigoBrand">{{ $st->scholar_coins }} SC</td>
                            <td data-label="Turniket">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $st->turniket_status === 'in' ? 'bg-emerald-50 text-emeraldTone' : 'bg-canvas text-ink-muted' }}">
                                    {{ $st->turniket_status === 'in' ? '🟢 Maktabda' : '⚪ Chiqqan' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Native <dialog> Modals -->
<dialog id="dlg-branch" closedby="any" aria-labelledby="dlg-branch-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-branch-h" class="text-base font-extrabold">Yangi filial qo'shish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.branches.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Filial nomi *</label><input name="name" required autofocus class="ps-input mt-1" placeholder="Sergeli filiali"></div>
            <div><label class="text-xs font-bold">Kodi *</label><input name="code" required class="ps-input mt-1" placeholder="SRG-04"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Shahar *</label><input name="city" required value="Toshkent" class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Direktor</label><input name="director_name" class="ps-input mt-1" placeholder="F.I.Sh"></div>
        </div>
        <div><label class="text-xs font-bold">Manzil *</label><input name="address" required class="ps-input mt-1" placeholder="Ko'cha, bino raqami"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Sig'im *</label><input name="capacity" type="number" required value="450" class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Oylik to'lov (so'm) *</label><input name="monthly_fee_default" type="number" required value="2600000" class="ps-input mt-1"></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Saqlash</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-class" closedby="any" aria-labelledby="dlg-class-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-class-h" class="text-base font-extrabold">Yangi sinf yoki chuqurlashtirilgan guruh</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.classes.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Filial *</label><select name="branch_id" class="ps-input mt-1">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
            <div><label class="text-xs font-bold">Nomi *</label><input name="name" required autofocus class="ps-input mt-1" placeholder="10-A / IELTS Pro"></div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="text-xs font-bold">Sinf darajasi</label><input name="grade_level" type="number" min="1" max="11" value="10" required class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Yo'nalish</label><select name="type" class="ps-input mt-1"><option value="regular">Umumiy</option><option value="intensive_math">Chuqur Matematika</option><option value="intensive_english">Chuqur Ingliz tili</option><option value="stem">STEM / IT</option></select></div>
            <div><label class="text-xs font-bold">Max o'quvchi</label><input name="max_students" type="number" value="24" required class="ps-input mt-1"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Sinf rahbari</label><select name="homeroom_teacher_id" class="ps-input mt-1">@foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></div>
            <div><label class="text-xs font-bold">Asosiy xona</label><select name="room_id" class="ps-input mt-1">@foreach($rooms as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Yaratish</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-room" closedby="any" aria-labelledby="dlg-room-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-room-h" class="text-base font-extrabold">Yangi xona qo'shish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.rooms.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div><label class="text-xs font-bold">Filial *</label><select name="branch_id" class="ps-input mt-1">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Xona nomi *</label><input name="name" required autofocus class="ps-input mt-1" placeholder="305-xona (AI Lab)"></div>
            <div><label class="text-xs font-bold">Korpus</label><input name="building" required value="A blok" class="ps-input mt-1"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Sig'im *</label><input name="capacity" type="number" required value="26" class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Turi</label><select name="type" class="ps-input mt-1"><option value="smart">Smart Xona</option><option value="lab">Laboratoriya</option><option value="regular">Oddiy</option><option value="gym">Sport zali</option></select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Saqlash</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-student" closedby="any" aria-labelledby="dlg-student-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-student-h" class="text-base font-extrabold">Yangi o'quvchi qabul qilish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.students.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div><label class="text-xs font-bold">O'quvchi F.I.Sh *</label><input name="full_name" required autofocus class="ps-input mt-1" placeholder="Aliyev Jasurbek"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Filial *</label><select name="branch_id" class="ps-input mt-1">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
            <div><label class="text-xs font-bold">Sinf *</label><select name="school_class_id" class="ps-input mt-1">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }} ({{ $c->branch?->name }})</option>@endforeach</select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Ota-ona F.I.Sh *</label><input name="parent_name" required class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Ota-ona telefoni *</label><input name="parent_phone" required class="ps-input mt-1" placeholder="+998 90 ..."></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Oylik shartnoma (so'm) *</label><input name="monthly_tuition" type="number" required value="2800000" class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Chegirma (%)</label><input name="discount_percent" type="number" min="0" max="100" value="0" class="ps-input mt-1"></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Ro'yxatga olish</button>
        </div>
    </form>
</dialog>
@endsection
