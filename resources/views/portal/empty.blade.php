@extends('layouts.prime')
@section('title', 'Ota-ona va O\'quvchi Portali — Prime Scholar')
@section('page_title', 'Shaxsiy kabinet tayyorlanmoqda')
@section('page_subtitle', 'Maktab ma\'muriyati o\'quvchi profilini biriktirgach jonli kundalik ochiladi')

@section('content')
<div class="ps-card p-8 max-w-xl mx-auto text-center space-y-4">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-indigoBrand-soft text-indigoBrand flex items-center justify-center font-extrabold text-xl">PS</div>
    <h2 class="text-xl font-extrabold text-ink">Hisobingiz muvaffaqiyatli yaratildi!</h2>
    <p class="text-sm text-ink-muted leading-relaxed">
        Hozircha sizga biriktirilgan o'quvchi profili bazada mavjud emas. Maktab direktori yoki administratori o'quvchi profilini yaratib biriktirishi bilan jonli kundalik, turniket va Telegram xabarlari shu yerda ko'rinadi.
    </p>
    <div class="flex flex-wrap justify-center gap-3 pt-2">
        <a href="{{ route('gamification.index') }}" class="ps-btn-secondary px-5 py-2.5 text-xs">ScholarCoins Do'kon</a>
        <a href="{{ route('mobile.designs') }}" class="ps-btn-primary px-5 py-2.5 text-xs">Mobil Ilova Dizaynlari</a>
    </div>
</div>
@endsection
