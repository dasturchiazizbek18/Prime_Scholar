@extends('layouts.prime')
@section('title', '1-Click Davomat (Oflayn rejim bilan) — Prime Scholar')
@section('page_title', 'O\'qituvchi: 1-Click Davomat va Sababli Holatlar')
@section('page_subtitle', 'Keldi, Kelmadi, Kechikdi, Kasal (tibbiy hujjat rasmi bilan) — internet o\'chsa ham Oflayn rejimda ishlaydi!')

@section('content')
<div class="space-y-6" x-data="{ offlineNotice: '' }" @ps-offline-synced.window="offlineNotice = $event.detail.synced + ' ta oflayn davomat bazaga sinxronlandi!'; setTimeout(() => location.reload(), 1200)">

    <template x-if="offlineNotice">
        <div class="px-4 py-3 rounded-2xl bg-indigoBrand-soft border border-indigoBrand/30 text-indigoBrand-dark text-sm font-bold" x-text="offlineNotice"></div>
    </template>

    <!-- Class & Date Picker + Offline Test Switch -->
    <div class="ps-card p-5 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="class_id" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-xs font-bold">
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected((string)$classId === (string)$c->id)>{{ $c->name }} ({{ $c->branch?->name }})</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-xs font-bold">
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.PrimeOffline.toggleSimulatedOffline()" class="ps-btn-secondary px-3.5 py-2 text-xs">
                📶 Oflayn rejimni sinab ko'rish
            </button>
            <button type="button" onclick="window.PrimeOffline.syncNow()" class="ps-btn-primary px-3.5 py-2 text-xs">
                ↻ Navbatni sinxronlash
            </button>
        </div>
    </div>

    <!-- 1-Click Student Attendance Rows -->
    <div class="ps-card p-5 space-y-3">
        <div class="flex justify-between items-center">
            <h2 class="text-base font-extrabold text-ink">Sinf o'quvchilari ({{ $students->count() }} nafar) · {{ $date }}</h2>
            <span class="text-xs text-ink-muted font-semibold">1 bosishda saqlanadi</span>
        </div>

        <div class="divide-y divide-[#EEF0F8]">
            @foreach($students as $st)
                @php $rec = $records[$st->id] ?? null; $curStatus = $rec?->status ?? 'none'; @endphp
                <div class="py-3.5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-extrabold text-ink">{{ $st->full_name }}</span>
                            @if($rec?->synced_from_offline)
                                <span class="text-[10px] font-bold bg-indigoBrand-soft text-indigoBrand-dark px-2 py-0.5 rounded-full">Oflayndan sinxron</span>
                            @endif
                        </div>
                        <div class="text-xs text-ink-muted">
                            {{ $st->student_code }} · Turniket: {{ $st->turniket_status === 'in' ? '🟢 Maktabda' : '⚪ Chiqqan' }}
                            @if($rec?->reason) · <span class="text-amberTone font-semibold">{{ $rec->reason }}</span> @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @foreach([
                            ['key' => 'present', 'label' => '✓ Keldi', 'active' => 'bg-emeraldTone text-white border-emeraldTone'],
                            ['key' => 'late', 'label' => '⏱ Kechikdi', 'active' => 'bg-amber-500 text-white border-amber-500'],
                            ['key' => 'absent', 'label' => '✕ Kelmadi', 'active' => 'bg-red-600 text-white border-red-600'],
                            ['key' => 'sick', 'label' => '🏥 Kasal', 'active' => 'bg-indigoBrand text-white border-indigoBrand'],
                        ] as $btn)
                            <form method="POST" action="{{ route('teacher.attendance.save') }}"
                                  onsubmit="return handleOfflineAttendance(event, {{ $st->id }}, '{{ $date }}', '{{ $btn['key'] }}', '{{ addslashes($st->full_name) }}')">
                                @csrf
                                <input type="hidden" name="student_id" value="{{ $st->id }}">
                                <input type="hidden" name="date" value="{{ $date }}">
                                <input type="hidden" name="status" value="{{ $btn['key'] }}">
                                <button type="submit"
                                        class="px-3 py-2 rounded-xl text-xs font-bold border transition min-h-[38px] {{ $curStatus === $btn['key'] ? $btn['active'] : 'bg-canvas text-ink border-line hover:border-indigoBrand/50' }}">
                                    {{ $btn['label'] }}
                                </button>
                            </form>
                        @endforeach

                        <!-- Sick / Excused Medical Proof Upload Trigger -->
                        <button type="button" onclick="openSickDialog({{ $st->id }}, '{{ addslashes($st->full_name) }}')"
                                class="px-2.5 py-2 rounded-xl text-xs font-bold bg-white border border-line text-indigoBrand hover:bg-indigoBrand-soft transition">
                            📎 Hujjat
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Excused/Sick Medical Proof Dialog -->
<dialog id="dlg-sick" closedby="any" aria-labelledby="dlg-sick-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-sick-h" class="text-base font-extrabold">Sababli / Kasallik hujjati ilova qilish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('teacher.attendance.save') }}" enctype="multipart/form-data" class="p-6 space-y-3.5">
        @csrf
        <input type="hidden" name="student_id" id="sick-student-id">
        <input type="hidden" name="date" value="{{ $date }}">
        <input type="hidden" name="status" value="sick">
        <div class="text-sm font-bold text-indigoBrand" id="sick-student-name"></div>
        <div>
            <label class="text-xs font-bold">Sabab / Izoh *</label>
            <input name="reason" required placeholder="Tibbiy ma'lumotnoma #42 (3 kun)" class="ps-input mt-1">
        </div>
        <div>
            <label class="text-xs font-bold">Hujjat rasmi (JPG/PNG/PDF)</label>
            <input name="proof" type="file" accept="image/*,.pdf" class="ps-input mt-1 text-xs">
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Saqlash</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
function openSickDialog(id, name) {
    document.getElementById('sick-student-id').value = id;
    document.getElementById('sick-student-name').textContent = "O'quvchi: " + name;
    document.getElementById('dlg-sick').showModal();
}

function handleOfflineAttendance(event, studentId, date, status, name) {
    if (window.PrimeOffline && window.PrimeOffline.isOffline()) {
        event.preventDefault();
        const cnt = window.PrimeOffline.enqueue({ type: 'attendance', student_id: studentId, date, status });
        alert(`Oflayn rejim! ${name} (${status}) lokal navbatga saqlandi (${cnt} ta). Internet yonganda bazaga avtomatik yoziladi.`);
        return false;
    }
    return true;
}
</script>
@endpush
@endsection
