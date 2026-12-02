<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountGrant;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\TelegramNotification;
use App\Services\AuditService;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $branchId = session('ps_branch_id');
        $month = $request->input('month', '2026-12');
        $status = $request->input('status');

        $invoices = Invoice::with(['student.schoolClass', 'branch'])
            ->where('billing_month', $month)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderByRaw("CASE status WHEN 'overdue' THEN 1 WHEN 'pending' THEN 2 WHEN 'partial' THEN 3 ELSE 4 END")
            ->get();

        $allMonth = Invoice::where('billing_month', $month)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        $totalNet = max(1, $allMonth->sum('net_amount'));
        $totalPaid = $allMonth->sum('paid_amount');
        $totalDebt = max(0, $totalNet - $totalPaid);
        $paidPct = (int) round(($totalPaid / $totalNet) * 100);
        $totalDiscount = $allMonth->sum('discount_amount');

        $discounts = DiscountGrant::latest()->get();
        $students = Student::with('schoolClass')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('full_name')->get();
        $telegramLogs = TelegramNotification::where('category', 'billing')->latest('sent_at')->take(8)->get();

        return view('admin.billing', compact(
            'invoices', 'month', 'status', 'totalNet', 'totalPaid',
            'totalDebt', 'paidPct', 'totalDiscount', 'discounts', 'students', 'telegramLogs'
        ));
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:1000',
            'payment_method' => 'required|in:payme,click,uzum,cash,transfer',
        ]);

        $old = ['paid_amount' => $invoice->paid_amount, 'status' => $invoice->status];
        $newPaid = min($invoice->net_amount, $invoice->paid_amount + $data['amount']);
        $newStatus = $newPaid >= $invoice->net_amount ? 'paid' : 'partial';

        $invoice->update([
            'paid_amount' => $newPaid,
            'status' => $newStatus,
            'payment_method' => $data['payment_method'],
            'paid_at' => now(),
        ]);

        AuditService::log('billing.payment_recorded', 'Invoice', $invoice->id, $old, [
            'paid_amount' => $newPaid, 'status' => $newStatus, 'method' => $data['payment_method'],
        ], $invoice->branch_id);

        return back()->with('success', number_format($data['amount'], 0, '.', ' ') . " so'm to'lov (" . strtoupper($data['payment_method']) . ") qayd etildi.");
    }

    public function sendReminder(Invoice $invoice)
    {
        $student = $invoice->student;
        $debt = max(0, $invoice->net_amount - $invoice->paid_amount);

        $links = [
            'payme' => "https://checkout.paycom.uz/PS-INV-{$invoice->id}",
            'click' => "https://my.click.uz/services/pay?merchant=primescholar&inv={$invoice->id}",
            'uzum' => "https://uzumbank.uz/pay/primescholar/{$invoice->id}",
        ];

        TelegramNotification::create([
            'branch_id' => $invoice->branch_id,
            'student_id' => $student->id,
            'recipient_phone' => $student->parent_phone,
            'category' => 'billing',
            'message' => "💳 Hurmatli {$student->parent_name}! {$student->full_name} ({$student->schoolClass?->name}) uchun {$invoice->billing_month} oyi to'lov qoldig'i: " . number_format($debt, 0, '.', ' ') . " so'm. Payme, Click yoki Uzum orqali to'lang:",
            'action_links_json' => $links,
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $invoice->update(['reminder_sent_at' => now()]);
        AuditService::log('billing.reminder_sent', 'Invoice', $invoice->id, null, [
            'student' => $student->full_name, 'debt' => $debt, 'providers' => ['Payme', 'Click', 'Uzum'],
        ], $invoice->branch_id);

        return back()->with('success', "{$student->full_name} ota-onasining Telegram botiga Payme/Click/Uzum to'lov havolasi yuborildi!");
    }

    public function sendBulkReminders(Request $request)
    {
        $month = $request->input('month', '2026-12');
        $branchId = session('ps_branch_id');

        $debtorInvoices = Invoice::with('student')
            ->where('billing_month', $month)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereIn('status', ['overdue', 'pending', 'partial'])
            ->get();

        foreach ($debtorInvoices as $inv) {
            $debt = max(0, $inv->net_amount - $inv->paid_amount);
            TelegramNotification::create([
                'branch_id' => $inv->branch_id,
                'student_id' => $inv->student_id,
                'recipient_phone' => $inv->student?->parent_phone,
                'category' => 'billing',
                'message' => "🔔 Avto-eslatma: {$inv->student?->full_name} uchun {$month} to'lov qoldig'i " . number_format($debt, 0, '.', ' ') . " so'm. Payme / Click / Uzum orqali 1 bosishda to'lang.",
                'action_links_json' => [
                    'payme' => "https://checkout.paycom.uz/PS-INV-{$inv->id}",
                    'click' => "https://my.click.uz/services/pay?inv={$inv->id}",
                    'uzum' => "https://uzumbank.uz/pay/ps/{$inv->id}",
                ],
                'status' => 'sent',
                'sent_at' => now(),
            ]);
            $inv->update(['reminder_sent_at' => now()]);
        }

        AuditService::log('billing.bulk_reminders', 'Invoice', null, null, ['count' => $debtorInvoices->count(), 'month' => $month]);

        return back()->with('success', "{$debtorInvoices->count()} ta qarzdor ota-onasiga Telegram orqali to'lov havolalari yuborildi!");
    }

    public function storeDiscount(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'percent' => 'required|integer|min:1|max:100',
            'type' => 'required|in:olympiad,sibling,grant,staff',
            'description' => 'nullable|string|max:255',
        ]);
        $grant = DiscountGrant::create($data);
        AuditService::log('billing.grant_created', 'DiscountGrant', $grant->id, null, $data);

        return back()->with('success', "\"{$grant->name}\" ({$grant->percent}%) chegirma/grant qo'shildi.");
    }

    public function applyDiscountToStudent(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'discount_id' => 'required|exists:discounts_grants,id',
        ]);
        $student = Student::findOrFail($data['student_id']);
        $grant = DiscountGrant::findOrFail($data['discount_id']);

        $old = ['discount_percent' => $student->discount_percent];
        $student->update([
            'discount_percent' => $grant->percent,
            'discount_reason' => "{$grant->name} ({$grant->percent}%)",
        ]);

        // Recalculate current unpaid invoice if present
        $inv = Invoice::where('student_id', $student->id)->where('billing_month', '2026-12')->first();
        if ($inv) {
            $discAmt = (int) round($inv->amount * ($grant->percent / 100));
            $net = max(0, $inv->amount - $discAmt);
            $inv->update([
                'discount_amount' => $discAmt,
                'net_amount' => $net,
                'status' => $inv->paid_amount >= $net ? 'paid' : $inv->status,
            ]);
        }

        AuditService::log('billing.grant_applied', 'Student', $student->id, $old, [
            'discount_percent' => $grant->percent, 'grant' => $grant->name,
        ], $student->branch_id);

        return back()->with('success', "{$student->full_name} ga \"{$grant->name}\" ({$grant->percent}%) muvaffaqiyatli biriktirildi!");
    }
}
