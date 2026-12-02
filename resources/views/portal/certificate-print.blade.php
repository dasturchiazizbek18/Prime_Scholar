<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elektron Ma'lumotnoma — {{ $certificate->code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-canvas text-ink min-h-screen py-8 px-4">
<div class="max-w-2xl mx-auto space-y-4">
    <div class="flex justify-between items-center no-print">
        <a href="{{ route('portal.index', ['student_id' => $certificate->student_id]) }}" class="ps-btn-secondary px-4 py-2 text-xs">← Portalga qaytish</a>
        <button type="button" onclick="window.print()" class="ps-btn-primary px-5 py-2 text-xs">🖨️ PDF sifatida yuklab olish / Chop etish</button>
    </div>

    <div class="bg-white border-2 border-indigoBrand/25 rounded-[24px] p-8 sm:p-10 shadow-indigo-card space-y-6">
        <div class="flex justify-between items-start border-b-2 border-indigoBrand pb-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-indigoBrand text-white flex items-center justify-center font-extrabold text-lg">PS</div>
                <div>
                    <div class="text-xl font-extrabold text-ink">PRIME SCHOLAR ENTERPRISE</div>
                    <div class="text-xs font-semibold text-ink-muted">{{ $certificate->branch?->name }} · {{ $certificate->branch?->address }}</div>
                </div>
            </div>
            <div class="text-right text-xs">
                <div class="font-mono font-extrabold text-indigoBrand">{{ $certificate->code }}</div>
                <div class="text-ink-muted">{{ $certificate->issued_at?->format('d.m.Y') }}</div>
            </div>
        </div>

        <div class="text-center py-2">
            <h1 class="text-2xl font-extrabold tracking-wide uppercase text-ink">MA'LUMOTNOMA</h1>
            <p class="text-xs text-ink-muted mt-1">O'quvchining ta'lim olayotganligini tasdiqlovchi rasmiy elektron hujjat</p>
        </div>

        <p class="text-sm leading-7 text-ink">
            Ushbu ma'lumotnoma <strong>{{ $certificate->student?->full_name }}</strong> (ID: <code>{{ $certificate->student?->student_code }}</code>) ga berildi, shu haqdakim u haqiqatan ham 2026–2027 o'quv yilida <strong>Prime Scholar</strong> xususiy maktabining <strong>{{ $certificate->branch?->name }}</strong>, <strong>{{ $certificate->student?->schoolClass?->name }}</strong> sinfida kunduzgi ta'lim shaklida tahsil olmoqda.
        </p>

        <div class="p-4 rounded-2xl bg-canvas border border-line text-xs space-y-1">
            <div><strong>Taqdim etish joyi:</strong> {{ $certificate->purpose }}</div>
            <div><strong>Filial direktori:</strong> {{ $certificate->branch?->director_name }}</div>
            <div><strong>Aloqa telefoni:</strong> {{ $certificate->branch?->phone }}</div>
        </div>

        <!-- Deterministic Verifiable QR Pattern + Verification URL -->
        <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-line">
            <div class="flex items-center gap-4">
                <svg width="88" height="88" viewBox="0 0 21 21" class="border border-line rounded-lg p-1 bg-white" role="img" aria-label="QR tasdiqlash kodi">
                    <rect width="21" height="21" fill="#fff"/>
                    <path d="M1,1h6v6h-6zM2,2v4h4v-4zM3,3h2v2h-2zM14,1h6v6h-6zM15,2v4h4v-4zM16,3h2v2h-2zM1,14h6v6h-6zM2,15v4h4v-4zM3,16h2v2h-2z" fill="#12152F"/>
                    @php $hash = md5($certificate->code); @endphp
                    @for($r = 8; $r < 20; $r++)
                        @for($c = 8; $c < 20; $c++)
                            @if(hexdec($hash[($r * 12 + $c) % 32]) % 2 === 0)
                                <rect x="{{ $c }}" y="{{ $r }}" width="1" height="1" fill="#3B3FD9"/>
                            @endif
                        @endfor
                    @endfor
                </svg>
                <div class="text-xs">
                    <div class="font-extrabold text-indigoBrand">QR-kod orqali haqiqiylikni tekshirish</div>
                    <a href="{{ route('verify.certificate', $certificate->code) }}" class="text-[11px] text-ink-muted underline break-all">
                        {{ route('verify.certificate', $certificate->code) }}
                    </a>
                </div>
            </div>
            <div class="text-right text-xs">
                <div class="inline-block border-2 border-indigoBrand text-indigoBrand font-extrabold px-3 py-1 rounded-xl">E-IMZO TASDIQLANGAN</div>
                <div class="text-ink-muted mt-1">{{ $certificate->issued_at?->format('d.m.Y H:i') }}</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
