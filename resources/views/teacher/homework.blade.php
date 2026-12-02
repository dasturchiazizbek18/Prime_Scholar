@extends('layouts.prime')
@section('title', 'Uy vazifasi va Interaktiv Doska — Prime Scholar')
@section('page_title', 'Uy Vazifasi Menejeri & Interaktiv Doska Materiallari')
@section('page_subtitle', 'Matn/Rasm/Audio/Video vazifalar, avtomatik kechikish nazorati va dars PPTX/PDF konspektlari bazasi')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Create Homework -->
        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">📝 Yangi uy vazifasi yuklash</h2>
            <form method="POST" action="{{ route('teacher.homework.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold">Sinf</label><select name="school_class_id" class="ps-input mt-1 text-xs">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="text-xs font-bold">Vazifa sarlavhasi *</label><input name="title" required class="ps-input mt-1 text-xs" placeholder="Masalan: 15 ta algebra masalasi"></div>
                <div><label class="text-xs font-bold">Tavsif *</label><textarea name="description" rows="2" required class="ps-input mt-1 text-xs" placeholder="Topshiriq shartlari..."></textarea></div>
                <div class="grid grid-cols-3 gap-2.5">
                    <div>
                        <label class="text-xs font-bold">Format</label>
                        <select name="media_type" class="ps-input mt-1 text-xs">
                            <option value="text">Matn</option>
                            <option value="image">Rasm</option>
                            <option value="audio">Ovozli (Audio)</option>
                            <option value="video">Video</option>
                        </select>
                    </div>
                    <div><label class="text-xs font-bold">Deadline *</label><input name="deadline" type="datetime-local" value="{{ now()->addDays(2)->format('Y-m-d\TH:i') }}" required class="ps-input mt-1 text-xs"></div>
                    <div><label class="text-xs font-bold">Max ball</label><input name="max_score" type="number" value="100" required class="ps-input mt-1 text-xs"></div>
                </div>
                <button type="submit" class="ps-btn-primary px-5 py-2.5 text-xs">Sinfga yuborish</button>
            </form>
        </div>

        <!-- Upload Interactive Board Material -->
        <div class="ps-card p-5">
            <h2 class="text-base font-extrabold text-ink mb-3">🖥️ Interaktiv Doska · Dars materialini tashlash</h2>
            <form method="POST" action="{{ route('teacher.materials.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold">Sinf</label><select name="school_class_id" class="ps-input mt-1 text-xs">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="text-xs font-bold">Fan</label><select name="subject_id" class="ps-input mt-1 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                </div>
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="col-span-2"><label class="text-xs font-bold">Material nomi *</label><input name="title" required class="ps-input mt-1 text-xs" placeholder="Taqdimot: Nyuton qonunlari"></div>
                    <div>
                        <label class="text-xs font-bold">Fayl turi</label>
                        <select name="file_type" class="ps-input mt-1 text-xs">
                            <option value="pptx">PPTX Slayd</option>
                            <option value="pdf">PDF Konspekt</option>
                            <option value="notes">Doska yozuvi</option>
                            <option value="video">Video dars</option>
                        </select>
                    </div>
                </div>
                <div><label class="text-xs font-bold">Qisqa mazmun (Darsga kelmaganlar uchun)</label><textarea name="summary" rows="2" class="ps-input mt-1 text-xs" placeholder="Asosiy formulalar va uyga mashq izohi..."></textarea></div>
                <button type="submit" class="ps-btn-secondary px-5 py-2.5 text-xs border-indigoBrand text-indigoBrand">Sinf bazasiga saqlash</button>
            </form>
        </div>
    </div>

    <!-- Active Homeworks & Submissions -->
    <div class="ps-card p-5 space-y-4">
        <h2 class="text-base font-extrabold text-ink">Faol Uy Vazifalari va Topshiriqlar</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($homeworks as $hw)
                <div class="p-4 rounded-2xl bg-canvas border border-line space-y-3">
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <span class="text-[11px] font-bold bg-indigoBrand-soft text-indigoBrand-dark px-2.5 py-0.5 rounded-full">{{ $hw->schoolClass?->name }} · {{ $hw->subject?->name }} · {{ strtoupper($hw->media_type) }}</span>
                            <h3 class="text-sm font-extrabold text-ink mt-1.5">{{ $hw->title }}</h3>
                            <p class="text-xs text-ink-muted mt-0.5">{{ $hw->description }}</p>
                        </div>
                        <span class="text-[11px] font-bold text-amberTone shrink-0">Muddat: {{ $hw->deadline?->format('d.m H:i') }}</span>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-line">
                        <div class="text-[11px] font-bold text-ink-muted">Topshirganlar ({{ $hw->submissions->count() }}):</div>
                        @forelse($hw->submissions as $sub)
                            <div class="p-2.5 rounded-xl bg-white border border-line text-xs flex flex-wrap justify-between items-center gap-2">
                                <div>
                                    <span class="font-bold">{{ $sub->student?->full_name }}</span>
                                    @if($sub->is_late)<span class="ml-1 text-[10px] font-bold bg-red-50 text-red-700 px-1.5 py-0.5 rounded">Kechikkan</span>@endif
                                    <div class="text-ink-muted mt-0.5">{{ $sub->content }}</div>
                                </div>
                                <form method="POST" action="{{ route('teacher.homework.grade', $sub) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    <input name="score" type="number" min="0" max="100" value="{{ $sub->score ?? 90 }}" class="ps-input !w-16 py-1 px-2 text-xs font-bold">
                                    <button type="submit" class="bg-indigoBrand text-white px-2.5 py-1.5 rounded-lg text-[11px] font-bold">Baholash</button>
                                </form>
                            </div>
                        @empty
                            <div class="text-xs text-ink-muted">Hali topshirilmagan.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Lesson Materials Repository -->
    <div class="ps-card p-5">
        <h2 class="text-base font-extrabold text-ink mb-3">Interaktiv Doska & Sinf Materiallari Bazasi</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($materials as $mat)
                <div class="p-4 rounded-2xl bg-canvas border border-line space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-[11px] font-extrabold uppercase bg-indigoBrand text-white px-2.5 py-0.5 rounded-lg">{{ $mat->file_type }}</span>
                        <span class="text-xs font-bold text-ink-muted">{{ $mat->schoolClass?->name }} · {{ $mat->subject?->name }}</span>
                    </div>
                    <div class="text-sm font-extrabold text-ink">{{ $mat->title }}</div>
                    <p class="text-xs text-ink-muted">{{ $mat->summary }}</p>
                    <div class="text-[11px] text-ink-muted pt-1">O'qituvchi: {{ $mat->teacher?->name }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
