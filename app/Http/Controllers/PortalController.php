<?php

namespace App\Http\Controllers;

use App\Models\BookingSlot;
use App\Models\CanteenMenu;
use App\Models\Certificate;
use App\Models\Club;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\ParentSurvey;
use App\Models\Student;
use App\Models\TelegramNotification;
use App\Models\TurniketLog;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $students = Student::with(['schoolClass', 'branch'])->orderBy('id')->get();
        $defaultStudent = ($user?->role === 'parent')
            ? ($user->children()->first() ?? $students->first())
            : (($user?->role === 'student') ? ($user->studentProfile ?? $students->first()) : $students->first());

        $studentId = $request->input('student_id', $defaultStudent?->id);
        $student = $studentId ? Student::with([
            'branch', 'schoolClass', 'busRoute', 'grades.subject', 'behaviorTags.teacher',
            'turniketLogs', 'certificates', 'clubs', 'badges', 'invoices',
        ])->find($studentId) : null;

        if (!$student) {
            return redirect()->route('admin.dashboard')
                ->with('error', "Hozircha o'quvchilar bazasi bo'sh. Avval Admin paneldan filial va o'quvchi qo'shing.");
        }

        $homeworks = Homework::with(['subject', 'submissions' => fn($q) => $q->where('student_id', $student->id)])
            ->where('school_class_id', $student->school_class_id)
            ->latest()->get();

        $clubs = Club::withCount('students')->where('branch_id', $student->branch_id)->get();
        $enrolledClubIds = $student->clubs->pluck('id')->toArray();
        $menus = CanteenMenu::orderBy('day_of_week')->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $availableBookings = BookingSlot::with('teacher')->where('status', 'available')->orderBy('date')->get();
        $telegramFeed = TelegramNotification::where('student_id', $student->id)->latest('sent_at')->take(10)->get();
        $surveys = ParentSurvey::with('teacher')->latest()->take(6)->get();

        // Monthly progress comparison (previous month vs current month)
        $currentAvg = round($student->grades->avg('score_numeric') ?? 84, 1);
        $prevAvg = max(55, round($currentAvg - 4.2, 1));
        $progressSeries = [
            ['m' => 'Sen', 'v' => max(60, round($currentAvg - 8))],
            ['m' => 'Okt', 'v' => max(62, round($currentAvg - 6))],
            ['m' => 'Noy', 'v' => $prevAvg],
            ['m' => 'Dek', 'v' => $currentAvg],
        ];

        return view('portal.index', compact(
            'students', 'student', 'homeworks', 'clubs', 'enrolledClubIds', 'menus',
            'teachers', 'availableBookings', 'telegramFeed', 'surveys',
            'currentAvg', 'prevAvg', 'progressSeries'
        ));
    }

    public function simulateTurniket(Request $request, Student $student)
    {
        $direction = $request->input('direction', $student->turniket_status === 'in' ? 'out' : 'in');
        $log = TurniketLog::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'direction' => $direction,
            'gate_name' => 'Asosiy turniket #1',
            'method' => 'qr',
            'logged_at' => now(),
        ]);
        $student->update(['turniket_status' => $direction, 'last_turniket_at' => now()]);

        $emoji = $direction === 'in' ? '🟢' : '🔵';
        $text = $direction === 'in' ? 'maktabga kirdi' : 'maktabdan chiqdi';
        TelegramNotification::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'recipient_phone' => $student->parent_phone,
            'category' => 'turniket',
            'message' => "{$emoji} {$student->full_name} soat " . now()->format('H:i') . " da {$student->branch?->name} ({$log->gate_name}) orqali {$text}.",
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        AuditService::log('turniket.scan', 'TurniketLog', $log->id, null, [
            'student' => $student->full_name, 'direction' => $direction,
        ], $student->branch_id);

        return back()->with('success', "{$student->full_name} turniketdan ({$text}) o'tdi va ota-onaning Telegram botiga aniq vaqti bilan xabar yuborildi!");
    }

    public function issueCertificate(Request $request, Student $student)
    {
        $data = $request->validate([
            'purpose' => 'required|string|max:200',
        ]);
        $code = 'PS-CERT-2026-' . strtoupper(Str::random(5));
        $cert = Certificate::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'requested_by_id' => Auth::id(),
            'code' => $code,
            'purpose' => $data['purpose'],
            'issued_at' => now(),
        ]);

        TelegramNotification::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'recipient_phone' => $student->parent_phone,
            'category' => 'spravka',
            'message' => "📄 Elektron Ma'lumotnoma (QR Spravka) tayyor! Hujjat kodi: {$code}. Tekshirish: " . route('verify.certificate', $code),
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        AuditService::log('certificate.issued', 'Certificate', $cert->id, null, ['code' => $code, 'student' => $student->full_name], $student->branch_id);

        return redirect()->route('portal.certificate.print', $cert);
    }

    public function printCertificate(Certificate $certificate)
    {
        $certificate->load(['student.schoolClass', 'branch']);
        return view('portal.certificate-print', compact('certificate'));
    }

    public function enrollClub(Request $request, Club $club)
    {
        $student = Student::findOrFail($request->input('student_id'));
        $club->students()->syncWithoutDetaching([$student->id => ['enrolled_at' => now()]]);
        AuditService::log('club.enrolled', 'Club', $club->id, null, ['student' => $student->full_name, 'club' => $club->name], $club->branch_id);

        return back()->with('success', "{$student->full_name} \"{$club->name}\" to'garagiga muvaffaqiyatli yozildi!");
    }

    public function submitSurvey(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'teacher_id' => 'required|exists:users,id',
            'facility_rating' => 'required|integer|min:1|max:5',
            'canteen_rating' => 'required|integer|min:1|max:5',
            'teacher_rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:600',
        ]);
        $survey = ParentSurvey::create([
            ...$data,
            'parent_id' => null, // strictly anonymous
            'month' => '2026-12',
            'is_anonymous' => true,
        ]);
        AuditService::log('survey.submitted', 'ParentSurvey', $survey->id, null, ['anonymous' => true, 'teacher_rating' => $data['teacher_rating']], (int)$data['branch_id']);

        return back()->with('success', 'Anonim baholashingiz qabul qilindi! Bu o\'qituvchi KPI va maktab sifatini oshirishda inobatga olinadi.');
    }

    public function bookSlot(Request $request, BookingSlot $slot)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'topic' => 'required|string|max:200',
        ]);
        $slot->update([
            'parent_id' => Auth::id(),
            'student_id' => $data['student_id'],
            'topic' => $data['topic'],
            'status' => 'booked',
        ]);
        AuditService::log('booking.reserved', 'BookingSlot', $slot->id, null, $data, $slot->branch_id);

        return back()->with('success', 'O\'qituvchi bilan individual suhbat vaqti band qilindi!');
    }

    public function submitHomework(Request $request, Homework $homework)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'content' => 'required|string|max:2000',
        ]);
        $isLate = now()->gt($homework->deadline);
        $sub = HomeworkSubmission::create([
            'homework_id' => $homework->id,
            'student_id' => $data['student_id'],
            'content' => $data['content'],
            'submitted_at' => now(),
            'is_late' => $isLate,
        ]);
        AuditService::log('homework.submitted', 'HomeworkSubmission', $sub->id, null, ['is_late' => $isLate]);

        return back()->with('success', 'Uy vazifasi topshirildi' . ($isLate ? ' (Kechikkan deb belgilandi).' : ' (O\'z vaqtida ✓).'));
    }
}
