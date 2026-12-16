<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('dssc_user')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = strtolower(trim($request->input('email')));
        $password = trim($request->input('password'));

        $account = User::query()->where('email', $email)->first();

        if ($account === null && $password === 'dssc2026') {
            $demoAccounts = [
                'engr.james@dssc.edu.ph' => ['name' => 'Engr. James', 'role' => 'DSSC Campus Engineer'],
                'admin.energy@dssc.edu.ph' => ['name' => 'System Admin', 'role' => 'DSSC IT & Security Admin'],
            ];

            if (isset($demoAccounts[$email])) {
                $account = User::query()->create([
                    ...$demoAccounts[$email],
                    'email' => $email,
                    'password' => $password,
                ]);
            }
        }

        if ($account !== null && ! $account->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'This EnergyGuard account is disabled. Contact a system administrator to restore access.');
        }

        if ($account !== null && Hash::check($password, $account->password)) {
            $request->session()->regenerate();
            session(['dssc_user' => [
                'id' => $account->id,
                'name' => $account->name,
                'role' => $account->role,
                'initials' => collect(explode(' ', $account->name))
                    ->filter()
                    ->take(2)
                    ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
                    ->implode(''),
                'email' => $account->email,
            ]]);

            return redirect()->route('dashboard')->with('just_logged_in', true);
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Those credentials did not match an EnergyGuard account. Use the demo access details below to try the dashboard.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('dssc_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
