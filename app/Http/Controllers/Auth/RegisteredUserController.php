<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\InternalMessage;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        try {
            $branches = Branch::where('is_active', true)->orderBy('id')->get();
        } catch (\Throwable) {
            $branches = collect();
        }

        return view('auth.register', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', 'in:director,admin,teacher,parent,student'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'subject_specialty' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        // Ensure at least one branch exists on a freshly deployed server database
        $branchId = $data['branch_id'] ?? Branch::first()?->id;
        if (!$branchId) {
            $defaultBranch = Branch::create([
                'name' => 'Asosiy filial',
                'code' => 'MAIN-01',
                'city' => 'Toshkent',
                'address' => 'Asosiy bino',
                'director_name' => $data['name'],
                'capacity' => 500,
                'monthly_fee_default' => 2500000,
                'is_active' => true,
            ]);
            $branchId = $defaultBranch->id;
        }

        $colorMap = [
            'director' => '#3B3FD9',
            'admin' => '#2B2FB5',
            'teacher' => '#0284C7',
            'parent' => '#0B6B45',
            'student' => '#7C3AED',
        ];

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'branch_id' => $branchId,
            'subject_specialty' => $data['role'] === 'teacher' ? (($data['subject_specialty'] ?? null) ?: 'Umumiy fan') : null,
            'base_salary' => $data['role'] === 'teacher' ? 10000000 : ($data['role'] === 'admin' ? 13000000 : 0),
            'kpi_score' => $data['role'] === 'teacher' ? 90.0 : 0,
            'qr_token' => 'PS-' . strtoupper(substr($data['role'], 0, 3)) . '-' . strtoupper(Str::random(4)),
            'avatar_color' => $colorMap[$data['role']] ?? '#3B3FD9',
            'password' => Hash::make($data['password']),
        ]);

        // If registering as a student, also link a Student profile immediately
        if ($user->role === 'student') {
            $defaultClass = SchoolClass::where('branch_id', $branchId)->first() ?? SchoolClass::first();
            $branch = Branch::find($branchId);
            Student::create([
                'branch_id' => $branchId,
                'school_class_id' => $defaultClass?->id,
                'user_id' => $user->id,
                'full_name' => $user->name,
                'student_code' => 'PS-2026-' . str_pad((string) (Student::max('id') + 1), 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(2)),
                'parent_name' => 'Ota-ona',
                'parent_phone' => $user->phone,
                'monthly_tuition' => $branch?->monthly_fee_default ?? 2500000,
                'discount_percent' => 0,
                'scholar_coins' => 50,
                'turniket_status' => 'in',
                'last_turniket_at' => now(),
                'status' => 'active',
            ]);
        }

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        try {
            InternalMessage::create([
                'branch_id' => $branchId,
                'sender_id' => $user->id,
                'channel' => 'management',
                'title' => "Yangi foydalanuvchi ro'yxatdan o'tdi ({$user->role})",
                'body' => "{$user->name} ({$user->email}) tizimda {$user->role} sifatida ro'yxatdan o'tdi.",
                'is_urgent' => false,
            ]);

            AuditService::log('auth.registered', 'User', $user->id, null, [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'branch_id' => $branchId,
            ], $branchId);
        } catch (\Throwable) {
            // Never block registration if logging fails
        }

        return match ($user->role) {
            'director', 'admin' => redirect()->route('admin.dashboard')->with('success', "Xush kelibsiz, {$user->name}! Direktor/Admin kabineti tayyor."),
            'teacher' => redirect()->route('teacher.attendance')->with('success', "Xush kelibsiz, {$user->name}! O'qituvchi kabineti ochildi."),
            default => redirect()->route('portal.index')->with('success', "Xush kelibsiz, {$user->name}! Shaxsiy kabinetingiz tayyor."),
        };
    }
}
