<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDsscAccountIsEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionUser = $request->session()->get('dssc_user');

        if (! is_array($sessionUser) || empty($sessionUser['id'])) {
            return $next($request);
        }

        $user = User::query()->find($sessionUser['id']);

        if ($user !== null && $user->is_active) {
            $sessionUser['name'] = $user->name;
            $sessionUser['role'] = $user->role;
            $sessionUser['email'] = $user->email;
            $request->session()->put('dssc_user', $sessionUser);

            return $next($request);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $message = 'Your account has been disabled. Contact a system administrator to restore access.';

        if ($request->expectsJson()) {
            return response()->json([
                'code' => 'account_disabled',
                'message' => $message,
            ], 423);
        }

        $request->session()->flash('error', $message);

        return redirect()->route('login');
    }
}
