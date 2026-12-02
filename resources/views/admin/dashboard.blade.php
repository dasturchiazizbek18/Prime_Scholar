@extends('layouts.prime')
@section('title', 'Direktor paneli — Prime Scholar Enterprise')
@section('page_title', 'Direktor paneli · Barcha filiallar')
@section('page_subtitle', 'Real vaqtli moliya, davomat, KPI va xavfsizlik nazorat markazi')

@section('content')
<div class="space-y-6">
    <!-- Mobile-First Indigo Hero Summary Card (Matches D2-Mobile on small screens!) -->
    <div class="lg:hidden bg-indigoBrand text-white rounded-[24px] p-5 shadow-indigo-card">
        <div class="flex justify-between items-center text-xs text-[#E4E5FF]">
            <span>Dekabr · to'lovlar</span>
            <span class="bg-white/15 px-2.5 py-1 rounded-full font-bold text-white">{{ $paidPct }}%</span>
        </div>
        <div class="text-3xl font-extrabold mt-1">{{ number_format($totalPaid / 1000000, 1, '.', ' ') }} mln <span class="text-base font-semibold">so'm</span></div>
        <div class="h-2 rounded-full bg-white/25 mt-3 overflow-hidden">
            <div class="h-full bg-white rounded-full" style="width: {{ $paidPct }}%"></div>
        </div>
        <div class="flex justify-between text-xs text-[#E4E5FF] mt-2">
            <span>{{ $totalStudents }} o'quvchi · {{ $attPct }}% davomat</span>
            <span>Qarz: {{ number_format($debtSum / 1000000, 1, '.', ' ') }} mln</span>
        </div>
    </div>

    <!-- Desktop/Tablet 4 KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Jami o'quvchilar</div>
            <div class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">{{ number_format($totalStudents, 0, '.', ' ') }}</div>
            <div class="text-xs font-bold text-emeraldTone mt-1.5">{{ $branches->count() }} ta faol filial</div>
        </div>
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Dekabr to'lovlari</div>
            <div class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">{{ $paidPct }}%</div>
            <div class="text-xs font-bold text-emeraldTone mt-1.5">{{ number_format($totalPaid / 1000000, 1, '.', ' ') }} mln yig'ildi</div>
        </div>
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Qarzdorlik</div>
            <div class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">{{ number_format($debtSum / 1000000, 1, '.', ' ') }} mln</div>
            <div class="text-xs font-bold text-amberTone mt-1.5">{{ $debtors->count() }} ta faol qarzdor</div>
        </div>
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Davomat & O'qituvchi KPI</div>
            <div class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">{{ $attPct }}%</div>
            <div class="text-xs font-bold text-indigoBrand-dark mt-1.5">KPI: {{ $avgKpi }}% · {{ $openSubs }} ochiq zamena</div>
        </div>
    </div>

    <!-- Monthly Revenue Chart + Branch Performance + Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 ps-card p-5">
            <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                <div>
                    <h2 class="text-base font-extrabold text-ink">Oylik tushumlar dinamikasi (mln so'm)</h2>
                    <p class="text-xs text-ink-muted">Iyul — Dekabr 2026 · Payme, Click, Uzum va bank o'tkazmalari</p>
                </div>
                <a href="{{ route('admin.billing') }}" class="text-xs font-bold text-indigoBrand hover:underline">Batafsil Billing →</a>
            </div>
            <svg viewBox="0 0 360 175" class="w-full h-[185px]" role="img" aria-label="Oylik tushumlar grafigi">
                <line x1="8" y1="150" x2="352" y2="150" stroke="#E3E5F2"></line>
                @foreach($monthlyChart as $i => $m)
                    @php $x = 18 + $i * 58; $y = 150 - $m['h']; @endphp
                    <rect x="{{ $x }}" y="{{ $y }}" width="34" height="{{ $m['h'] }}" rx="8" fill="{{ $m['current'] ? '#3B3FD9' : '#C9CBF5' }}"></rect>
                    <text x="{{ $x + 17 }}" y="{{ $y - 6 }}" text-anchor="middle" font-size="10" font-weight="700" fill="#12152F">{{ $m['mln'] }}</text>
                    <text x="{{ $x + 17 }}" y="168" text-anchor="middle" font-size="11" fill="#565B7A">{{ $m['month'] }}</text>
                @endforeach
            </svg>
        </div>

        <div class="lg:col-span-5 ps-card p-5 flex flex-col justify-between space-y-4">
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-base font-extrabold text-ink">Filiallar bo'yicha to'lov holati</h2>
                    <a href="{{ route('admin.branches') }}" class="text-xs font-bold text-indigoBrand">Boshqarish</a>
                </div>
                <div class="space-y-3">
                    @foreach($branches as $br)
                        <div class="p-3.5 rounded-2xl bg-canvas border border-line">
                            <div class="flex justify-between text-sm font-bold">
                                <span>{{ $br->name }}</span>
                                <span class="text-indigoBrand">{{ $br->paid_pct }}%</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-indigoBrand-soft mt-2 overflow-hidden">
                                <div class="h-full bg-indigoBrand rounded-full" style="width: {{ $br->paid_pct }}%"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-ink-muted mt-1.5">
                                <span>{{ $br->students_count }} o'quvchi · {{ $br->classes_count }} sinf</span>
                                <span>{{ number_format($br->paid_sum / 1000000, 1, '.', ' ') }} mln so'm</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Debtors with 1-Click Telegram Reminder + Recent Audit Log -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-6 ps-card p-5">
            <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                <h2 class="text-base font-extrabold text-ink">Qarzdorlar · Tezkor eslatma</h2>
                <form method="POST" action="{{ route('admin.billing.bulk-reminders') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold bg-indigoBrand-soft text-indigoBrand-dark px-3.5 py-1.5 rounded-full hover:bg-indigoBrand hover:text-white transition">
                        Hammasiga Telegram eslatma
                    </button>
                </form>
            </div>
            <div class="divide-y divide-[#EEF0F8]">
                @forelse($debtors as $inv)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-ink truncate">{{ $inv->student?->full_name }}</div>
                            <div class="text-xs text-ink-muted">
                                {{ $inv->student?->schoolClass?->name }} · {{ $inv->branch?->name }} ·
                                <span class="font-bold text-amberTone">{{ number_format($inv->net_amount - $inv->paid_amount, 0, '.', ' ') }} so'm</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.billing.reminder', $inv) }}">
                            @csrf
                            <button type="submit" class="shrink-0 text-xs font-bold text-indigoBrand-dark bg-indigoBrand-soft hover:bg-indigoBrand hover:text-white px-3.5 py-1.5 rounded-full transition">
                                Eslatma
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="py-8 text-center text-sm text-emeraldTone font-bold">Barcha o'quvchilar to'lovni amalga oshirgan!</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-6 ps-card p-5">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-base font-extrabold text-ink">Oxirgi Harakatlar (Audit Log)</h2>
                <a href="{{ route('admin.audit') }}" class="text-xs font-bold text-indigoBrand">To'liq tarix →</a>
            </div>
            <div class="space-y-2.5">
                @foreach($recentAudits as $log)
                    <div class="p-3 rounded-xl bg-canvas border border-line flex items-start justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <div class="font-bold text-ink">
                                <span class="text-indigoBrand">{{ $log->user_name }}</span> · <code class="bg-white px-1.5 py-0.5 rounded border border-line">{{ $log->action }}</code>
                            </div>
                            <div class="text-ink-muted mt-0.5 truncate">{{ $log->entity_type }} #{{ $log->entity_id }} · IP: {{ $log->ip_address }}</div>
                        </div>
                        <span class="shrink-0 text-[11px] font-semibold text-ink-muted">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Incoming Demo Requests -->
    @if($demoRequests->isNotEmpty())
        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">Yangi B2B Demo So'rovlari (Saytdan)</h2>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Demo so'rovlari">
                <table class="ps-table ps-table-stack">
                    <thead>
                        <tr><th>Maktab</th><th>Mas'ul shaxs</th><th>Telefon</th><th>Hajm</th><th>Izoh</th></tr>
                    </thead>
                    <tbody>
                        @foreach($demoRequests as $dr)
                            <tr>
                                <th>{{ $dr->school_name }}</th>
                                <td data-label="Mas'ul">{{ $dr->contact_name }}</td>
                                <td data-label="Telefon">{{ $dr->phone }}</td>
                                <td data-label="Hajm">{{ $dr->branches_count }} filial · {{ $dr->students_count }} o'quvchi</td>
                                <td data-label="Izoh" class="text-xs text-ink-muted">{{ $dr->message ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
