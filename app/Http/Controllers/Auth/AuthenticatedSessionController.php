<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        $expectedRole = $request->input('login_role');

        if ($expectedRole) {
            $allowedRoles = match ($expectedRole) {
                'director', 'admin' => ['director', 'admin'],
                'teacher' => ['teacher'],
                'parent' => ['parent'],
                'student' => ['student'],
                default => [$expectedRole],
            };

            if (!in_array($user->role, $allowedRoles, true)) {
                $actualRole = $user->role;
                $email = $user->email;
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $roleNames = [
                    'director' => 'Direktor',
                    'admin' => 'Admin',
                    'teacher' => 'O\'qituvchi',
                    'parent' => 'Ota-ona',
                    'student' => 'O\'quvchi',
                ];
                $actualLabel = $roleNames[$actualRole] ?? $actualRole;
                $expectedLabel = $roleNames[$expectedRole] ?? $expectedRole;

                throw ValidationException::withMessages([
                    'email' => "Bu email ({$email}) '{$actualLabel}' sifatida ro'yxatdan o'tgan. '{$expectedLabel}' kabinetiga kira olmaysiz — faqat o'z kabinetingizdan kiring!",
                ]);
            }
        }

        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return match ($user->role) {
            'director', 'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.attendance'),
            default => redirect()->route('portal.index'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
