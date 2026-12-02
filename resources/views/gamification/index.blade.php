@extends('layouts.prime')
@section('title', 'Gamification — ScholarCoins & Reward Store — Prime Scholar')
@section('page_title', 'Gamification: ScholarCoins, Maktab Do\'koni & Reyting')
@section('page_subtitle', 'Virtual tangalar, sovg\'alar do\'koni (futbolka, kitob, uy vazifasi kuponi), sinflararo reyting va nishonlar')

@section('content')
<div class="space-y-6">
    <!-- Active Student Coin Wallet -->
    <div class="bg-indigoBrand text-white rounded-[24px] p-6 flex flex-wrap items-center justify-between gap-4 shadow-indigo-card">
        <div class="space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-[#E4E5FF]">Faol o'quvchi hamyoni</div>
            <form method="GET" class="flex items-center gap-2">
                <select name="student_id" onchange="this.form.submit()" class="bg-white/15 border border-white/25 text-white rounded-xl py-1.5 px-3 text-sm font-extrabold">
                    @foreach($leaderboard as $st)
                        <option value="{{ $st->id }}" class="text-ink" @selected($activeStudent?->id === $st->id)>{{ $st->full_name }} ({{ $st->schoolClass?->name }}) — {{ $st->scholar_coins }} SC</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="flex items-center gap-5">
            <div>
                <div class="text-xs text-[#E4E5FF]">Mavjud balans</div>
                <div class="text-3xl font-extrabold">{{ $activeStudent?->scholar_coins ?? 0 }} <span class="text-base font-semibold">ScholarCoins</span></div>
            </div>
            <button type="button" data-open-dialog="dlg-coins" class="bg-white text-indigoBrand-dark text-xs font-extrabold px-4 py-2.5 rounded-xl hover:bg-indigoBrand-soft transition">+ Tanga / Nishon berish</button>
        </div>
    </div>

    <!-- Reward Store (Maktab Do'koni) -->
    <div class="ps-card p-5">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-base font-extrabold text-ink">🛍️ Maktab Do'koni (Reward Store)</h2>
                <p class="text-xs text-ink-muted">O'quvchilar ScholarCoins tangalarini haqiqiy sovg'alar va kuponlarga almashtiradi.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($items as $item)
                <div class="p-4 rounded-2xl bg-canvas border border-line flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] font-bold uppercase bg-white border border-line px-2.5 py-0.5 rounded-full text-indigoBrand">{{ $item->category }}</span>
                            <span class="text-xs font-bold text-ink-muted">Qoldiq: {{ $item->stock }} ta</span>
                        </div>
                        <h3 class="text-sm font-extrabold text-ink mt-2">{{ $item->name }}</h3>
                        <p class="text-xs text-ink-muted mt-0.5">{{ $item->description }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-line">
                        <span class="text-base font-extrabold text-indigoBrand">🪙 {{ $item->coin_cost }} SC</span>
                        @if($activeStudent)
                            <form method="POST" action="{{ route('gamification.redeem', $item) }}">
                                @csrf
                                <input type="hidden" name="student_id" value="{{ $activeStudent->id }}">
                                <button type="submit" class="ps-btn-primary px-3.5 py-1.5 text-xs">Almashtirish</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Leaderboard + Badges + Redemptions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Leaderboard -->
        <div class="lg:col-span-7 ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">🏆 Maktab Reyting Taxtasi (Top O'quvchilar)</h2>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Reyting jadvali">
                <table class="ps-table ps-table-stack">
                    <thead><tr><th># & O'quvchi</th><th>Sinf / Filial</th><th>Nishonlar</th><th>ScholarCoins</th></tr></thead>
                    <tbody>
                        @foreach($leaderboard->take(10) as $idx => $st)
                            <tr>
                                <th>
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-extrabold mr-1.5 {{ $idx < 3 ? 'bg-indigoBrand text-white' : 'bg-canvas text-ink-muted' }}">{{ $idx + 1 }}</span>
                                    {{ $st->full_name }}
                                </th>
                                <td data-label="Sinf" class="text-xs">{{ $st->schoolClass?->name }} · {{ $st->branch?->name }}</td>
                                <td data-label="Nishonlar">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($st->badges as $bg)
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full text-white" style="background: {{ $bg->color }}">{{ $bg->name }}</span>
                                        @empty
                                            <span class="text-xs text-ink-muted">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td data-label="Coins" class="font-extrabold text-indigoBrand">{{ $st->scholar_coins }} SC</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Badges & Active Vouchers -->
        <div class="lg:col-span-5 space-y-5">
            <div class="ps-card p-5 space-y-3">
                <h2 class="text-base font-extrabold text-ink">🎖️ Rasmiy Nishonlar (Badges)</h2>
                @foreach($badges as $bg)
                    <div class="p-3 rounded-xl bg-canvas border border-line flex justify-between items-center gap-2 text-xs">
                        <div>
                            <div class="font-extrabold" style="color: {{ $bg->color }}">{{ $bg->name }}</div>
                            <div class="text-ink-muted">{{ $bg->description }}</div>
                        </div>
                        <span class="font-bold bg-white border border-line px-2 py-0.5 rounded-full shrink-0">{{ $bg->students_count }} kishi</span>
                    </div>
                @endforeach
            </div>

            <div class="ps-card p-5 space-y-3">
                <h2 class="text-base font-extrabold text-ink">🎟️ Chiqarilgan Sovg'a Kuponlari</h2>
                <div class="space-y-2">
                    @foreach($redemptions as $red)
                        <div class="p-3 rounded-xl bg-canvas border border-line text-xs flex justify-between items-center">
                            <div>
                                <div class="font-bold text-ink">{{ $red->student?->full_name }} — {{ $red->rewardItem?->name }}</div>
                                <div class="font-mono font-extrabold text-indigoBrand mt-0.5">{{ $red->voucher_code }}</div>
                            </div>
                            <span class="font-bold text-amberTone">-{{ $red->coin_cost }} SC</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Award Coins / Badge Dialog -->
<dialog id="dlg-coins" closedby="any" aria-labelledby="dlg-coins-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-coins-h" class="text-base font-extrabold">ScholarCoins yoki Nishon taqdirlash</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <div class="p-6 space-y-5 overflow-y-auto">
        <form method="POST" action="{{ route('gamification.award-coins') }}" class="space-y-3">
            @csrf
            <div class="text-xs font-extrabold text-indigoBrand uppercase">1. ScholarCoins qo'shish</div>
            <div class="grid grid-cols-2 gap-3">
                <select name="student_id" class="ps-input text-xs">@foreach($leaderboard as $st)<option value="{{ $st->id }}">{{ $st->full_name }}</option>@endforeach</select>
                <input name="amount" type="number" min="5" max="500" value="50" required class="ps-input text-xs" placeholder="Tangalar">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <select name="source" class="ps-input text-xs">
                    <option value="olympiad">Olimpiada yutug'i</option>
                    <option value="attendance">100% Davomat</option>
                    <option value="grade">A'lo baho</option>
                    <option value="behavior">Faollik</option>
                </select>
                <input name="description" required value="Olimpiada sovrindori bonusi" class="ps-input text-xs">
            </div>
            <button type="submit" class="ps-btn-primary w-full py-2 text-xs">Tangalarni yuborish</button>
        </form>

        <form method="POST" action="{{ route('gamification.award-badge') }}" class="space-y-3 pt-4 border-t border-line">
            @csrf
            <div class="text-xs font-extrabold text-indigoBrand uppercase">2. Nishon (Badge) biriktirish</div>
            <div class="grid grid-cols-2 gap-3">
                <select name="student_id" class="ps-input text-xs">@foreach($leaderboard as $st)<option value="{{ $st->id }}">{{ $st->full_name }}</option>@endforeach</select>
                <select name="badge_id" class="ps-input text-xs">@foreach($badges as $bg)<option value="{{ $bg->id }}">{{ $bg->name }}</option>@endforeach</select>
            </div>
            <button type="submit" class="ps-btn-secondary w-full py-2 text-xs">Nishon berish</button>
        </form>
    </div>
</dialog>
@endsection
