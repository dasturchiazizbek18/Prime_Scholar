@extends('layouts.prime')
@section('title', 'Oshxona va Transport nazorati — Prime Scholar')
@section('page_title', 'Oshxona va Maktab Transporti (Avtobus) Nazorati')
@section('page_subtitle', 'Maktab avtobusiga chiqish/tushish GPS-Telegram hisobotlari, haftalik menyu va ovqatlanish nazorati')

@section('content')
<div class="space-y-6">
    <!-- Quick Log Forms -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">🚌 Avtobusga chiqish / tushishni qayd etish</h2>
            <form method="POST" action="{{ route('admin.logistics.bus') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold">Marshrut</label>
                        <select name="bus_route_id" class="ps-input mt-1 text-xs">
                            @foreach($busRoutes as $br)
                                <option value="{{ $br->id }}">{{ $br->name }} ({{ $br->plate_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold">O'quvchi</label>
                        <select name="student_id" class="ps-input mt-1 text-xs">
                            @foreach($students as $st)
                                <option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->schoolClass?->name }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold">Holat</label>
                        <select name="action" class="ps-input mt-1 text-xs">
                            <option value="boarded">Avtobusga chiqdi</option>
                            <option value="alighted">Avtobusdan tushdi</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold">Bekat nomi *</label>
                        <input name="stop_name" required value="Novza bekati" class="ps-input mt-1 text-xs">
                    </div>
                </div>
                <button type="submit" class="ps-btn-primary px-4 py-2.5 text-xs">Qayd etish & Ota-onaga Telegram yuborish</button>
            </form>
        </div>

        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">🍽️ Oshxonada ovqatlanishni belgilash</h2>
            <form method="POST" action="{{ route('admin.logistics.canteen') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold">O'quvchi</label>
                        <select name="student_id" class="ps-input mt-1 text-xs">
                            @foreach($students as $st)
                                <option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->schoolClass?->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold">Ovqat vaqti</label>
                        <select name="meal_type" class="ps-input mt-1 text-xs">
                            <option value="breakfast">Nonushta</option>
                            <option value="lunch" selected>Tushlik</option>
                            <option value="snack">Tolma-choy (Poldnik)</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="ps-btn-primary px-4 py-2.5 text-xs">Ovqatlanishni saqlash</button>
            </form>

            <div class="mt-4 pt-3 border-t border-line">
                <div class="text-xs font-bold text-ink-muted mb-2">Bugungi oshxona hisoboti (oxirgi yozuvlar)</div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($canteenLogs->take(6) as $cl)
                        <span class="text-[11px] bg-canvas border border-line px-2.5 py-1 rounded-full font-semibold">
                            {{ $cl->student?->full_name }} · <strong>{{ $cl->meal_type }}</strong> ({{ $cl->served_at?->format('H:i') }})
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Bus Routes & Recent Boarding Logs -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">Maktab avtobuslari va harakat jurnali</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            @foreach($busRoutes as $br)
                <div class="p-3.5 rounded-2xl bg-canvas border border-line text-xs space-y-1">
                    <div class="font-extrabold text-sm text-ink">{{ $br->name }}</div>
                    <div class="text-indigoBrand font-bold">{{ $br->plate_number }} · Jo'nash: {{ $br->departure_time }}</div>
                    <div class="text-ink-muted">Haydovchi: {{ $br->driver_name }} ({{ $br->driver_phone }})</div>
                    <div class="text-ink-muted">O'quvchilar: <strong>{{ $br->students->count() }} nafar</strong></div>
                </div>
            @endforeach
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Avtobus harakati">
            <table class="ps-table ps-table-stack">
                <thead><tr><th>O'quvchi</th><th>Marshrut</th><th>Holat</th><th>Bekat</th><th>Vaqt</th></tr></thead>
                <tbody>
                    @foreach($busLogs as $bl)
                        <tr>
                            <th>{{ $bl->student?->full_name }}</th>
                            <td data-label="Marshrut" class="text-xs">{{ $bl->busRoute?->name }}</td>
                            <td data-label="Holat">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $bl->action === 'boarded' ? 'bg-indigoBrand-soft text-indigoBrand-dark' : 'bg-emerald-50 text-emeraldTone' }}">
                                    {{ $bl->action === 'boarded' ? '🚌 Chiqdi' : '🏫 Tushdi' }}
                                </span>
                            </td>
                            <td data-label="Bekat">{{ $bl->stop_name }}</td>
                            <td data-label="Vaqt" class="font-bold">{{ $bl->logged_at?->format('d.m H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Weekly Canteen Menu Editor -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">Oshxona haftalik menyusi (Dushanba — Shanba)</h2>
        @php $dayNames = [1=>'Dushanba',2=>'Seshanba',3=>'Chorshanba',4=>'Payshanba',5=>'Juma',6=>'Shanba']; @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($menus as $m)
                <form method="POST" action="{{ route('admin.logistics.menu', $m) }}" class="p-4 rounded-2xl bg-canvas border border-line space-y-2.5">
                    @csrf
                    <div class="flex justify-between items-center">
                        <span class="font-extrabold text-sm text-indigoBrand">{{ $dayNames[$m->day_of_week] ?? $m->day_of_week }}</span>
                        <span class="text-xs font-bold text-ink-muted">{{ $m->calories }} kkal</span>
                    </div>
                    <div><label class="text-[11px] font-bold text-ink-muted">Nonushta</label><input name="breakfast" value="{{ $m->breakfast }}" class="ps-input text-xs py-1.5 mt-0.5"></div>
                    <div><label class="text-[11px] font-bold text-ink-muted">Tushlik</label><input name="lunch" value="{{ $m->lunch }}" class="ps-input text-xs py-1.5 mt-0.5"></div>
                    <div><label class="text-[11px] font-bold text-ink-muted">Poldnik</label><input name="snack" value="{{ $m->snack }}" class="ps-input text-xs py-1.5 mt-0.5"></div>
                    <input type="hidden" name="calories" value="{{ $m->calories }}">
                    <button type="submit" class="ps-btn-secondary w-full py-1.5 text-xs">Saqlash</button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
