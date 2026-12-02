<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Certificate;
use App\Models\CoinTransaction;
use App\Models\DemoRequest;
use App\Models\Grade;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TelegramNotification;
use App\Models\User;
use App\Services\AuditService;
use App\Services\LocaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function landing()
    {
        $totalStudents = Student::count();
        $branchesCount = Branch::where('is_active', true)->count();

        $decInvoices = Invoice::where('billing_month', '2026-12')->get();
        $totalNet = max(1, $decInvoices->sum('net_amount'));
        $totalPaid = $decInvoices->sum('paid_amount');
        $paidPct = round(($totalPaid / $totalNet) * 100);
        $debtSum = max(0, $totalNet - $totalPaid);
        $debtorCount = $decInvoices->whereIn('status', ['overdue', 'pending', 'partial'])->count();

        $attTotal = max(1, Attendance::whereDate('date', today())->count());
        $attPresent = Attendance::whereDate('date', today())->whereIn('status', ['present', 'late'])->count();
        $attPct = round(($attPresent / $attTotal) * 100, 1);

        $monthsMap = [
            '2026-07' => 'Iyul', '2026-08' => 'Avg', '2026-09' => 'Sen',
            '2026-10' => 'Okt', '2026-11' => 'Noy', '2026-12' => 'Dek',
        ];
        $monthlyTotals = [];
        foreach ($monthsMap as $ym => $label) {
            $monthlyTotals[] = [
                'month' => $label,
                'paid_mln' => round(Invoice::where('billing_month', $ym)->sum('paid_amount') / 1000000, 1),
                'is_current' => $ym === '2026-12',
            ];
        }
        $maxVal = max(1, collect($monthlyTotals)->max('paid_mln'));
        foreach ($monthlyTotals as &$m) {
            $m['bar_h'] = max(24, (int) round(($m['paid_mln'] / $maxVal) * 126));
        }

        $debtors = Invoice::with(['student.schoolClass'])
            ->where('billing_month', '2026-12')
            ->whereIn('status', ['overdue', 'pending', 'partial'])
            ->orderByRaw('(net_amount - paid_amount) DESC')
            ->take(4)
            ->get();

        return view('landing', compact(
            'totalStudents', 'branchesCount', 'paidPct', 'debtSum',
            'debtorCount', 'attPct', 'monthlyTotals', 'debtors'
        ));
    }

    public function storeDemoRequest(Request $request)
    {
        $data = $request->validate([
            'school_name' => 'required|string|max:160',
            'contact_name' => 'required|string|max:120',
            'phone' => 'required|string|max:40',
            'branches_count' => 'required|integer|min:1|max:50',
            'students_count' => 'required|integer|min:10|max:50000',
            'message' => 'nullable|string|max:1000',
        ]);

        $demo = DemoRequest::create($data);
        AuditService::log('demo_request.created', 'DemoRequest', $demo->id, null, $data);

        return redirect()->route('landing')->with('success', 'So\'rovingiz qabul qilindi! Menejerimiz 15 daqiqa ichida siz bilan bog\'lanadi.');
    }

    public function mobileDesigns()
    {
        $branches = Branch::withCount('students')->get()->map(function ($b) {
            $inv = Invoice::where('branch_id', $b->id)->where('billing_month', '2026-12')->get();
            $net = max(1, $inv->sum('net_amount'));
            $pct = (int) round(($inv->sum('paid_amount') / $net) * 100);
            $b->paid_pct = $pct;
            return $b;
        });

        $decInvoices = Invoice::where('billing_month', '2026-12')->get();
        $totalPaidMln = number_format($decInvoices->sum('paid_amount') / 1000000, 1, '.', ' ');
        $totalDebtMln = number_format(max(0, $decInvoices->sum('net_amount') - $decInvoices->sum('paid_amount')) / 1000000, 1, '.', ' ');
        $overallPct = (int) round(($decInvoices->sum('paid_amount') / max(1, $decInvoices->sum('net_amount'))) * 100);

        $debtors = Invoice::with(['student.schoolClass'])
            ->where('billing_month', '2026-12')
            ->whereIn('status', ['overdue', 'pending', 'partial'])
            ->take(4)->get();

        $students = Student::with(['schoolClass', 'grades.subject', 'badges', 'behaviorTags'])
            ->take(6)->get();

        $telegramFeed = TelegramNotification::orderByDesc('sent_at')->take(5)->get();

        return view('mobile-designs', compact(
            'branches', 'totalPaidMln', 'totalDebtMln', 'overallPct',
            'debtors', 'students', 'telegramFeed'
        ));
    }

    public function switchLocale(Request $request)
    {
        $locale = $request->input('locale', 'uz');
        if (array_key_exists($locale, LocaleService::SUPPORTED)) {
            session(['ps_locale' => $locale]);
            if (Auth::check()) {
                Auth::user()->update(['locale' => $locale]);
            }
        }
        return back();
    }

    public function switchBranch(Request $request)
    {
        $branchId = $request->input('branch_id');
        session(['ps_branch_id' => $branchId ?: null]);
        return back();
    }

    public function demoLogin(Request $request)
    {
        $role = $request->input('role', 'director');
        $emailMap = [
            'director' => 'director@primescholar.uz',
            'admin' => 'admin@primescholar.uz',
            'teacher' => 'teacher@primescholar.uz',
            'parent' => 'parent@primescholar.uz',
            'student' => 'student@primescholar.uz',
        ];
        $email = $emailMap[$role] ?? 'director@primescholar.uz';
        $user = User::where('email', $email)->first()
            ?? User::where('role', $role)->first();

        if (!$user) {
            return redirect()->route('login', ['role' => $role])
                ->with('error', "Ushbu rol uchun demo foydalanuvchi bazada topilmadi. Email va parol bilan kiring yoki ro'yxatdan o'ting.");
        }

        Auth::login($user, true);
        AuditService::log('auth.demo_login', 'User', $user->id, null, ['role' => $user->role], $user->branch_id);

        return match ($user->role) {
            'director', 'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.attendance'),
            default => redirect()->route('portal.index'),
        };
    }

    public function switchRole(Request $request)
    {
        return $this->demoLogin($request);
    }

    public function verifyCertificate(string $code)
    {
        $certificate = Certificate::with(['student.schoolClass', 'branch'])->where('code', $code)->first();
        return view('verify-certificate', compact('certificate', 'code'));
    }

    public function offlineSync(Request $request)
    {
        $items = $request->input('items', []);
        $synced = 0;

        foreach ($items as $item) {
            $type = $item['type'] ?? '';
            if ($type === 'attendance' && !empty($item['student_id']) && !empty($item['date'])) {
                $student = Student::find($item['student_id']);
                if ($student) {
                    $att = Attendance::where('student_id', $student->id)->whereDate('date', $item['date'])->first();
                    if ($att) {
                        $att->update([
                            'teacher_id' => Auth::id(),
                            'status' => $item['status'] ?? 'present',
                            'reason' => $item['reason'] ?? $att->reason,
                            'synced_from_offline' => true,
                        ]);
                    } else {
                        $att = Attendance::create([
                            'student_id' => $student->id,
                            'date' => $item['date'],
                            'branch_id' => $student->branch_id,
                            'school_class_id' => $student->school_class_id,
                            'teacher_id' => Auth::id(),
                            'status' => $item['status'] ?? 'present',
                            'reason' => $item['reason'] ?? null,
                            'synced_from_offline' => true,
                        ]);
                    }
                    AuditService::log('attendance.offline_synced', 'Attendance', $att->id, null, [
                        'student' => $student->full_name, 'status' => $att->status, 'date' => $item['date'],
                    ], $student->branch_id);
                    $synced++;
                }
            } elseif ($type === 'grade' && !empty($item['student_id']) && !empty($item['subject_id'])) {
                $student = Student::find($item['student_id']);
                $subject = Subject::find($item['subject_id']);
                if ($student && $subject) {
                    $grade = Grade::create([
                        'branch_id' => $student->branch_id,
                        'school_class_id' => $student->school_class_id,
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => Auth::id(),
                        'topic' => $item['topic'] ?? 'Oflayn baholash',
                        'scale_type' => $item['scale_type'] ?? '5_point',
                        'score_numeric' => (float) ($item['score_numeric'] ?? 90),
                        'score_display' => (string) ($item['score_display'] ?? '5'),
                        'comment' => ($item['comment'] ?? '') . ' [Oflayn sinxronlandi]',
                        'graded_at' => now(),
                    ]);
                    if ($grade->score_numeric >= 85) {
                        $student->increment('scholar_coins', 15);
                        CoinTransaction::create([
                            'branch_id' => $student->branch_id, 'student_id' => $student->id,
                            'amount' => 15, 'type' => 'earn', 'source' => 'grade',
                            'description' => "Yuqori baho ({$subject->name}: {$grade->score_display})",
                        ]);
                    }
                    AuditService::log('grade.offline_synced', 'Grade', $grade->id, null, [
                        'student' => $student->full_name, 'score' => $grade->score_display,
                    ], $student->branch_id);
                    $synced++;
                }
            }
        }

        return response()->json(['status' => 'ok', 'synced' => $synced]);
    }
}
