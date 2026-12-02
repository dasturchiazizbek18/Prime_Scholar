<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\InternalMessage;
use App\Models\Room;
use App\Models\ScheduleSlot;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Substitution;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public const DAYS = [
        1 => 'Dushanba', 2 => 'Seshanba', 3 => 'Chorshanba',
        4 => 'Payshanba', 5 => 'Juma', 6 => 'Shanba',
    ];

    public const PERIODS = [
        1 => ['08:30', '09:15'],
        2 => ['09:25', '10:10'],
        3 => ['10:25', '11:10'],
        4 => ['11:20', '12:05'],
        5 => ['12:45', '13:30'],
        6 => ['13:40', '14:25'],
    ];

    public function index(Request $request)
    {
        $branchId = session('ps_branch_id');
        $selectedClassId = $request->input('class_id');

        $classes = SchoolClass::with('branch')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('name')->get();

        $slots = ScheduleSlot::with(['schoolClass', 'subject', 'teacher', 'room'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($selectedClassId, fn($q) => $q->where('school_class_id', $selectedClassId))
            ->orderBy('day_of_week')->orderBy('period_number')
            ->get();

        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $rooms = Room::when($branchId, fn($q) => $q->where('branch_id', $branchId))->orderBy('name')->get();
        $branches = Branch::all();

        $substitutions = Substitution::with(['scheduleSlot.schoolClass', 'scheduleSlot.subject', 'absentTeacher', 'substituteTeacher'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()->get()
            ->map(function ($sub) use ($teachers) {
                // Automatically compute free teachers at that exact day & period
                $slot = $sub->scheduleSlot;
                if ($slot) {
                    $busyIds = ScheduleSlot::where('day_of_week', $slot->day_of_week)
                        ->where('period_number', $slot->period_number)
                        ->pluck('teacher_id')->toArray();
                    $busyIds[] = $sub->absent_teacher_id;
                    $sub->free_teachers = $teachers->whereNotIn('id', $busyIds)->values();
                } else {
                    $sub->free_teachers = collect();
                }
                return $sub;
            });

        return view('admin.schedule', [
            'days' => self::DAYS,
            'periods' => self::PERIODS,
            'classes' => $classes,
            'selectedClassId' => $selectedClassId,
            'slots' => $slots,
            'teachers' => $teachers,
            'subjects' => $subjects,
            'rooms' => $rooms,
            'branches' => $branches,
            'substitutions' => $substitutions,
        ]);
    }

    public function autoGenerate(Request $request)
    {
        $branchId = $request->input('branch_id') ?: session('ps_branch_id') ?: Branch::first()?->id;
        $classes = SchoolClass::withCount('students')->where('branch_id', $branchId)->get();
        $rooms = Room::where('branch_id', $branchId)->where('is_available', true)->get();
        $teachers = User::where('role', 'teacher')->get();
        $subjects = Subject::all();

        if ($classes->isEmpty() || $rooms->isEmpty() || $teachers->isEmpty()) {
            return back()->with('error', 'Auto-Scheduler uchun filialda sinf, xona va o\'qituvchilar mavjud bo\'lishi kerak.');
        }

        $created = 0;
        foreach ($classes as $cls) {
            foreach ([1, 2, 3, 4, 5] as $day) {
                foreach ([1, 2, 3, 4] as $period) {
                    // Skip if class already has a lesson at this slot
                    $classBusy = ScheduleSlot::where('school_class_id', $cls->id)
                        ->where('day_of_week', $day)->where('period_number', $period)->exists();
                    if ($classBusy) {
                        continue;
                    }

                    // Find a conflict-free teacher
                    $busyTeacherIds = ScheduleSlot::where('day_of_week', $day)
                        ->where('period_number', $period)->pluck('teacher_id')->toArray();
                    $freeTeacher = $teachers->whereNotIn('id', $busyTeacherIds)->shuffle()->first();
                    if (!$freeTeacher) {
                        continue;
                    }

                    // Find a conflict-free room with enough capacity
                    $busyRoomIds = ScheduleSlot::where('day_of_week', $day)
                        ->where('period_number', $period)->pluck('room_id')->toArray();
                    $freeRoom = $rooms->whereNotIn('id', $busyRoomIds)
                        ->first(fn($r) => $r->capacity >= max(10, $cls->students_count));
                    if (!$freeRoom) {
                        continue;
                    }

                    // Match subject to teacher specialty if possible
                    $subject = $subjects->first(fn($s) => str_contains(strtolower($s->name), strtolower(explode(' ', (string)$freeTeacher->subject_specialty)[0])))
                        ?? $subjects->random();

                    ScheduleSlot::create([
                        'branch_id' => $branchId,
                        'school_class_id' => $cls->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $freeTeacher->id,
                        'room_id' => $freeRoom->id,
                        'day_of_week' => $day,
                        'period_number' => $period,
                        'start_time' => self::PERIODS[$period][0],
                        'end_time' => self::PERIODS[$period][1],
                    ]);
                    $created++;
                }
            }
        }

        AuditService::log('schedule.auto_generated', 'ScheduleSlot', null, null, [
            'branch_id' => $branchId, 'slots_created' => $created, 'conflicts' => 0,
        ], (int)$branchId);

        return back()->with('success', "Auto-Scheduler muvaffaqiyatli yakunlandi: {$created} ta konfliktsiz dars jadvalga qo'shildi!");
    }

    public function storeSlot(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'day_of_week' => 'required|integer|min:1|max:6',
            'period_number' => 'required|integer|min:1|max:6',
        ]);

        // Conflict checks: teacher, room, class
        $teacherConflict = ScheduleSlot::where('teacher_id', $data['teacher_id'])
            ->where('day_of_week', $data['day_of_week'])->where('period_number', $data['period_number'])->exists();
        if ($teacherConflict) {
            return back()->with('error', 'Konflikt: Tanlangan o\'qituvchi shu vaqtda boshqa sinfda dars bermoqda!');
        }
        $roomConflict = ScheduleSlot::where('room_id', $data['room_id'])
            ->where('day_of_week', $data['day_of_week'])->where('period_number', $data['period_number'])->exists();
        if ($roomConflict) {
            return back()->with('error', 'Konflikt: Tanlangan xona shu vaqtda band!');
        }
        $classConflict = ScheduleSlot::where('school_class_id', $data['school_class_id'])
            ->where('day_of_week', $data['day_of_week'])->where('period_number', $data['period_number'])->exists();
        if ($classConflict) {
            return back()->with('error', 'Konflikt: Ushbu sinfning shu soatda darsi allaqachon bor!');
        }

        $cls = SchoolClass::findOrFail($data['school_class_id']);
        $slot = ScheduleSlot::create([
            ...$data,
            'branch_id' => $cls->branch_id,
            'start_time' => self::PERIODS[$data['period_number']][0],
            'end_time' => self::PERIODS[$data['period_number']][1],
        ]);
        AuditService::log('schedule.slot_created', 'ScheduleSlot', $slot->id, null, $data, $cls->branch_id);

        return back()->with('success', 'Dars jadvalga konfliktsiz qo\'shildi.');
    }

    public function deleteSlot(ScheduleSlot $slot)
    {
        AuditService::log('schedule.slot_deleted', 'ScheduleSlot', $slot->id, $slot->toArray(), null, $slot->branch_id);
        $slot->delete();
        return back()->with('success', 'Dars jadvaldan olib tashlandi.');
    }

    public function createSubstitution(Request $request)
    {
        $data = $request->validate([
            'schedule_slot_id' => 'required|exists:schedule_slots,id',
            'date' => 'required|date',
            'extra_pay' => 'required|integer|min:20000',
            'reason' => 'required|string|max:200',
        ]);
        $slot = ScheduleSlot::findOrFail($data['schedule_slot_id']);

        $sub = Substitution::create([
            'branch_id' => $slot->branch_id,
            'schedule_slot_id' => $slot->id,
            'date' => $data['date'],
            'absent_teacher_id' => $slot->teacher_id,
            'status' => 'open',
            'extra_pay' => $data['extra_pay'],
            'reason' => $data['reason'],
        ]);
        AuditService::log('substitution.opened', 'Substitution', $sub->id, null, $sub->toArray(), $slot->branch_id);

        return back()->with('success', 'Zamena so\'rovi ochildi va bo\'sh o\'qituvchilar avtomatik topildi!');
    }

    public function assignSubstitution(Request $request, Substitution $substitution)
    {
        $data = $request->validate([
            'substitute_teacher_id' => 'required|exists:users,id',
        ]);
        $subTeacher = User::findOrFail($data['substitute_teacher_id']);

        $old = ['status' => $substitution->status, 'substitute_teacher_id' => $substitution->substitute_teacher_id];
        $substitution->update([
            'substitute_teacher_id' => $subTeacher->id,
            'status' => 'assigned',
        ]);

        // Automatically add extra lesson pay to teacher's monthly bonus!
        $subTeacher->increment('bonus_amount', $substitution->extra_pay);

        InternalMessage::create([
            'branch_id' => $substitution->branch_id,
            'sender_id' => Auth::id() ?? $subTeacher->id,
            'channel' => 'management',
            'title' => "Zamena tayinlandi: {$subTeacher->name}",
            'body' => "{$substitution->date->format('d.m.Y')} sanasidagi dars uchun {$subTeacher->name} zamena sifatida tayinlandi. +" . number_format($substitution->extra_pay, 0, '.', ' ') . " so'm bonus maoshiga avtomatik qo'shildi.",
            'is_urgent' => false,
        ]);

        AuditService::log('substitution.assigned', 'Substitution', $substitution->id, $old, [
            'status' => 'assigned',
            'substitute_teacher' => $subTeacher->name,
            'extra_pay_added' => $substitution->extra_pay,
        ], $substitution->branch_id);

        return back()->with('success', "{$subTeacher->name} zamena qilib tayinlandi va +" . number_format($substitution->extra_pay, 0, '.', ' ') . " so'm bonus maoshiga qo'shildi!");
    }
}
