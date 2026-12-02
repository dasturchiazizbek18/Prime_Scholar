<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\BehaviorTag;
use App\Models\BookingSlot;
use App\Models\CoinTransaction;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\InternalMessage;
use App\Models\LessonMaterial;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function attendance(Request $request)
    {
        $branchId = session('ps_branch_id');
        $classes = SchoolClass::with('branch')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('name')->get();
        $classId = $request->input('class_id', $classes->first()?->id);
        $date = $request->input('date', today()->format('Y-m-d'));

        $students = Student::where('school_class_id', $classId)->orderBy('full_name')->get();
        $records = Attendance::where('school_class_id', $classId)->whereDate('date', $date)->get()->keyBy('student_id');

        return view('teacher.attendance', compact('classes', 'classId', 'date', 'students', 'records'));
    }

    public function saveAttendance(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,sick',
            'reason' => 'nullable|string|max:255',
            'proof' => 'nullable|file|max:4096',
        ]);

        $student = Student::findOrFail($data['student_id']);
        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('medical-proofs', 'public');
        }

        $existing = Attendance::where('student_id', $student->id)->whereDate('date', $data['date'])->first();
        $old = $existing ? ['status' => $existing->status, 'reason' => $existing->reason] : null;

        if ($existing) {
            $existing->update([
                'teacher_id' => Auth::id(),
                'status' => $data['status'],
                'reason' => $data['reason'] ?? $existing->reason,
                'proof_path' => $proofPath ?? $existing->proof_path,
            ]);
            $att = $existing;
        } else {
            $att = Attendance::create([
                'student_id' => $student->id,
                'date' => $data['date'],
                'branch_id' => $student->branch_id,
                'school_class_id' => $student->school_class_id,
                'teacher_id' => Auth::id(),
                'status' => $data['status'],
                'reason' => $data['reason'] ?? null,
                'proof_path' => $proofPath,
            ]);
        }

        AuditService::log('attendance.saved', 'Attendance', $att->id, $old, [
            'student' => $student->full_name, 'status' => $att->status, 'date' => $data['date'],
        ], $student->branch_id);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'attendance' => $att]);
        }

        return back()->with('success', "{$student->full_name} davomati (" . strtoupper($data['status']) . ") saqlandi.");
    }

    public function gradebook(Request $request)
    {
        $branchId = session('ps_branch_id');
        $classes = SchoolClass::with('branch')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $classId = $request->input('class_id', $classes->first()?->id);
        $subjectId = $request->input('subject_id', $subjects->first()?->id);

        $students = Student::where('school_class_id', $classId)->orderBy('full_name')->get();
        $grades = Grade::with(['student', 'subject', 'teacher'])
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->when($subjectId, fn($q) => $q->where('subject_id', $subjectId))
            ->latest('graded_at')->take(40)->get();

        return view('teacher.gradebook', compact('classes', 'subjects', 'classId', 'subjectId', 'students', 'grades'));
    }

    public function storeGrade(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'topic' => 'required|string|max:160',
            'scale_type' => 'required|in:5_point,100_point,letter,rubric',
            'score_input' => 'nullable|string|max:20',
            'rubric_knowledge' => 'nullable|integer|min:0|max:25',
            'rubric_practice' => 'nullable|integer|min:0|max:25',
            'rubric_activity' => 'nullable|integer|min:0|max:25',
            'rubric_presentation' => 'nullable|integer|min:0|max:25',
            'comment' => 'nullable|string|max:400',
        ]);

        $student = Student::findOrFail($data['student_id']);
        $subject = Subject::findOrFail($data['subject_id']);
        $rubric = null;

        if ($data['scale_type'] === 'rubric') {
            $rubric = [
                'Bilim' => (int) ($data['rubric_knowledge'] ?? 22),
                'Amaliyot' => (int) ($data['rubric_practice'] ?? 22),
                'Faollik' => (int) ($data['rubric_activity'] ?? 20),
                'Taqdimot' => (int) ($data['rubric_presentation'] ?? 21),
            ];
            $numeric = array_sum($rubric);
            $display = "{$numeric}/100";
        } elseif ($data['scale_type'] === '5_point') {
            $v = max(1, min(5, (float) ($data['score_input'] ?: 5)));
            $numeric = $v * 20;
            $display = (string) $v;
        } elseif ($data['scale_type'] === 'letter') {
            $letter = strtoupper(trim($data['score_input'] ?: 'A'));
            $map = ['A+' => 98, 'A' => 93, 'B+' => 87, 'B' => 82, 'C+' => 76, 'C' => 70, 'D' => 60, 'F' => 45];
            $numeric = $map[$letter] ?? 85;
            $display = $letter;
        } else {
            $numeric = max(0, min(100, (float) ($data['score_input'] ?: 90)));
            $display = (string) round($numeric);
        }

        $grade = Grade::create([
            'branch_id' => $student->branch_id,
            'school_class_id' => $student->school_class_id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'teacher_id' => Auth::id(),
            'topic' => $data['topic'],
            'scale_type' => $data['scale_type'],
            'score_numeric' => $numeric,
            'score_display' => $display,
            'rubric_json' => $rubric,
            'comment' => $data['comment'] ?? null,
            'graded_at' => now(),
        ]);

        // Auto-award ScholarCoins for strong performance!
        if ($numeric >= 85) {
            $coins = $numeric >= 95 ? 25 : 15;
            $student->increment('scholar_coins', $coins);
            CoinTransaction::create([
                'branch_id' => $student->branch_id,
                'student_id' => $student->id,
                'amount' => $coins,
                'type' => 'earn',
                'source' => 'grade',
                'description' => "{$subject->name}: {$data['topic']} ({$display})",
            ]);
        }

        AuditService::log('grade.created', 'Grade', $grade->id, null, [
            'student' => $student->full_name, 'subject' => $subject->name, 'score' => $display, 'scale' => $data['scale_type'],
        ], $student->branch_id);

        return back()->with('success', "{$student->full_name} ga {$subject->name} fanidan {$display} baho qo'yildi" . ($numeric >= 85 ? " (+ScholarCoins berildi!)" : "."));
    }

    public function deleteGrade(Grade $grade)
    {
        AuditService::log('grade.deleted', 'Grade', $grade->id, [
            'student_id' => $grade->student_id, 'score' => $grade->score_display, 'topic' => $grade->topic,
        ], null, $grade->branch_id);
        $grade->delete();

        return back()->with('success', 'Baho o\'chirildi va Audit Logga yozildi.');
    }

    public function homework()
    {
        $branchId = session('ps_branch_id');
        $classes = SchoolClass::with('branch')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $homeworks = Homework::with(['schoolClass', 'subject', 'submissions.student'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()->get();
        $materials = LessonMaterial::with(['schoolClass', 'subject', 'teacher'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()->get();

        return view('teacher.homework', compact('classes', 'subjects', 'homeworks', 'materials'));
    }

    public function storeHomework(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:180',
            'description' => 'required|string|max:2000',
            'media_type' => 'required|in:text,image,audio,video',
            'media_url' => 'nullable|string|max:255',
            'deadline' => 'required|date',
            'max_score' => 'required|integer|min:5|max:100',
        ]);
        $cls = SchoolClass::findOrFail($data['school_class_id']);
        $hw = Homework::create([...$data, 'branch_id' => $cls->branch_id, 'teacher_id' => Auth::id()]);

        AuditService::log('homework.created', 'Homework', $hw->id, null, ['title' => $hw->title, 'media' => $hw->media_type], $cls->branch_id);
        return back()->with('success', "Uy vazifasi \"{$hw->title}\" sinfga joylandi!");
    }

    public function gradeSubmission(Request $request, HomeworkSubmission $submission)
    {
        $data = $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:400',
        ]);
        $submission->update($data);
        AuditService::log('homework.graded', 'HomeworkSubmission', $submission->id, null, $data);

        return back()->with('success', 'Topshiriq baholandi.');
    }

    public function storeMaterial(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:180',
            'file_type' => 'required|in:pptx,pdf,notes,video',
            'file_url' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:1000',
        ]);
        $cls = SchoolClass::findOrFail($data['school_class_id']);
        $mat = LessonMaterial::create([
            ...$data,
            'branch_id' => $cls->branch_id,
            'teacher_id' => Auth::id(),
            'file_url' => $data['file_url'] ?: '#material-' . time(),
        ]);
        AuditService::log('material.uploaded', 'LessonMaterial', $mat->id, null, ['title' => $mat->title, 'type' => $mat->file_type], $cls->branch_id);

        return back()->with('success', "Dars materiali \"{$mat->title}\" sinf bazasiga yuklandi (darsga kelmaganlar ham ko'ra oladi).");
    }

    public function communication()
    {
        $branchId = session('ps_branch_id');
        $students = Student::with('schoolClass')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('full_name')->get();
        $tags = BehaviorTag::with(['student.schoolClass', 'teacher'])->when($branchId, fn($q) => $q->where('branch_id', $branchId))->latest()->take(20)->get();
        $bookings = BookingSlot::with(['teacher', 'parent', 'student'])->when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('date')->get();
        $messages = InternalMessage::with('sender')->latest()->take(25)->get();

        return view('teacher.communication', compact('students', 'tags', 'bookings', 'messages'));
    }

    public function storeBehaviorTag(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tag' => 'required|string|max:40',
            'polarity' => 'required|in:positive,warning',
            'note' => 'nullable|string|max:255',
        ]);
        $student = Student::findOrFail($data['student_id']);
        $delta = $data['polarity'] === 'positive' ? 15 : -5;

        $bt = BehaviorTag::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'teacher_id' => Auth::id(),
            'tag' => str_starts_with($data['tag'], '#') ? $data['tag'] : '#' . $data['tag'],
            'polarity' => $data['polarity'],
            'coins_delta' => $delta,
            'note' => $data['note'] ?? null,
        ]);

        if ($delta > 0) {
            $student->increment('scholar_coins', $delta);
        } elseif ($student->scholar_coins >= abs($delta)) {
            $student->decrement('scholar_coins', abs($delta));
        }

        CoinTransaction::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'amount' => $delta,
            'type' => $delta >= 0 ? 'earn' : 'spend',
            'source' => 'behavior',
            'description' => "Xulq-atvor tegi: {$bt->tag}",
        ]);

        AuditService::log('behavior.tagged', 'BehaviorTag', $bt->id, null, [
            'student' => $student->full_name, 'tag' => $bt->tag, 'coins' => $delta,
        ], $student->branch_id);

        return back()->with('success', "{$student->full_name} ga {$bt->tag} tegi qo'yildi ({$delta} ScholarCoins).");
    }

    public function storeBookingSlot(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|string|max:10',
            'end_time' => 'required|string|max:10',
            'mode' => 'required|in:online,offline',
            'meeting_link' => 'nullable|string|max:255',
        ]);
        $user = Auth::user();
        $slot = BookingSlot::create([
            ...$data,
            'branch_id' => $user->branch_id ?? 1,
            'teacher_id' => $user->id,
            'status' => 'available',
            'meeting_link' => $data['mode'] === 'online' ? ($data['meeting_link'] ?: 'https://meet.primescholar.uz/room-' . rand(100, 999)) : null,
        ]);
        AuditService::log('booking.slot_opened', 'BookingSlot', $slot->id, null, $data, $slot->branch_id);

        return back()->with('success', 'Ota-onalar bilan individual suhbat vaqti ochildi!');
    }

    public function storeMessage(Request $request)
    {
        $data = $request->validate([
            'channel' => 'required|in:metodbirlashma,management,announcements',
            'title' => 'nullable|string|max:140',
            'body' => 'required|string|max:1500',
            'is_urgent' => 'nullable|boolean',
        ]);
        $msg = InternalMessage::create([
            'branch_id' => Auth::user()?->branch_id,
            'sender_id' => Auth::id(),
            'channel' => $data['channel'],
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
            'is_urgent' => (bool) ($data['is_urgent'] ?? false),
        ]);
        AuditService::log('chat.message_sent', 'InternalMessage', $msg->id, null, ['channel' => $msg->channel]);

        return back()->with('success', 'Xabar ichki kanalga yuborildi.');
    }
}
