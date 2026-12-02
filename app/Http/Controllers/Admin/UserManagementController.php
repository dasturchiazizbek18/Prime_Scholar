<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $branchId = session('ps_branch_id');
        $role = $request->input('role');
        $q = $request->input('q');

        $users = User::with('branch')
            ->when($branchId, fn($query) => $query->where('branch_id', $branchId))
            ->when($role, fn($query) => $query->where('role', $role))
            ->when($q, fn($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            }))
            ->latest()
            ->get();

        $branches = Branch::orderBy('id')->get();
        $roleCounts = [
            'all' => User::count(),
            'director' => User::where('role', 'director')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'teacher' => User::where('role', 'teacher')->count(),
            'parent' => User::where('role', 'parent')->count(),
            'student' => User::where('role', 'student')->count(),
        ];

        return view('admin.users', compact('users', 'branches', 'roleCounts', 'role', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:40',
            'role' => 'required|in:director,admin,teacher,parent,student',
            'branch_id' => 'nullable|exists:branches,id',
            'subject_specialty' => 'nullable|string|max:100',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'branch_id' => $data['branch_id'] ?? Branch::first()?->id,
            'subject_specialty' => $data['subject_specialty'] ?? null,
            'base_salary' => $data['role'] === 'teacher' ? 10000000 : 0,
            'qr_token' => 'PS-' . strtoupper(substr($data['role'], 0, 3)) . '-' . strtoupper(Str::random(4)),
            'avatar_color' => '#3B3FD9',
            'password' => Hash::make($data['password']),
        ]);

        AuditService::log('admin.user_created', 'User', $user->id, null, [
            'name' => $user->name, 'email' => $user->email, 'role' => $user->role,
        ], $user->branch_id);

        return back()->with('success', "Foydalanuvchi \"{$user->name}\" ({$user->role}) muvaffaqiyatli qo'shildi.");
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:director,admin,teacher,parent,student',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $old = ['role' => $user->role, 'branch_id' => $user->branch_id];
        $user->update($data);

        AuditService::log('admin.user_updated', 'User', $user->id, $old, $data, $user->branch_id);

        return back()->with('success', "{$user->name} roli/filiali yangilandi.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'O\'zingizning hisobingizni o\'chira olmaysiz.');
        }
        AuditService::log('admin.user_deleted', 'User', $user->id, [
            'name' => $user->name, 'email' => $user->email, 'role' => $user->role,
        ], null, $user->branch_id);
        $user->delete();

        return back()->with('success', 'Foydalanuvchi tizimdan o\'chirildi.');
    }
}
