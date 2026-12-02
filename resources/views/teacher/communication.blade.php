@extends('layouts.prime')
@section('title', 'Xulq-atvor, Booking va Ichki Chat — Prime Scholar')
@section('page_title', 'Xulq-atvor Teglari, Ota-ona Qabul Soatlari (Booking) & Ichki Chat')
@section('page_subtitle', '#lider / #yordamchi / #intizom_buzildi teglari, online/offline suhbat vaqtlari va metodbirlashma xabarlari')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Behavior Tracker -->
        <div class="ps-card p-5 space-y-4">
            <h2 class="text-base font-extrabold text-ink">🏷️ Xulq-atvor va Faollik trekeri</h2>
            <form method="POST" action="{{ route('teacher.behavior.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold">O'quvchi</label>
                        <select name="student_id" class="ps-input mt-1 text-xs">
                            @foreach($students as $st)
                                <option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->schoolClass?->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold">Teg & Turi</label>
                        <select name="tag" class="ps-input mt-1 text-xs font-bold" onchange="this.form.polarity.value = this.value === '#intizom_buzildi' ? 'warning' : 'positive'">
                            <option value="#lider">#lider (+15 SC)</option>
                            <option value="#yordamchi">#yordamchi (+15 SC)</option>
                            <option value="#faol_ishtirok">#faol_ishtirok (+15 SC)</option>
                            <option value="#intizom_buzildi">#intizom_buzildi (-5 SC)</option>
                        </select>
                        <input type="hidden" name="polarity" value="positive">
                    </div>
                </div>
                <input name="note" placeholder="Qisqa izoh (AI Smart Reportga kiradi)..." class="ps-input text-xs">
                <button type="submit" class="ps-btn-primary px-4 py-2 text-xs">Teg qo'yish</button>
            </form>

            <div class="space-y-2 pt-2 border-t border-line max-h-[260px] overflow-y-auto">
                @foreach($tags as $t)
                    <div class="p-3 rounded-xl bg-canvas border border-line flex justify-between items-center gap-2 text-xs">
                        <div>
                            <span class="font-extrabold {{ $t->polarity === 'positive' ? 'text-emeraldTone' : 'text-amberTone' }}">{{ $t->tag }}</span>
                            · <strong>{{ $t->student?->full_name }}</strong>
                            <div class="text-ink-muted">{{ $t->note }}</div>
                        </div>
                        <span class="font-extrabold {{ $t->coins_delta >= 0 ? 'text-emeraldTone' : 'text-red-600' }}">{{ $t->coins_delta >= 0 ? '+' : '' }}{{ $t->coins_delta }} SC</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Parent Consultation Booking Slots -->
        <div class="ps-card p-5 space-y-4">
            <h2 class="text-base font-extrabold text-ink">📅 Qabul soatlari (Parent Booking)</h2>
            <form method="POST" action="{{ route('teacher.booking.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-3 gap-2.5">
                    <div><label class="text-xs font-bold">Sana</label><input name="date" type="date" value="{{ today()->addDays(2)->format('Y-m-d') }}" required class="ps-input mt-1 text-xs"></div>
                    <div><label class="text-xs font-bold">Boshlanish</label><input name="start_time" type="time" value="15:00" required class="ps-input mt-1 text-xs"></div>
                    <div><label class="text-xs font-bold">Tugash</label><input name="end_time" type="time" value="15:30" required class="ps-input mt-1 text-xs"></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <select name="mode" class="ps-input text-xs font-bold">
                        <option value="online">Online (Video suhbat)</option>
                        <option value="offline">Offline (Maktabda)</option>
                    </select>
                    <button type="submit" class="ps-btn-primary text-xs py-2">+ Bo'sh vaqt ochish</button>
                </div>
            </form>

            <div class="space-y-2 pt-2 border-t border-line max-h-[260px] overflow-y-auto">
                @foreach($bookings as $bk)
                    <div class="p-3 rounded-xl bg-canvas border border-line text-xs flex justify-between items-center gap-2">
                        <div>
                            <div class="font-bold text-ink">{{ $bk->date?->format('d.m.Y') }} · {{ $bk->start_time }}–{{ $bk->end_time }} ({{ strtoupper($bk->mode) }})</div>
                            <div class="text-ink-muted">{{ $bk->teacher?->name }} @if($bk->student) · O'quvchi: {{ $bk->student->full_name }} ({{ $bk->topic }}) @endif</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-bold {{ $bk->status === 'booked' ? 'bg-indigoBrand-soft text-indigoBrand-dark' : 'bg-emerald-50 text-emeraldTone' }}">
                            {{ $bk->status === 'booked' ? 'Band' : 'Bo\'sh' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Internal Chat & Management Announcements -->
    <div class="ps-card p-5 space-y-4">
        <h2 class="text-base font-extrabold text-ink">💬 Ichki Chat (Metodbirlashma) va Rahbariyat Buyruqlari</h2>
        <form method="POST" action="{{ route('teacher.chat.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            @csrf
            <select name="channel" class="md:col-span-3 ps-input text-xs font-bold">
                <option value="metodbirlashma">Metodbirlashma guruhi</option>
                <option value="management">Rahbariyat buyruqlari</option>
                <option value="announcements">Umumiy e'lonlar</option>
            </select>
            <input name="title" placeholder="Mavzu (ixtiyoriy)" class="md:col-span-3 ps-input text-xs">
            <input name="body" required placeholder="Xabar matnini yozing..." class="md:col-span-4 ps-input text-xs">
            <button type="submit" class="md:col-span-2 ps-btn-primary text-xs py-2.5">Yuborish</button>
        </form>

        <div class="space-y-2.5">
            @foreach($messages as $m)
                <div class="p-4 rounded-2xl border {{ $m->is_urgent ? 'border-amber-300 bg-amber-50/40' : 'border-line bg-canvas' }}">
                    <div class="flex flex-wrap justify-between items-center gap-2 text-xs mb-1">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-ink">{{ $m->sender?->name }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-white border border-line text-[11px] font-bold text-indigoBrand">{{ $m->channel }}</span>
                        </div>
                        <span class="text-ink-muted">{{ $m->created_at?->diffForHumans() }}</span>
                    </div>
                    @if($m->title)<div class="text-sm font-extrabold text-ink mb-0.5">{{ $m->title }}</div>@endif
                    <p class="text-xs text-ink-muted leading-relaxed">{{ $m->body }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
