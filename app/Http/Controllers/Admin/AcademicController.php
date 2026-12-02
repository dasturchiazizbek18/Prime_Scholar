<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\BusRoute;
use App\Models\Quarter;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index()
    {
        $branchId = session('ps_branch_id');

        $branches = Branch::withCount(['students', 'classes', 'rooms'])->orderBy('id')->get();
        $academicYears = AcademicYear::with('quarters')->orderByDesc('is_current')->get();
        $rooms = Room::with('branch')->withCount('scheduleSlots')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('branch_id')->get();
        $classes = SchoolClass::with(['branch', 'homeroomTeacher', 'room'])->withCount('students')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('branch_id')->get();
        $students = Student::with(['branch', 'schoolClass', 'busRoute'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $busRoutes = BusRoute::all();

        return view('admin.branches', compact(
            'branches', 'academicYears', 'rooms', 'classes', 'students', 'teachers', 'busRoutes'
        ));
    }

    public function storeBranch(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:20|unique:branches,code',
            'city' => 'required|string|max:60',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:40',
            'director_name' => 'nullable|string|max:120',
            'capacity' => 'required|integer|min:30|max:5000',
            'monthly_fee_default' => 'required|integer|min:100000',
        ]);
        $branch = Branch::create($data);
        AuditService::log('branch.created', 'Branch', $branch->id, null, $data, $branch->id);

        return back()->with('success', "Yangi filial \"{$branch->name}\" muvaffaqiyatli qo'shildi.");
    }

    public function toggleBranch(Branch $branch)
    {
        $old = ['is_active' => $branch->is_active];
        $branch->update(['is_active' => !$branch->is_active]);
        AuditService::log('branch.toggled', 'Branch', $branch->id, $old, ['is_active' => $branch->is_active], $branch->id);

        return back()->with('success', "Filial holati yangilandi.");
    }

    public function activateQuarter(Quarter $quarter)
    {
        Quarter::where('academic_year_id', $quarter->academic_year_id)->update(['is_current' => false]);
        $quarter->update(['is_current' => true]);
        AuditService::log('quarter.activated', 'Quarter', $quarter->id, null, ['name' => $quarter->name]);

        return back()->with('success', "{$quarter->name} faol chorak sifatida belgilandi.");
    }

    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:80',
            'building' => 'required|string|max:60',
            'capacity' => 'required|integer|min:5|max:200',
            'type' => 'required|in:regular,lab,smart,gym,canteen',
        ]);
        $room = Room::create($data);
        AuditService::log('room.created', 'Room', $room->id, null, $data, $room->branch_id);

        return back()->with('success', "\"{$room->name}\" xonasi qo'shildi.");
    }

    public function storeClass(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:60',
            'grade_level' => 'required|integer|min:1|max:11',
            'type' => 'required|in:regular,intensive_math,intensive_english,stem',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
            'room_id' => 'nullable|exists:rooms,id',
            'max_students' => 'required|integer|min:5|max:45',
        ]);
        $year = AcademicYear::where('is_current', true)->first();
        $data['academic_year_id'] = $year?->id;
        $cls = SchoolClass::create($data);
        AuditService::log('class.created', 'SchoolClass', $cls->id, null, $data, $cls->branch_id);

        return back()->with('success', "\"{$cls->name}\" sinf/guruhi yaratildi.");
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'full_name' => 'required|string|max:140',
            'parent_name' => 'required|string|max:140',
            'parent_phone' => 'required|string|max:40',
            'monthly_tuition' => 'required|integer|min:100000',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'discount_reason' => 'nullable|string|max:120',
            'bus_route_id' => 'nullable|exists:bus_routes,id',
        ]);
        $data['discount_percent'] = $data['discount_percent'] ?? 0;
        $data['student_code'] = 'PS-2026-' . str_pad((string) (Student::max('id') + 1), 4, '0', STR_PAD_LEFT);
        $data['scholar_coins'] = 50;
        $data['turniket_status'] = 'in';
        $data['last_turniket_at'] = now();

        $student = Student::create($data);
        AuditService::log('student.created', 'Student', $student->id, null, ['name' => $student->full_name, 'code' => $student->student_code], $student->branch_id);

        return back()->with('success', "O'quvchi {$student->full_name} ({$student->student_code}) ro'yxatga olindi.");
    }
}
