<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ma'lumotnoma tekshiruvi — Prime Scholar</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-canvas text-ink min-h-screen flex items-center justify-center p-4">
<div class="ps-card max-w-lg w-full p-7 space-y-5 shadow-indigo-card">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-indigoBrand flex items-center justify-center text-white font-extrabold">PS</div>
        <div>
            <div class="font-extrabold text-lg">Prime Scholar · QR Tekshiruv</div>
            <div class="text-xs text-ink-muted">Elektron ma'lumotnoma haqiqiyligi</div>
        </div>
    </div>
    @if($certificate)
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emeraldTone font-bold text-sm">
            ✓ Hujjat haqiqiy va Prime Scholar bazasida tasdiqlangan!
        </div>
        <dl class="space-y-2.5 text-sm">
            <div class="flex justify-between py-2 border-b border-line"><dt class="text-ink-muted">Hujjat raqami:</dt><dd class="font-mono font-bold">{{ $certificate->code }}</dd></div>
            <div class="flex justify-between py-2 border-b border-line"><dt class="text-ink-muted">O'quvchi:</dt><dd class="font-bold">{{ $certificate->student?->full_name }}</dd></div>
            <div class="flex justify-between py-2 border-b border-line"><dt class="text-ink-muted">Filial / Sinf:</dt><dd class="font-bold">{{ $certificate->branch?->name }} · {{ $certificate->student?->schoolClass?->name }}</dd></div>
            <div class="flex justify-between py-2 border-b border-line"><dt class="text-ink-muted">Maqsadi:</dt><dd class="font-semibold text-right">{{ $certificate->purpose }}</dd></div>
            <div class="flex justify-between py-2"><dt class="text-ink-muted">Berilgan sana:</dt><dd class="font-bold">{{ $certificate->issued_at?->format('d.m.Y H:i') }}</dd></div>
        </dl>
    @else
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 font-bold text-sm">
            ✕ "{{ $code }}" raqamli ma'lumotnoma tizimda topilmadi.
        </div>
    @endif
    <a href="{{ route('landing') }}" class="block text-center ps-btn-primary py-3 text-sm">Bosh sahifaga qaytish</a>
</div>
</body>
</html>
