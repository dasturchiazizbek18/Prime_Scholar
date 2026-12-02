@extends('layouts.prime')
@section('title', 'Tezkor Baholash va Rubrikalar — Prime Scholar')
@section('page_title', 'Tezkor Baholash: 5 / 100 / Harfli / Rubrika Tizimi')
@section('page_subtitle', 'Har bir qo\'yilgan va o\'chirilgan baho 100% Audit Logga yoziladi; yuqori baholar avtomatik ScholarCoins beradi')

@section('content')
<div class="space-y-6" x-data="{ scale: '5_point' }">
    <!-- Filter Bar -->
    <div class="ps-card p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2.5">
            <select name="class_id" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-xs font-bold">
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected((string)$classId === (string)$c->id)>{{ $c->name }} ({{ $c->branch?->name }})</option>
                @endforeach
            </select>
            <select name="subject_id" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-xs font-bold">
                @foreach($subjects as $s)
                    <option value="{{ $s->id }}" @selected((string)$subjectId === (string)$s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </form>
        <div class="text-xs font-bold text-emeraldTone bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full">
            🪙 85+ ball = Avtomatik +15/25 ScholarCoins
        </div>
    </div>

    <!-- Quick Grading Form -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-4">Yangi baho qo'yish</h2>
        <form method="POST" action="{{ route('teacher.gradebook.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="subject_id" value="{{ $subjectId }}">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3.5">
                <div>
                    <label class="text-xs font-bold">O'quvchi *</label>
                    <select name="student_id" required class="ps-input mt-1 text-xs">
                        @foreach($students as $st)
                            <option value="{{ $st->id }}">{{ $st->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold">Mavzu / Nazorat nomi *</label>
                    <input name="topic" required placeholder="Kvadrat tenglamalar" class="ps-input mt-1 text-xs">
                </div>
                <div>
                    <label class="text-xs font-bold">Baholash tizimi *</label>
                    <select name="scale_type" x-model="scale" class="ps-input mt-1 text-xs font-bold">
                        <option value="5_point">5 ballik tizim (1–5)</option>
                        <option value="100_point">100 ballik tizim (0–100)</option>
                        <option value="letter">Harfli tizim (A+, A, B, C...)</option>
                        <option value="rubric">Mezonlar (Rubrika 4×25)</option>
                    </select>
                </div>
                <div x-show="scale !== 'rubric'">
                    <label class="text-xs font-bold">Baho qiymati *</label>
                    <input name="score_input" class="ps-input mt-1 text-xs font-extrabold"
                           :placeholder="scale === '5_point' ? '5' : (scale === 'letter' ? 'A+' : '94')">
                </div>
            </div>

            <!-- Rubric Sliders when scale === rubric -->
            <div x-show="scale === 'rubric'" class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 rounded-2xl bg-canvas border border-line">
                <div><label class="text-xs font-bold">Bilim (max 25)</label><input type="number" name="rubric_knowledge" min="0" max="25" value="23" class="ps-input mt-1 text-xs"></div>
                <div><label class="text-xs font-bold">Amaliyot (max 25)</label><input type="number" name="rubric_practice" min="0" max="25" value="22" class="ps-input mt-1 text-xs"></div>
                <div><label class="text-xs font-bold">Faollik (max 25)</label><input type="number" name="rubric_activity" min="0" max="25" value="24" class="ps-input mt-1 text-xs"></div>
                <div><label class="text-xs font-bold">Taqdimot (max 25)</label><input type="number" name="rubric_presentation" min="0" max="25" value="21" class="ps-input mt-1 text-xs"></div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <input name="comment" placeholder="O'qituvchi izohi (Ota-ona jonli kundaligida ko'rinadi)..." class="ps-input flex-1 min-w-[220px] text-xs">
                <button type="submit" class="ps-btn-primary px-6 py-2.5 text-xs">Bahoni saqlash</button>
            </div>
        </form>
    </div>

    <!-- Recent Grades Table -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">Elektron Jurnal yozuvlari</h2>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Baholar jurnali">
            <table class="ps-table ps-table-stack">
                <thead><tr><th>O'quvchi</th><th>Fan & Mavzu</th><th>Tizim</th><th>Baho</th><th>Izoh / Rubrika</th><th>Sana</th><th></th></tr></thead>
                <tbody>
                    @foreach($grades as $g)
                        <tr>
                            <th>{{ $g->student?->full_name }}</th>
                            <td data-label="Mavzu" class="text-xs"><strong>{{ $g->subject?->name }}</strong><div class="text-ink-muted">{{ $g->topic }}</div></td>
                            <td data-label="Tizim"><span class="text-[11px] font-bold bg-canvas border border-line px-2 py-0.5 rounded-full">{{ $g->scale_type }}</span></td>
                            <td data-label="Baho">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-extrabold {{ $g->score_numeric >= 85 ? 'bg-emerald-50 text-emeraldTone' : ($g->score_numeric >= 70 ? 'bg-indigoBrand-soft text-indigoBrand-dark' : 'bg-amber-50 text-amberTone') }}">
                                    {{ $g->score_display }} ({{ round($g->score_numeric) }}%)
                                </span>
                            </td>
                            <td data-label="Izoh" class="text-xs text-ink-muted max-w-[260px]">
                                {{ $g->comment ?: '—' }}
                                @if(!empty($g->rubric_json))
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($g->rubric_json as $rk => $rv)
                                            <span class="text-[10px] bg-white border border-line px-1.5 py-0.5 rounded">{{ $rk }}: {{ $rv }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td data-label="Sana" class="text-xs text-ink-muted whitespace-nowrap">{{ $g->graded_at?->format('d.m H:i') }}</td>
                            <td data-label="Amal">
                                <form method="POST" action="{{ route('teacher.gradebook.delete', $g) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-600 hover:underline">O'chirish</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
