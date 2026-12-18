<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $user = Auth::user();

        // Check account status
        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Your account is currently inactive or deactivated. Please contact the administrator.');
        }

        // Special check for doctor approval status
        if ($user->isDoctor()) {
            $doctor = $user->doctor;
            if (!$doctor || $doctor->approval_status !== 'approved') {
                $statusMessage = ($doctor && $doctor->approval_status === 'rejected')
                    ? 'Your doctor account application was rejected. Please contact administration.'
                    : 'Your doctor registration is pending administrator approval. You will receive access once approved.';

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('doctor.login')->with('warning', $statusMessage);
            }
        }

        // Check role permission
        if (!empty($roles) && !in_array($user->role, $roles)) {
            // Redirect to their own role dashboard if trying to access unauthorized area
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Access denied to that section.'),
                'doctor' => redirect()->route('doctor.dashboard')->with('error', 'Access denied to that section.'),
                'patient' => redirect()->route('patient.dashboard')->with('error', 'Access denied to that section.'),
                default => abort(403, 'Unauthorized access.'),
            };
        }

        return $next($request);
    }
}
