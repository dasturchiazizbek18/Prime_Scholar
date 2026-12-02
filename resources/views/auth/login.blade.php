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
        <p class="text-sm text-ink-muted mt-1.5">Indigo Enterprise kabinetiga kirish</p>
    </div>

    <div class="ps-card p-6 sm:p-7 shadow-indigo-card space-y-5">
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

        @php
            $selectedRole = request('role', 'director');
            $roleEmails = [
                'director' => 'director@primescholar.uz',
                'admin' => 'admin@primescholar.uz',
                'teacher' => 'teacher@primescholar.uz',
                'parent' => 'parent@primescholar.uz',
                'student' => 'student@primescholar.uz',
            ];
            $roleLabels = [
                'director' => 'Direktor / Admin',
                'admin' => 'Ma\'muriyat (Admin)',
                'teacher' => 'O\'qituvchi',
                'parent' => 'Ota-ona',
                'student' => 'O\'quvchi',
            ];
            $defaultEmail = $roleEmails[$selectedRole] ?? 'director@primescholar.uz';
        @endphp

        @if(request()->filled('role') && isset($roleLabels[$selectedRole]))
            <div class="px-3.5 py-2 rounded-xl bg-indigoBrand-soft text-indigoBrand-dark text-xs font-bold text-center">
                Tanlangan kabinet: {{ $roleLabels[$selectedRole] }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-ink mb-1">Email manzil</label>
                <span id="email-hint" class="block text-[11px] text-ink-muted mb-1">Namuna: {{ $defaultEmail }}</span>
                <input id="email" type="email" name="email" value="{{ old('email', $defaultEmail) }}" required autofocus autocomplete="email"
                       aria-describedby="email-hint" data-error="login-email-err" class="ps-input">
                <div id="login-email-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> To'g'ri email manzil kiriting.</div>
            </div>
            <div>
                <label for="password" class="block text-xs font-bold text-ink mb-1">Parol</label>
                <input id="password" type="password" name="password" value="password" required autocomplete="current-password"
                       data-error="login-pw-err" class="ps-input">
                <div id="login-pw-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Parolni kiriting.</div>
            </div>
            <button type="submit" class="ps-btn-primary w-full py-3 text-sm">Kabinetga kirish</button>
        </form>

        <div class="flex items-center justify-between text-xs">
            <span class="text-ink-muted">Yangi foydalanuvchimisiz?</span>
            <a href="{{ route('register') }}" class="font-extrabold text-indigoBrand hover:underline">Ro'yxatdan o'tish →</a>
        </div>

        <div class="pt-4 border-t border-line">
            <div class="text-[11px] font-bold uppercase tracking-wider text-ink-muted text-center mb-2.5">Yoki 1 bosishda demo kirish (Parol: password)</div>
            <div class="grid grid-cols-2 gap-2">
                @foreach(['director' => 'Direktor', 'teacher' => 'O\'qituvchi', 'parent' => 'Ota-ona', 'student' => 'O\'quvchi'] as $rk => $rl)
                    <form method="POST" action="{{ route('demo.login') }}">
                        @csrf
                        <input type="hidden" name="role" value="{{ $rk }}">
                        <button type="submit" class="w-full ps-btn-secondary py-2 text-xs font-bold hover:border-indigoBrand">{{ $rl }} →</button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>
</body>
</html>
