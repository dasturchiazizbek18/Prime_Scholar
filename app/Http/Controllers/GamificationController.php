<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\CoinTransaction;
use App\Models\RewardItem;
use App\Models\RewardRedemption;
use App\Models\Student;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GamificationController extends Controller
{
    public function index(Request $request)
    {
        $branchId = session('ps_branch_id');
        $leaderboard = Student::with(['schoolClass', 'branch', 'badges'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderByDesc('scholar_coins')
            ->get();

        $activeStudentId = $request->input('student_id', $leaderboard->first()?->id);
        $activeStudent = $leaderboard->firstWhere('id', $activeStudentId) ?? $leaderboard->first();

        $items = RewardItem::orderBy('coin_cost')->get();
        $badges = Badge::withCount('students')->get();
        $transactions = CoinTransaction::with('student')
            ->when($activeStudent, fn($q) => $q->where('student_id', $activeStudent->id))
            ->latest()->take(12)->get();
        $redemptions = RewardRedemption::with(['student', 'rewardItem'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()->take(12)->get();

        return view('gamification.index', compact(
            'leaderboard', 'activeStudent', 'items', 'badges', 'transactions', 'redemptions'
        ));
    }

    public function redeem(Request $request, RewardItem $item)
    {
        $student = Student::findOrFail($request->input('student_id'));
        if ($item->stock <= 0) {
            return back()->with('error', 'Bu sovg\'a omborda qolmagan.');
        }
        if ($student->scholar_coins < $item->coin_cost) {
            return back()->with('error', "{$student->full_name} hisobida yetarli ScholarCoins yo'q (kerak: {$item->coin_cost} SC, mavjud: {$student->scholar_coins} SC).");
        }

        $student->decrement('scholar_coins', $item->coin_cost);
        $item->decrement('stock');

        $voucher = 'PS-VCH-' . strtoupper(Str::random(6));
        $red = RewardRedemption::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'reward_item_id' => $item->id,
            'coin_cost' => $item->coin_cost,
            'voucher_code' => $voucher,
            'status' => 'active',
        ]);

        CoinTransaction::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'amount' => -$item->coin_cost,
            'type' => 'spend',
            'source' => 'store',
            'description' => "Do'kondan xarid: {$item->name} (Kupon: {$voucher})",
        ]);

        AuditService::log('gamification.redeemed', 'RewardRedemption', $red->id, null, [
            'student' => $student->full_name, 'item' => $item->name, 'voucher' => $voucher,
        ], $student->branch_id);

        return back()->with('success', "Tabriklaymiz! \"{$item->name}\" xarid qilindi. Kupon kodi: {$voucher}");
    }

    public function awardCoins(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|integer|min:5|max:500',
            'source' => 'required|in:olympiad,attendance,grade,behavior',
            'description' => 'required|string|max:180',
        ]);
        $student = Student::findOrFail($data['student_id']);
        $student->increment('scholar_coins', $data['amount']);

        CoinTransaction::create([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'amount' => $data['amount'],
            'type' => 'earn',
            'source' => $data['source'],
            'description' => $data['description'],
        ]);

        AuditService::log('gamification.coins_awarded', 'Student', $student->id, null, $data, $student->branch_id);

        return back()->with('success', "{$student->full_name} ga +{$data['amount']} ScholarCoins berildi!");
    }

    public function awardBadge(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'badge_id' => 'required|exists:badges,id',
        ]);
        $student = Student::findOrFail($data['student_id']);
        $badge = Badge::findOrFail($data['badge_id']);
        $student->badges()->syncWithoutDetaching([$badge->id => ['awarded_at' => now()]]);

        AuditService::log('gamification.badge_awarded', 'Badge', $badge->id, null, [
            'student' => $student->full_name, 'badge' => $badge->name,
        ], $student->branch_id);

        return back()->with('success', "{$student->full_name} \"{$badge->name}\" nishoni bilan taqdirlandi!");
    }
}
