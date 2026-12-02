<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (!in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sizda ushbu bo\'limga kirish huquqi yo\'q.'], 403);
            }

            $home = match ($user->role) {
                'director', 'admin' => route('admin.dashboard'),
                'teacher' => route('teacher.attendance'),
                default => route('portal.index'),
            };

            return redirect($home)->with('error', "Kirish taqiqlangan! Sizning hisobingiz faqat '{$user->role}' kabineti uchun ruxsat etilgan.");
        }

        return $next($request);
    }
}
