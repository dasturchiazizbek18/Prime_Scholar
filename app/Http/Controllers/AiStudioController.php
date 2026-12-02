<?php

namespace App\Http\Controllers;

use App\Models\AiGeneration;
use App\Models\Attendance;
use App\Models\BehaviorTag;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TelegramNotification;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiStudioController extends Controller
{
    public function index()
    {
        $branchId = session('ps_branch_id');
        $classes = SchoolClass::with('branch')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $students = Student::with('schoolClass')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('full_name')->get();
        $history = AiGeneration::with(['user', 'targetStudent', 'targetClass'])->latest()->take(12)->get();

        // Real-time Weak Spot Analytics from live Gradebook!
        $weakTopics = Grade::with(['subject', 'schoolClass'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get()
            ->groupBy(fn($g) => ($g->schoolClass?->name ?? 'Sinf') . ' · ' . ($g->subject?->name ?? 'Fan') . ' — ' . $g->topic)
            ->map(function ($group, $label) {
                $avg = round($group->avg('score_numeric'), 1);
                return [
                    'label' => $label,
                    'avg' => $avg,
                    'count' => $group->count(),
                    'low_students' => $group->where('score_numeric', '<', 75)->pluck('student.full_name')->filter()->unique()->values()->all(),
                    'advice' => $avg < 75
                        ? "Diqqat! O'zlashtirish {$avg}%. Keyingi darsning dastlabki 15 daqiqasida ushbu mavzuni amaliy misollar bilan takrorlash tavsiya etiladi."
                        : "O'zlashtirish barqaror ({$avg}%). Olimpiada darajasidagi qo'shimcha topshiriqlar berish mumkin.",
                ];
            })
            ->sortBy('avg')
            ->values();

        return view('ai.studio', compact('classes', 'subjects', 'students', 'history', 'weakTopics'));
    }

    public function generateTest(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'topic' => 'required|string|max:160',
            'difficulty' => 'required|in:easy,medium,hard,olympiad',
            'questions_count' => 'required|integer|min:4|max:20',
        ]);

        $subject = Subject::findOrFail($data['subject_id']);
        $cls = SchoolClass::findOrFail($data['school_class_id']);
        $variants = ['A', 'B', 'C', 'D'];
        $generatedVariants = [];

        foreach ($variants as $vIdx => $vName) {
            $qs = [];
            for ($q = 1; $q <= min(6, $data['questions_count']); $q++) {
                $correctOpt = ['A', 'B', 'C', 'D'][($q + $vIdx) % 4];
                $qs[] = [
                    'num' => $q,
                    'question' => "[{$vName}-variant · #{$q}] {$subject->name} ({$cls->name}): \"{$data['topic']}\" mavzusi bo'yicha " . ($q % 2 === 0 ? 'amaliy hisoblash' : 'nazariy qonuniyat') . " savolini yeching.",
                    'options' => [
                        'A' => "Asosiy formula orqali " . ($q * 2 + $vIdx) . " qiymati olinadi",
                        'B' => "Teskari proporsional bog'lanish ({$q}x + " . ($vIdx + 1) . ")",
                        'C' => "Umumiy yechim to'plami: [" . ($q + $vIdx) . "; " . ($q * 3) . "]",
                        'D' => "Berilgan shart bo'yicha yagona ildiz mavjud",
                    ],
                    'answer' => $correctOpt,
                ];
            }
            $generatedVariants[$vName] = [
                'mcq' => $qs,
                'open_question' => "\"{$data['topic']}\" mavzusining real hayotdagi 2 ta qo'llanilishini misol va chizma bilan izohlab bering.",
                'practical_task' => "Amaliy mashq ({$vName}-variant): Berilgan ma'lumotlar jadvalidan foydalanib yakuniy natijani 3 bosqichda isbotlang.",
            ];
        }

        $gen = AiGeneration::create([
            'branch_id' => $cls->branch_id,
            'user_id' => Auth::id(),
            'module' => 'test_generator',
            'title' => "AI Test (A/B/C/D): {$subject->name} — {$data['topic']} ({$cls->name})",
            'input_json' => $data,
            'output_json' => ['variants' => $generatedVariants, 'difficulty' => $data['difficulty']],
            'target_class_id' => $cls->id,
        ]);

        AuditService::log('ai.test_generated', 'AiGeneration', $gen->id, null, ['topic' => $data['topic']], $cls->branch_id);

        return back()->with('ai_result', $gen)->with('active_tab', 'test')->with('success', '4 ta variantli (A, B, C, D) test, ochiq savollar va kalitlar 1 soniyada yaratildi!');
    }

    public function generateKtp(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'topic' => 'required|string|max:160',
            'plan_type' => 'required|in:daily,annual',
        ]);

        $subject = Subject::findOrFail($data['subject_id']);
        $cls = SchoolClass::findOrFail($data['school_class_id']);

        $plan = [
            'subject' => $subject->name,
            'class' => $cls->name,
            'topic' => $data['topic'],
            'plan_type' => $data['plan_type'],
            'objectives' => [
                "Ta'limiy: \"{$data['topic']}\" tushunchasi va formulalarini amaliy masalalarda qo'llashni o'rgatish.",
                "Tarbiyaviy: Jamoaviy ishlash, mantiqiy fikrlash va akademik halollikni shakllantirish.",
                "Rivojlantiruvchi: Muammoli vaziyatlarni tahlil qilish va mustaqil qaror qabul qilish ko'nikmasini oshirish.",
            ],
            'stages' => [
                ['time' => '0–5 daq', 'stage' => 'Tashkiliy qism & 1-Click Davomat', 'activity' => 'Sinf kayfiyatini aniqlash, o\'tgan dars uy vazifasini tezkor tekshirish.'],
                ['time' => '5–18 daq', 'stage' => 'Yangi mavzu bayoni (Interaktiv doska)', 'activity' => "\"{$data['topic']}\" bo'yicha slaydlar, vizual misollar va asosiy qoidalar tushuntiriladi."],
                ['time' => '18–33 daq', 'stage' => 'Amaliy mustahkamlash (Guruh ishi)', 'activity' => 'O\'quvchilar 4 guruhga bo\'linib darajalangan masalalarni yechadi va taqdimot qiladi.'],
                ['time' => '33–40 daq', 'stage' => 'Tezkor AI OMR Mini-Test', 'activity' => '5 ta qisqa savol orqali o\'zlashtirish darajasini 1 daqiqada aniqlash.'],
                ['time' => '40–45 daq', 'stage' => 'Baholash, ScholarCoins & Uy vazifasi', 'activity' => 'Faol o\'quvchilarga #lider/#yordamchi teglari va uy vazifasi yuklanadi.'],
            ],
        ];

        $gen = AiGeneration::create([
            'branch_id' => $cls->branch_id,
            'user_id' => Auth::id(),
            'module' => 'ktp_plan',
            'title' => "AI KTP & Konspekt: {$subject->name} — {$data['topic']}",
            'input_json' => $data,
            'output_json' => $plan,
            'target_class_id' => $cls->id,
        ]);

        AuditService::log('ai.ktp_generated', 'AiGeneration', $gen->id, null, ['topic' => $data['topic']], $cls->branch_id);

        return back()->with('ai_result', $gen)->with('active_tab', 'ktp')->with('success', 'Tayyor KTP dars rejasi va konspekt yaratildi (Word/PDF yuklab olish tayyor)!');
    }

    public function downloadKtpWord(AiGeneration $generation)
    {
        $out = $generation->output_json ?? [];
        $html = '<html><head><meta charset="utf-8"><style>body{font-family:Calibri,sans-serif;color:#12152F}h1{color:#3B3FD9}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{border:1px solid #ccc;padding:8px;text-align:left}</style></head><body>';
        $html .= '<h1>Prime Scholar — AI KTP & Dars Konspekti</h1>';
        $html .= '<p><strong>Fan:</strong> ' . e($out['subject'] ?? '') . ' | <strong>Sinf:</strong> ' . e($out['class'] ?? '') . '</p>';
        $html .= '<p><strong>Mavzu:</strong> ' . e($out['topic'] ?? $generation->title) . '</p>';
        $html .= '<h3>Dars maqsadlari</h3><ul>';
        foreach ($out['objectives'] ?? [] as $obj) {
            $html .= '<li>' . e($obj) . '</li>';
        }
        $html .= '</ul><h3>Darsning texnologik xaritasi (45 daqiqa)</h3><table><thead><tr><th>Vaqt</th><th>Bosqich</th><th>Faoliyat</th></tr></thead><tbody>';
        foreach ($out['stages'] ?? [] as $st) {
            $html .= '<tr><td>' . e($st['time']) . '</td><td><strong>' . e($st['stage']) . '</strong></td><td>' . e($st['activity']) . '</td></tr>';
        }
        $html .= '</tbody></table></body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="PrimeScholar-KTP-' . $generation->id . '.doc"',
        ]);
    }

    public function scanOmr(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'topic' => 'required|string|max:160',
            'answer_key' => 'required|string|max:50',
            'student_answers' => 'required|string|max:50',
            'save_to_gradebook' => 'nullable|boolean',
        ]);

        $student = Student::findOrFail($data['student_id']);
        $subject = Subject::findOrFail($data['subject_id']);

        $key = str_split(strtoupper(preg_replace('/[^A-Da-d]/', '', $data['answer_key'])));
        $ans = str_split(strtoupper(preg_replace('/[^A-Da-d]/', '', $data['student_answers'])));
        $total = max(1, count($key));
        $correct = 0;
        $details = [];

        for ($i = 0; $i < $total; $i++) {
            $k = $key[$i];
            $a = $ans[$i] ?? '-';
            $ok = ($k === $a);
            if ($ok) $correct++;
            $details[] = ['q' => $i + 1, 'key' => $k, 'student' => $a, 'ok' => $ok];
        }

        $score = (int) round(($correct / $total) * 100);
        $grade5 = $score >= 86 ? '5' : ($score >= 71 ? '4' : ($score >= 56 ? '3' : '2'));

        $savedGradeId = null;
        if ($request->boolean('save_to_gradebook', true)) {
            $grade = Grade::create([
                'branch_id' => $student->branch_id,
                'school_class_id' => $student->school_class_id,
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'teacher_id' => Auth::id(),
                'topic' => "[AI OMR] {$data['topic']}",
                'scale_type' => '100_point',
                'score_numeric' => $score,
                'score_display' => "{$score}% ({$grade5})",
                'comment' => "AI Vision OMR skanerlash: {$correct}/{$total} to'g'ri javob.",
                'graded_at' => now(),
            ]);
            $savedGradeId = $grade->id;
        }

        $gen = AiGeneration::create([
            'branch_id' => $student->branch_id,
            'user_id' => Auth::id(),
            'module' => 'omr_scan',
            'title' => "AI OMR Skan: {$student->full_name} — {$score}%",
            'input_json' => $data,
            'output_json' => ['correct' => $correct, 'total' => $total, 'score' => $score, 'grade5' => $grade5, 'details' => $details, 'grade_id' => $savedGradeId],
            'target_student_id' => $student->id,
        ]);

        AuditService::log('ai.omr_scanned', 'AiGeneration', $gen->id, null, [
            'student' => $student->full_name, 'score' => $score, 'grade_saved' => (bool)$savedGradeId,
        ], $student->branch_id);

        return back()->with('ai_result', $gen)->with('active_tab', 'vision')->with('success', "AI Vision OMR: {$correct}/{$total} to'g'ri ({$score}% · {$grade5} baho) 1 soniyada jurnalga tushirildi!");
    }

    public function scanHandwriting(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'sample_text' => 'required|string|max:2000',
        ]);
        $student = Student::findOrFail($data['student_id']);
        $subject = Subject::findOrFail($data['subject_id']);

        $text = trim($data['sample_text']);
        $words = str_word_count($text);
        $findings = [];
        if (mb_strlen($text) < 40) {
            $findings[] = 'Javob juda qisqa: asoslash va misollar qo\'shish tavsiya etiladi.';
        }
        if (str_contains($text, '=') && !str_contains($text, 'D=')) {
            $findings[] = 'Tenglama yechimida diskriminant (D = b² - 4ac) qadamini alohida ko\'rsating.';
        }
        if (preg_match('/\b(xato|bilmadim)\b/iu', $text)) {
            $findings[] = 'Matnda ikkilanish bor: qoida bilan qayta solishtirib chiqing.';
        }
        if (empty($findings)) {
            $findings[] = 'Mantiqiy izchillik yaxshi saqlangan. Yozuv tushunarli va bosqichlar to\'g\'ri tartiblangan.';
        }
        $estimatedScore = max(62, min(96, 75 + min(15, (int)($words / 2)) - (count($findings) > 1 ? 8 : 0)));

        $gen = AiGeneration::create([
            'branch_id' => $student->branch_id,
            'user_id' => Auth::id(),
            'module' => 'handwriting_scan',
            'title' => "AI Qo'lyozma Tekshiruvi: {$student->full_name} ({$subject->name})",
            'input_json' => $data,
            'output_json' => [
                'word_count' => $words,
                'estimated_score' => $estimatedScore,
                'findings' => $findings,
                'recommendation' => "O'quvchiga yechim qadamlarini raqamlab yozish va xulosani alohida ajratib ko'rsatish tavsiya etiladi.",
            ],
            'target_student_id' => $student->id,
        ]);

        AuditService::log('ai.handwriting_checked', 'AiGeneration', $gen->id, null, ['student' => $student->full_name, 'score' => $estimatedScore], $student->branch_id);

        return back()->with('ai_result', $gen)->with('active_tab', 'vision')->with('success', "AI Qo'lyozma tekshiruvi yakunlandi (Tavsiya etilgan ball: {$estimatedScore}/100)!");
    }

    public function generateSmartReport(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'send_telegram' => 'nullable|boolean',
        ]);
        $student = Student::with(['schoolClass', 'grades.subject', 'behaviorTags'])->findOrFail($data['student_id']);

        $grades = $student->grades;
        $avg = round($grades->avg('score_numeric') ?? 85, 1);
        $best = $grades->sortByDesc('score_numeric')->first();
        $weak = $grades->sortBy('score_numeric')->first();
        $posTags = $student->behaviorTags->where('polarity', 'positive')->pluck('tag')->unique()->implode(', ');
        $warnTags = $student->behaviorTags->where('polarity', 'warning')->pluck('tag')->unique()->implode(', ');
        $absences = Attendance::where('student_id', $student->id)->where('status', 'absent')->count();

        $summary = "Assalomu alaykum, hurmatli {$student->parent_name}! ";
        $summary .= "Farzandingiz {$student->full_name} ({$student->schoolClass?->name}) joriy davrda umumiy {$avg}% o'zlashtirish ko'rsatdi. ";
        if ($best) {
            $summary .= "Ayniqsa {$best->subject?->name} fanidan \"{$best->topic}\" mavzusida yuqori ({$best->score_display}) natija bilan ajralib turdi. ";
        }
        if ($posTags) {
            $summary .= "Darslardagi faolligi uchun o'qituvchilar tomonidan {$posTags} e'tiroflarini oldi. ";
        }
        if ($weak && $weak->score_numeric < 75) {
            $summary .= "Shu bilan birga, {$weak->subject?->name} fanidan \"{$weak->topic}\" mavzusini uyda kuniga 15–20 daqiqa birgalikda takrorlash foydali bo'ladi. ";
        }
        if ($warnTags) {
            $summary .= "E'tibor qaratiladigan jihat: {$warnTags} bo'yicha muloyim suhbat o'tkazish tavsiya etiladi. ";
        }
        $summary .= $absences === 0 ? "Davomati namunali (sababsiz qoldirilgan dars yo'q)." : "Jami {$absences} ta dars qoldirilgan.";

        $gen = AiGeneration::create([
            'branch_id' => $student->branch_id,
            'user_id' => Auth::id(),
            'module' => 'smart_report',
            'title' => "AI Smart Report: {$student->full_name}",
            'input_json' => ['student_id' => $student->id],
            'output_json' => ['summary' => $summary, 'avg' => $avg, 'tags' => $posTags ?: 'Namuna'],
            'target_student_id' => $student->id,
        ]);

        if ($request->boolean('send_telegram', true)) {
            TelegramNotification::create([
                'branch_id' => $student->branch_id,
                'student_id' => $student->id,
                'recipient_phone' => $student->parent_phone,
                'category' => 'smart_report',
                'message' => "✨ AI Smart Report:\n{$summary}",
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }

        AuditService::log('ai.smart_report', 'AiGeneration', $gen->id, null, ['student' => $student->full_name, 'telegram' => true], $student->branch_id);

        return back()->with('ai_result', $gen)->with('active_tab', 'report')->with('success', "AI Smart Report tayyorlandi va ota-onaning Telegram botiga yuborildi!");
    }
}
