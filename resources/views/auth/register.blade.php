<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#3B3FD9">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <title>Ro'yxatdan o'tish — Prime Scholar Enterprise</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink min-h-screen flex items-center justify-center p-4 py-8">
<div class="w-full max-w-lg space-y-5" x-data="{ role: '{{ old('role', request('role', 'director')) }}' }">
    <div class="text-center">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-xl bg-indigoBrand flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 9l10-5 10 5-10 5zM6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5M22 9v6"></path>
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight">Prime Scholar</span>
        </a>
        <p class="text-sm text-ink-muted mt-1.5">Yangi hisob yaratish (Admin panelga to'g'ridan-to'g'ri ulanadi)</p>
    </div>

    <div class="ps-card p-6 sm:p-7 shadow-indigo-card space-y-5">
        @if($errors->any())
            <div role="alert" class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-semibold text-red-700 space-y-0.5">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/register" class="space-y-4">
            @csrf

            <div>
                <label for="reg-name" class="block text-xs font-bold text-ink mb-1">To'liq ism-familiya (F.I.Sh) *</label>
                <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Masalan: Azizbek Rahimov" data-error="reg-name-err" class="ps-input">
                <div id="reg-name-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Ism-familiyangizni kiriting.</div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg-email" class="block text-xs font-bold text-ink mb-1">Email manzil *</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           placeholder="ism@primescholar.uz" data-error="reg-email-err" class="ps-input">
                    <div id="reg-email-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> To'g'ri email kiriting.</div>
                </div>
                <div>
                    <label for="reg-phone" class="block text-xs font-bold text-ink mb-1">Telefon raqam</label>
                    <input id="reg-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                           placeholder="+998 90 123 45 67" class="ps-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg-role" class="block text-xs font-bold text-ink mb-1">Tizimdagi rol *</label>
                    <select id="reg-role" name="role" x-model="role" required class="ps-input font-bold">
                        <option value="director">Direktor (Admin Panel)</option>
                        <option value="admin">Ma'muriyat (Admin)</option>
                        <option value="teacher">O'qituvchi</option>
                        <option value="parent">Ota-ona</option>
                        <option value="student">O'quvchi</option>
                    </select>
                </div>
                <div>
                    <label for="reg-branch" class="block text-xs font-bold text-ink mb-1">Filial</label>
                    <select id="reg-branch" name="branch_id" class="ps-input">
                        @if($branches->isEmpty())
                            <option value="">Asosiy filial (avtomatik)</option>
                        @else
                            @foreach($branches as $br)
                                <option value="{{ $br->id }}" @selected(old('branch_id') == $br->id)>{{ $br->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div x-show="role === 'teacher'">
                <label for="reg-subject" class="block text-xs font-bold text-ink mb-1">Fan yo'nalishi (O'qituvchi uchun)</label>
                <input id="reg-subject" type="text" name="subject_specialty" value="{{ old('subject_specialty') }}"
                       placeholder="Masalan: Matematika, Ingliz tili, Informatika" class="ps-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg-pw" class="block text-xs font-bold text-ink mb-1">Parol (kamida 6 belgi) *</label>
                    <input id="reg-pw" type="password" name="password" required minlength="6" autocomplete="new-password"
                           data-error="reg-pw-err" class="ps-input">
                    <div id="reg-pw-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Kamida 6 ta belgi kiriting.</div>
                </div>
                <div>
                    <label for="reg-pw2" class="block text-xs font-bold text-ink mb-1">Parolni tasdiqlang *</label>
                    <input id="reg-pw2" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password"
                           data-error="reg-pw2-err" class="ps-input">
                    <div id="reg-pw2-err" class="ps-error-msg"><span role="img" aria-label="Xato">❌</span> Parolni qayta kiriting.</div>
                </div>
            </div>

            <button type="submit" class="ps-btn-primary w-full py-3 text-sm">Ro'yxatdan o'tish va kirish</button>
        </form>

        <div class="pt-4 border-t border-line flex items-center justify-between text-xs">
            <span class="text-ink-muted">Hisobingiz bormi?</span>
            <a href="{{ route('login') }}" class="font-extrabold text-indigoBrand hover:underline">Kirish sahifasiga o'tish →</a>
        </div>
    </div>
</div>
</body>
</html>
