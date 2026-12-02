<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#3B3FD9">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <title>Kirish — Prime Scholar Enterprise</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink min-h-screen flex items-center justify-center p-4">
@php
    $selectedRole = request('role');
    $roleTabs = [
        'director' => 'Direktor / Admin',
        'teacher' => 'O\'qituvchi',
        'parent' => 'Ota-ona',
        'student' => 'O\'quvchi',
    ];
    $activeTab = array_key_exists((string)$selectedRole, $roleTabs) ? $selectedRole : null;
@endphp
<div class="w-full max-w-md space-y-5">
    <div class="text-center">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-xl bg-indigoBrand flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 9l10-5 10 5-10 5zM6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5M22 9v6"></path>
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight">Prime Scholar</span>
        </a>
        <p class="text-sm text-ink-muted mt-1.5">Har bir foydalanuvchi faqat o'zi ro'yxatdan o'tgan kabinetga kiradi</p>
    </div>

    <div class="ps-card p-6 sm:p-7 shadow-indigo-card space-y-5">
        <!-- Strict Role Portal Tabs -->
        <div class="grid grid-cols-2 gap-1.5 bg-canvas p-1.5 rounded-2xl border border-line">
            @foreach($roleTabs as $rk => $rl)
                <a href="{{ route('login', ['role' => $rk]) }}"
                   class="text-center py-2 px-2 rounded-xl text-xs font-bold transition {{ $activeTab === $rk ? 'bg-indigoBrand text-white shadow-sm' : 'text-ink-muted hover:text-ink' }}">
                    {{ $rl }}
                </a>
            @endforeach
        </div>

        @if($activeTab)
            <div class="px-3.5 py-2 rounded-xl bg-indigoBrand-soft text-indigoBrand-dark text-xs font-bold text-center">
                Faqat «{{ $roleTabs[$activeTab] }}» sifatida ro'yxatdan o'tgan email bilan kiriladi
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs font-semibold text-amberTone">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs font-semibold text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            @if($activeTab)
                <input type="hidden" name="login_role" value="{{ $activeTab }}">
            @endif

            <div>
                <label for="email" class="block text-xs font-bold text-ink mb-1">Email manzil</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="email@example.com" data-error="login-email-err" class="ps-input">
                <div id="login-email-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> To'g'ri email manzil kiriting.</div>
            </div>
            <div>
                <label for="password" class="block text-xs font-bold text-ink mb-1">Parol</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="Parolingizni kiriting" data-error="login-pw-err" class="ps-input">
                <div id="login-pw-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Parolni kiriting.</div>
            </div>
            <button type="submit" class="ps-btn-primary w-full py-3 text-sm">
                {{ $activeTab ? $roleTabs[$activeTab] . ' kabinetiga kirish' : 'Kabinetga kirish' }}
            </button>
        </form>

        <div class="pt-4 border-t border-line flex items-center justify-between text-xs">
            <span class="text-ink-muted">Hali hisobingiz yo'qmi?</span>
            <a href="{{ route('register', $activeTab ? ['role' => $activeTab] : []) }}" class="font-extrabold text-indigoBrand hover:underline">
                {{ $activeTab ? $roleTabs[$activeTab] . ' bo\'lib ro\'yxatdan o\'tish →' : 'Ro\'yxatdan o\'tish →' }}
            </a>
        </div>
    </div>
</div>
</body>
</html>
