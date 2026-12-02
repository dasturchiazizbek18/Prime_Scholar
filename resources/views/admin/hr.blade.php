@extends('layouts.prime')
@section('title', 'HR va O\'qituvchilar KPI — Prime Scholar')
@section('page_title', 'HR, FaceID / QR Nazorat va Avtomatik KPI Bonuslar')
@section('page_subtitle', 'Xodimlarning kelib-ketishi, davomat intizomi, o\'quvchi natijasi va ota-ona bahosiga qarab oylik bonus hisoblash')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Jami xodimlar</div>
            <div class="text-2xl font-extrabold mt-1">{{ $staff->count() }} nafar</div>
            <div class="text-xs font-bold text-indigoBrand mt-1">FaceID & QR turniket ulangan</div>
        </div>
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">O'rtacha KPI ko'rsatkichi</div>
            <div class="text-2xl font-extrabold text-emeraldTone mt-1">{{ $avgKpi }}%</div>
            <div class="text-xs text-ink-muted mt-1">30% Davomat · 40% Natija · 30% Ota-ona</div>
        </div>
        <div class="ps-card p-5 flex flex-col justify-between">
            <div>
                <div class="text-xs font-semibold text-ink-muted">Oylik ish haqi + KPI fond</div>
                <div class="text-2xl font-extrabold mt-1">{{ number_format($totalPayroll / 1000000, 1, '.', ' ') }} mln</div>
            </div>
            <form method="POST" action="{{ route('admin.hr.recalculate') }}" class="mt-2">
                @csrf
                <button type="submit" class="ps-btn-primary w-full py-2 text-xs">⚡ KPI va Bonuslarni qayta hisoblash</button>
            </form>
        </div>
    </div>

    <!-- Staff Table with 1-Click FaceID / QR Check-in -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">O'qituvchi va Xodimlar KPI Reytingi</h2>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="HR KPI jadvali">
            <table class="ps-table ps-table-stack">
                <thead>
                    <tr><th>Xodim / Fan</th><th>QR Token</th><th>Bugungi keldi-ketdi</th><th>KPI Ball</th><th>Oylik + Bonus</th><th>FaceID / QR</th></tr>
                </thead>
                <tbody>
                    @foreach($staff as $u)
                        @php $todayCheck = $u->checkins->first(); @endphp
                        <tr>
                            <th>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-full text-white text-xs font-extrabold flex items-center justify-center shrink-0" style="background: {{ $u->avatar_color ?? '#3B3FD9' }}">{{ mb_strtoupper(mb_substr($u->name, 0, 2)) }}</span>
                                    <div>
                                        <div>{{ $u->name }}</div>
                                        <div class="text-[11px] font-normal text-ink-muted">{{ $u->subject_specialty ?: ucfirst($u->role) }} · {{ $u->branch?->name }}</div>
                                    </div>
                                </div>
                            </th>
                            <td data-label="QR"><code class="text-xs bg-canvas px-2 py-1 rounded-lg border border-line">{{ $u->qr_token }}</code></td>
                            <td data-label="Keldi-ketdi" class="text-xs">
                                @if($todayCheck)
                                    <div class="font-bold {{ $todayCheck->status === 'late' ? 'text-amberTone' : 'text-emeraldTone' }}">
                                        Kirish: {{ $todayCheck->check_in_at?->format('H:i') }} ({{ strtoupper($todayCheck->method) }})
                                    </div>
                                    @if($todayCheck->check_out_at)
                                        <div class="text-ink-muted">Chiqish: {{ $todayCheck->check_out_at->format('H:i') }}</div>
                                    @endif
                                @else
                                    <span class="text-ink-muted">Qayd etilmagan</span>
                                @endif
                            </td>
                            <td data-label="KPI">
                                <div class="font-extrabold text-indigoBrand">{{ $u->kpi_score }}%</div>
                                <div class="w-20 h-1.5 bg-indigoBrand-soft rounded-full mt-1 overflow-hidden">
                                    <div class="h-full bg-indigoBrand rounded-full" style="width: {{ min(100, $u->kpi_score) }}%"></div>
                                </div>
                            </td>
                            <td data-label="Maosh" class="text-xs">
                                <div class="font-bold">{{ number_format($u->base_salary, 0, '.', ' ') }} so'm</div>
                                <div class="text-emeraldTone font-extrabold">+{{ number_format($u->bonus_amount, 0, '.', ' ') }} bonus</div>
                            </td>
                            <td data-label="Nazorat">
                                <div class="flex gap-1.5">
                                    <form method="POST" action="{{ route('admin.hr.checkin') }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $u->id }}">
                                        <input type="hidden" name="method" value="face_id">
                                        <input type="hidden" name="type" value="in">
                                        <button type="submit" class="bg-emerald-50 text-emeraldTone border border-emerald-200 text-[11px] font-bold px-2.5 py-1.5 rounded-lg hover:bg-emeraldTone hover:text-white transition">FaceID Keldi</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.hr.checkin') }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $u->id }}">
                                        <input type="hidden" name="method" value="qr_code">
                                        <input type="hidden" name="type" value="out">
                                        <button type="submit" class="bg-canvas text-ink border border-line text-[11px] font-bold px-2.5 py-1.5 rounded-lg hover:border-indigoBrand transition">QR Ketdi</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
