@extends('layouts.prime')
@section('title', 'Foydalanuvchilar va Ro\'yxatdan o\'tganlar — Prime Scholar')
@section('page_title', 'Foydalanuvchilar va Yangi Ro\'yxatdan O\'tganlar')
@section('page_subtitle', '/register orqali ro\'yxatdan o\'tgan barcha foydalanuvchilar shu yerda ko\'rinadi — rol, filial va kirish huquqlarini 1 bosishda boshqaring')

@section('content')
<div class="space-y-6">
    <!-- Role Stats Summary -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach([
            ['key' => '', 'label' => 'Barchasi', 'count' => $roleCounts['all']],
            ['key' => 'director', 'label' => 'Direktor', 'count' => $roleCounts['director']],
            ['key' => 'admin', 'label' => 'Admin', 'count' => $roleCounts['admin']],
            ['key' => 'teacher', 'label' => 'O\'qituvchi', 'count' => $roleCounts['teacher']],
            ['key' => 'parent', 'label' => 'Ota-ona', 'count' => $roleCounts['parent']],
            ['key' => 'student', 'label' => 'O\'quvchi', 'count' => $roleCounts['student']],
        ] as $rc)
            <a href="{{ route('admin.users', ['role' => $rc['key'] ?: null]) }}"
               class="ps-card p-3.5 hover:border-indigoBrand transition {{ ($role ?? '') === $rc['key'] ? 'border-indigoBrand bg-indigoBrand-soft/30' : '' }}">
                <div class="text-xs font-semibold text-ink-muted">{{ $rc['label'] }}</div>
                <div class="text-2xl font-extrabold text-ink mt-0.5">{{ $rc['count'] }}</div>
            </a>
        @endforeach
    </div>

    <!-- Search + Add User Button -->
    <div class="ps-card p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            @if($role)<input type="hidden" name="role" value="{{ $role }}">@endif
            <input name="q" value="{{ $q }}" placeholder="Ism, email yoki telefon bo'yicha qidirish..." class="ps-input !w-auto flex-1 min-w-[200px] py-2 text-xs">
            <button type="submit" class="ps-btn-secondary px-4 py-2 text-xs">Qidirish</button>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('register') }}" class="ps-btn-secondary px-4 py-2 text-xs">Ro'yxatdan o'tish sahifasi ↗</a>
            <button type="button" data-open-dialog="dlg-new-user" class="ps-btn-primary px-4 py-2 text-xs">+ Yangi foydalanuvchi</button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">Ro'yxatdan o'tgan foydalanuvchilar ({{ $users->count() }} nafar)</h2>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Foydalanuvchilar ro'yxati">
            <table class="ps-table ps-table-stack">
                <thead>
                    <tr><th>Foydalanuvchi</th><th>Email / Telefon</th><th>Rol va Filialni boshqarish</th><th>Ro'yxatdan o'tgan vaqt</th><th>Amal</th></tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <th>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-full text-white text-xs font-extrabold flex items-center justify-center shrink-0" style="background: {{ $u->avatar_color ?? '#3B3FD9' }}">
                                        {{ mb_strtoupper(mb_substr($u->name, 0, 2)) }}
                                    </span>
                                    <div>
                                        <div>{{ $u->name }}</div>
                                        <div class="text-[11px] font-mono text-ink-muted font-normal">{{ $u->qr_token ?: '—' }}</div>
                                    </div>
                                </div>
                            </th>
                            <td data-label="Aloqa" class="text-xs">
                                <div class="font-semibold">{{ $u->email }}</div>
                                <div class="text-ink-muted">{{ $u->phone ?: '—' }}</div>
                            </td>
                            <td data-label="Rol / Filial">
                                <form method="POST" action="{{ route('admin.users.update-role', $u) }}" class="flex flex-wrap items-center gap-1.5">
                                    @csrf
                                    <select name="role" aria-label="Rol" class="text-xs font-bold border border-line rounded-lg py-1 px-2 bg-canvas">
                                        @foreach(['director' => 'Direktor', 'admin' => 'Admin', 'teacher' => 'O\'qituvchi', 'parent' => 'Ota-ona', 'student' => 'O\'quvchi'] as $rk => $rl)
                                            <option value="{{ $rk }}" @selected($u->role === $rk)>{{ $rl }}</option>
                                        @endforeach
                                    </select>
                                    <select name="branch_id" aria-label="Filial" class="text-xs border border-line rounded-lg py-1 px-2 bg-canvas">
                                        <option value="">—</option>
                                        @foreach($branches as $br)
                                            <option value="{{ $br->id }}" @selected($u->branch_id === $br->id)>{{ $br->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-indigoBrand-soft text-indigoBrand-dark hover:bg-indigoBrand hover:text-white text-[11px] font-bold px-2.5 py-1.5 rounded-lg transition">Saqlash</button>
                                </form>
                            </td>
                            <td data-label="Sana" class="text-xs text-ink-muted whitespace-nowrap">{{ $u->created_at?->format('d.m.Y H:i') }}</td>
                            <td data-label="Amal">
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-600 hover:underline">O'chirish</button>
                                    </form>
                                @else
                                    <span class="text-xs font-bold text-emeraldTone">Siz</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Dialog -->
<dialog id="dlg-new-user" closedby="any" aria-labelledby="dlg-new-user-h" class="ps-dialog">
    <div class="px-6 py-4 border-b border-line flex justify-between items-center">
        <h1 id="dlg-new-user-h" class="text-base font-extrabold">Admin orqali yangi foydalanuvchi yaratish</h1>
        <form method="dialog"><button type="submit" class="w-8 h-8 rounded-lg border border-line">✕</button></form>
    </div>
    <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-3.5 overflow-y-auto">
        @csrf
        <div><label class="text-xs font-bold">F.I.Sh *</label><input name="name" required autofocus class="ps-input mt-1"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Email *</label><input name="email" type="email" required class="ps-input mt-1"></div>
            <div><label class="text-xs font-bold">Telefon</label><input name="phone" class="ps-input mt-1" placeholder="+998 90 ..."></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-bold">Rol *</label>
                <select name="role" class="ps-input mt-1 font-bold">
                    <option value="director">Direktor</option>
                    <option value="admin">Admin</option>
                    <option value="teacher">O'qituvchi</option>
                    <option value="parent">Ota-ona</option>
                    <option value="student">O'quvchi</option>
                </select>
            </div>
            <div>
                <label class="text-xs font-bold">Filial</label>
                <select name="branch_id" class="ps-input mt-1">
                    @foreach($branches as $br)<option value="{{ $br->id }}">{{ $br->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs font-bold">Fan (o'qituvchi uchun)</label><input name="subject_specialty" class="ps-input mt-1" placeholder="Matematika"></div>
            <div><label class="text-xs font-bold">Parol *</label><input name="password" type="password" required minlength="6" value="password" class="ps-input mt-1"></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="ps-btn-secondary px-4 py-2 text-xs">Bekor</button>
            <button type="submit" class="ps-btn-primary px-5 py-2 text-xs">Yaratish</button>
        </div>
    </form>
</dialog>
@endsection
