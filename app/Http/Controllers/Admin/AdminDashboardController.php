<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\DemoRequest;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Substitution;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $branchId = session('ps_branch_id');

        $studentsQuery = Student::query()->when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $totalStudents = $studentsQuery->count();

        $decInvoices = Invoice::with(['student.schoolClass', 'branch'])
            ->where('billing_month', '2026-12')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        $totalNet = max(1, $decInvoices->sum('net_amount'));
        $totalPaid = $decInvoices->sum('paid_amount');
        $paidPct = (int) round(($totalPaid / $totalNet) * 100);
        $debtSum = max(0, $totalNet - $totalPaid);
        $debtors = $decInvoices->whereIn('status', ['overdue', 'pending', 'partial'])
            ->sortByDesc(fn($i) => $i->net_amount - $i->paid_amount)
            ->take(6);

        $attQuery = Attendance::whereDate('date', today())->when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $attTotal = max(1, (clone $attQuery)->count());
        $attPresent = (clone $attQuery)->whereIn('status', ['present', 'late'])->count();
        $attPct = round(($attPresent / $attTotal) * 100, 1);

        $teachers = User::where('role', 'teacher')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $avgKpi = round($teachers->avg('kpi_score') ?? 0, 1);
        $openSubs = Substitution::where('status', 'open')->when($branchId, fn($q) => $q->where('branch_id', $branchId))->count();

        $branches = Branch::withCount(['students', 'classes', 'rooms'])->get()->map(function ($b) {
            $inv = Invoice::where('branch_id', $b->id)->where('billing_month', '2026-12')->get();
            $b->paid_pct = (int) round(($inv->sum('paid_amount') / max(1, $inv->sum('net_amount'))) * 100);
            $b->paid_sum = $inv->sum('paid_amount');
            return $b;
        });

        $monthsMap = ['2026-07' => 'Iyul', '2026-08' => 'Avg', '2026-09' => 'Sen', '2026-10' => 'Okt', '2026-11' => 'Noy', '2026-12' => 'Dek'];
        $monthlyChart = [];
        foreach ($monthsMap as $ym => $label) {
            $sum = Invoice::where('billing_month', $ym)
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('paid_amount');
            $monthlyChart[] = ['month' => $label, 'mln' => round($sum / 1000000, 1), 'current' => $ym === '2026-12'];
        }
        $maxMln = max(1, collect($monthlyChart)->max('mln'));
        foreach ($monthlyChart as &$row) {
            $row['h'] = max(22, (int) round(($row['mln'] / $maxMln) * 124));
        }

        $recentAudits = AuditLog::latest()->take(6)->get();
        $demoRequests = DemoRequest::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalPaid', 'paidPct', 'debtSum', 'debtors',
            'attPct', 'teachers', 'avgKpi', 'openSubs', 'branches',
            'monthlyChart', 'recentAudits', 'demoRequests'
        ));
    }

    public function auditLogs(Request $request)
    {
        $entity = $request->input('entity');
        $search = $request->input('q');

        $logs = AuditLog::query()
            ->when($entity, fn($q) => $q->where('entity_type', $entity))
            ->when($search, fn($q) => $q->where(function ($sub) use ($search) {
                $sub->where('user_name', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $entities = AuditLog::select('entity_type')->distinct()->pluck('entity_type');

        return view('admin.audit', compact('logs', 'entities', 'entity', 'search'));
    }
}
