@extends('layouts.prime')
@section('title', 'Moliya, Billing va Grantlar — Prime Scholar')
@section('page_title', 'Moliya, Shartnoma To\'lovlari va Grantlar (Billing)')
@section('page_subtitle', 'Oylik to\'lovlar, qarzdorlar nazorati, Telegram Payme/Click/Uzum avto-eslatmalari va olimpiada chegirmalari')

@section('content')
<div class="space-y-6">
    <!-- Top Financial Summary -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Jami yig'ilgan ({{ $month }})</div>
            <div class="text-2xl font-extrabold mt-1">{{ number_format($totalPaid / 1000000, 1, '.', ' ') }} mln</div>
            <div class="text-xs font-bold text-emeraldTone mt-1">{{ $paidPct }}% bajarildi</div>
        </div>
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Qarzdorlik qoldig'i</div>
            <div class="text-2xl font-extrabold text-amberTone mt-1">{{ number_format($totalDebt / 1000000, 1, '.', ' ') }} mln</div>
            <div class="text-xs font-semibold text-ink-muted mt-1">Avto-eslatma tayyor</div>
        </div>
        <div class="ps-card p-5">
            <div class="text-xs font-semibold text-ink-muted">Grant va Chegirmalar</div>
            <div class="text-2xl font-extrabold text-indigoBrand mt-1">{{ number_format($totalDiscount / 1000000, 1, '.', ' ') }} mln</div>
            <div class="text-xs font-semibold text-ink-muted mt-1">{{ $discounts->count() }} ta faol dastur</div>
        </div>
        <div class="ps-card p-5 flex flex-col justify-between">
            <div class="text-xs font-semibold text-ink-muted">Tezkor Telegram Bot</div>
            <form method="POST" action="{{ route('admin.billing.bulk-reminders') }}" class="mt-2">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit" class="ps-btn-primary w-full py-2.5 text-xs">Hammasiga Payme/Click/Uzum eslatma</button>
            </form>
        </div>
    </div>

    <!-- Filters & Grant Actions -->
    <div class="ps-card p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2.5">
            <select name="month" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-xs font-bold">
                @foreach(['2026-12' => 'Dekabr 2026', '2026-11' => 'Noyabr 2026', '2026-10' => 'Oktabr 2026', '2026-09' => 'Sentyabr 2026'] as $mKey => $mLbl)
                    <option value="{{ $mKey }}" @selected($month === $mKey)>{{ $mLbl }}</option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="ps-input !w-auto py-2 text-xs font-bold">
                <option value="">Barcha holatlar</option>
                <option value="overdue" @selected($status === 'overdue')>Muddati o'tgan</option>
                <option value="pending" @selected($status === 'pending')>Kutilmoqda</option>
                <option value="partial" @selected($status === 'partial')>Qisman to'langan</option>
                <option value="paid" @selected($status === 'paid')>To'langan</option>
            </select>
        </form>
        <div class="flex flex-wrap gap-2">
            <button type="button" data-open-dialog="dlg-grant" class="ps-btn-secondary px-4 py-2 text-xs">+ Yangi grant / chegirma</button>
            <button type="button" data-open-dialog="dlg-apply-grant" class="ps-btn-primary px-4 py-2 text-xs">O'quvchiga chegirma berish</button>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">Oylik Shartnoma To'lovlari ({{ $invoices->count() }} ta)</h2>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="To'lovlar jadvali">
            <table class="ps-table ps-table-stack">
                <thead>
                    <tr><th>O'quvchi</th><th>Filial / Sinf</th><th>Shartnoma / Chegirma</th><th>To'langan / Qarz</th><th>Holat</th><th>Amallar</th></tr>
                </thead>
                <tbody>
                    @foreach($invoices as $inv)
                        @php $debt = max(0, $inv->net_amount - $inv->paid_amount); @endphp
                        <tr>
                            <th>
                                <div>{{ $inv->student?->full_name }}</div>
                                <div class="text-[11px] font-normal text-ink-muted">Muddat: {{ $inv->due_date->format('d.m.Y') }}</div>
                            </th>
                            <td data-label="Sinf" class="text-xs">{{ $inv->branch?->name }} · <strong>{{ $inv->student?->schoolClass?->name }}</strong></td>
                            <td data-label="Shartnoma" class="text-xs">
                                <div class="font-bold">{{ number_format($inv->net_amount, 0, '.', ' ') }} so'm</div>
                                @if($inv->discount_amount > 0)
                                    <span class="text-emeraldTone font-bold">Grant: -{{ number_format($inv->discount_amount, 0, '.', ' ') }}</span>
                                @endif
                            </td>
                            <td data-label="Balans" class="text-xs">
                                <div class="text-emeraldTone font-bold">To'landi: {{ number_format($inv->paid_amount, 0, '.', ' ') }}</div>
                                @if($debt > 0)
                                    <div class="text-amberTone font-extrabold">Qarz: {{ number_format($debt, 0, '.', ' ') }}</div>
                                @endif
                            </td>
                            <td data-label="Holat">
                                @php
                                    $badge = match($inv->status) {
                                        'paid' => 'bg-emerald-50 text-emeraldTone',
                                        'overdue' => 'bg-red-50 text-red-700',
                                        'partial' => 'bg-amber-50 text-amberTone',
                                        default => 'bg-indigoBrand-soft text-indigoBrand-dark',
                                    };
                                @endphp
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $badge }}">{{ strtoupper($inv->status) }}</span>
                            </td>
                            <td data-label="Amallar">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if($debt > 0)
                                        <form method="POST" action="{{ route('admin.billing.pay', $inv) }}" class="inline-flex items-center gap-1">
                                            @csrf
                                            <input type="hidden" name="amount" value="{{ $debt }}">
                                            <select name="payment_method" aria-label="To'lov turi" class="text-[11px] font-bold border border-line rounded-lg py-1 px-1.5 bg-canvas">
                                                <option value="payme">Payme</option>
                                                <option value="click">Click</option>
                                                <option value="uzum">Uzum</option>
                                                <option value="cash">Naqd</option>
                                            </select>
                                            <button type="submit" class="bg-emeraldTone text-white text-[11px] font-bold px-2.5 py-1.5 rounded-lg hover:opacity-90">To'landi</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.billing.reminder', $inv) }}">
                                            @csrf
                                            <button type="submit" class="bg-indigoBrand-soft text-indigoBrand-dark text-[11px] font-bold px-2.5 py-1.5 rounded-lg hover:bg-indigoBrand hover:text-white transition">Telegram</button>
                                        </form>
                                    @else
                                        <span class="text-xs font-bold text-emeraldTone">✓ {{ strtoupper($inv->payment_method ?? 'OK') }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Discounts/Grants + Sent Telegram Payment Links -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">Faol Chegirma va Grantlar</h2>
            <div class="space-y-2.5">
                @foreach($discounts as $dg)
                    <div class="p-3.5 rounded-2xl bg-canvas border border-line flex justify-between items-center gap-3">
                        <div>
                            <div class="text-sm font-bold text-ink">{{ $dg->name }}</div>
                            <div class="text-xs text-ink-muted">{{ $dg->description }}</div>
                        </div>
                        <span class="shrink-0 text-sm font-extrabold text-indigoBrand bg-indigoBrand-soft px-3 py-1 rounded-xl">-{{ $dg->percent }}%</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">Telegram Botga yuborilgan to'lov havolalari</h2>
            <div class="space-y-2.5 max-h-[340px] overflow-y-auto">
                @foreach($telegramLogs as $tg)
                    <div class="p-3.5 rounded-2xl bg-canvas border border-line text-xs space-y-2">
                        <div class="flex justify-between font-bold text-ink-muted">
                            <span>{{ $tg->recipient_phone }}</span>
                            <span>{{ $tg->sent_at?->format('d.m H:i') }}</span>
                        </div>
                        <p class="text-ink">{{ $tg->message }}</p>
                        @if(!empty($tg->action_links_json))
                            <div class="flex gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-line font-bold text-indigoBrand">Payme ↗</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-line font-bold text-indigoBrand">Click ↗</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-line font-bold text-indigoBrand">Uzum ↗</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<dialog id="dlg-grant" closedby="any" aria-labelledby="dlg-grant-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-grant-h" class="text-base font-extrabold">Yangi chegirma / grant dasturi</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.billing.grant.store') }}" class="p-6 space-y-3.5">
        @csrf
        <div><label class="text-xs font-bold">Nomi *</label><input name="name" required autofocus class="ps-input mt-1" placeholder="Xalqaro Matematika Olimpiadasi"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Foiz (%) *</label><input name="percent" type="number" min="1" max="100" value="50" required class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Turi</label><select name="type" class="ps-input mt-1"><option value="olympiad">Olimpiada</option><option value="grant">Grant</option><option value="sibling">Oilaviy</option><option value="staff">Xodimlar</option></select></div>
        </div>
        <div><label class="text-xs font-bold">Tavsif</label><input name="description" class="ps-input mt-1"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Saqlash</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-apply-grant" closedby="any" aria-labelledby="dlg-apply-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-apply-h" class="text-base font-extrabold">O'quvchiga chegirma/grant biriktirish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.billing.grant.apply') }}" class="p-6 space-y-3.5">
        @csrf
        <div><label class="text-xs font-bold">O'quvchi</label><select name="student_id" class="ps-input mt-1">@foreach($students as $st)<option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->schoolClass?->name }})</option>@endforeach</select></div>
        <div><label class="text-xs font-bold">Grant / Chegirma</label><select name="discount_id" class="ps-input mt-1">@foreach($discounts as $dg)<option value="{{ $dg->id }}">{{ $dg->name }} (-{{ $dg->percent }}%)</option>@endforeach</select></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Biriktirish</button>
        </div>
    </form>
</dialog>
@endsection
