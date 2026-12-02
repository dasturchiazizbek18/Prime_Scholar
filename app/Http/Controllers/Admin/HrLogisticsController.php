<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusLog;
use App\Models\BusRoute;
use App\Models\CanteenLog;
use App\Models\CanteenMenu;
use App\Models\Grade;
use App\Models\HrCheckin;
use App\Models\ParentSurvey;
use App\Models\Student;
use App\Models\Substitution;
use App\Models\TelegramNotification;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;

class HrLogisticsController extends Controller
{
    public function hr()
    {
        $branchId = session('ps_branch_id');

        $staff = User::with(['branch', 'checkins' => fn($q) => $q->whereDate('date', today())])
            ->whereIn('role', ['director', 'admin', 'teacher'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderByDesc('kpi_score')
            ->get();

        $recentCheckins = HrCheckin::with('user')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest('check_in_at')->take(12)->get();

        $totalPayroll = $staff->sum(fn($u) => $u->base_salary + $u->bonus_amount);
        $avgKpi = round($staff->avg('kpi_score') ?? 0, 1);

        return view('admin.hr', compact('staff', 'recentCheckins', 'totalPayroll', 'avgKpi'));
    }

    public function checkin(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'method' => 'required|in:face_id,qr_code,manual',
            'type' => 'required|in:in,out',
        ]);
        $user = User::findOrFail($data['user_id']);
        $record = HrCheckin::firstOrNew(['user_id' => $user->id, 'date' => today()]);
        $record->branch_id = $user->branch_id;
        $record->method = $data['method'];

        if ($data['type'] === 'in') {
            $record->check_in_at = now();
            $isLate = now()->hour >= 9;
            $record->status = $isLate ? 'late' : 'on_time';
            $record->punctuality_score = $isLate ? 80 : 100;
        } else {
            $record->check_out_at = now();
        }
        $record->save();

        AuditService::log('hr.checkin', 'HrCheckin', $record->id, null, [
            'staff' => $user->name, 'method' => $data['method'], 'type' => $data['type'],
        ], $user->branch_id);

        return back()->with('success', "{$user->name} uchun " . strtoupper($data['method']) . " (" . ($data['type'] === 'in' ? 'Keldi' : 'Ketdi') . ") qayd etildi.");
    }

    public function recalculateKpi()
    {
        $teachers = User::where('role', 'teacher')->get();
        foreach ($teachers as $t) {
            $punctuality = HrCheckin::where('user_id', $t->id)->avg('punctuality_score') ?? 95;
            $studentAvg = Grade::where('teacher_id', $t->id)->avg('score_numeric') ?? 84;
            $parentRating = (ParentSurvey::where('teacher_id', $t->id)->avg('teacher_rating') ?? 4.7) * 20;
            $zamenaBonus = Substitution::where('substitute_teacher_id', $t->id)
                ->whereIn('status', ['assigned', 'completed'])->sum('extra_pay');

            $kpi = round(($punctuality * 0.30) + ($studentAvg * 0.40) + ($parentRating * 0.30), 1);
            $perfBonus = (int) round($t->base_salary * max(0, ($kpi - 75) / 100));
            $totalBonus = $perfBonus + (int) $zamenaBonus;

            $t->update(['kpi_score' => min(100, $kpi), 'bonus_amount' => $totalBonus]);
        }

        AuditService::log('hr.kpi_recalculated', 'User', null, null, ['teachers_updated' => $teachers->count()]);

        return back()->with('success', "Barcha {$teachers->count()} nafar o'qituvchining oylik KPI va bonuslari (FaceID + O'quvchi natijasi + Ota-ona bahosi + Zamena) qayta hisoblandi!");
    }

    public function logistics()
    {
        $branchId = session('ps_branch_id');

        $busRoutes = BusRoute::with(['branch', 'students'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();
        $busLogs = BusLog::with(['student', 'busRoute'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest('logged_at')->take(15)->get();

        $menus = CanteenMenu::orderBy('day_of_week')->get();
        $canteenLogs = CanteenLog::with(['student.schoolClass'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest('served_at')->take(15)->get();

        $students = Student::with('schoolClass')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('full_name')->get();

        return view('admin.logistics', compact('busRoutes', 'busLogs', 'menus', 'canteenLogs', 'students'));
    }

    public function logBusEvent(Request $request)
    {
        $data = $request->validate([
            'bus_route_id' => 'required|exists:bus_routes,id',
            'student_id' => 'required|exists:students,id',
            'action' => 'required|in:boarded,alighted',
            'stop_name' => 'required|string|max:120',
        ]);
        $route = BusRoute::findOrFail($data['bus_route_id']);
        $student = Student::findOrFail($data['student_id']);

        $log = BusLog::create([
            ...$data,
            'branch_id' => $route->branch_id,
            'logged_at' => now(),
        ]);

        $verb = $data['action'] === 'boarded' ? 'avtobusga chiqdi' : 'avtobusdan tushdi';
        TelegramNotification::create([
            'branch_id' => $route->branch_id,
            'student_id' => $student->id,
            'recipient_phone' => $student->parent_phone,
            'category' => 'bus',
            'message' => "🚌 {$student->full_name} soat " . now()->format('H:i') . " da ({$data['stop_name']}) {$route->name} {$verb}.",
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        AuditService::log('logistics.bus_logged', 'BusLog', $log->id, null, [
            'student' => $student->full_name, 'action' => $data['action'], 'stop' => $data['stop_name'],
        ], $route->branch_id);

        return back()->with('success', "{$student->full_name} {$verb} — ota-onasiga Telegram xabar yuborildi!");
    }

    public function logCanteenMeal(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'meal_type' => 'required|in:breakfast,lunch,snack',
        ]);
        $student = Student::findOrFail($data['student_id']);
        $log = CanteenLog::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'meal_type' => $data['meal_type'],
            'served_at' => now(),
            'status' => 'served',
        ]);
        AuditService::log('logistics.canteen_logged', 'CanteenLog', $log->id, null, [
            'student' => $student->full_name, 'meal' => $data['meal_type'],
        ], $student->branch_id);

        return back()->with('success', "{$student->full_name} ovqatlanishi qayd etildi.");
    }

    public function updateMenu(Request $request, CanteenMenu $menu)
    {
        $data = $request->validate([
            'breakfast' => 'required|string|max:255',
            'lunch' => 'required|string|max:255',
            'snack' => 'required|string|max:255',
            'calories' => 'required|integer|min:500|max:3500',
        ]);
        $menu->update($data);
        AuditService::log('logistics.menu_updated', 'CanteenMenu', $menu->id, null, $data);

        return back()->with('success', 'Oshxona haftalik menyusi yangilandi.');
    }
}
