<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function defaultState(): array
    {
        return [
            'ratePerKwh' => 11.45,
            'quarantinedKwh' => 62.4,
            'stations' => [
                [
                    'code' => 'BLDG-ADMIN-01',
                    'name' => 'Administration Building',
                    'short' => 'Admin',
                    'voltage' => 228.4,
                    'current' => 12.6,
                    'power' => 2765,
                    'pf' => 96,
                    'freq' => 60.0,
                    'kwh' => 418.5,
                    'status' => 'Online',
                    'buffer' => 0,
                    'token' => 'dssc_tok_adm_98a1',
                    'color' => '#2563eb',
                    'trend' => 'up',
                ],
                [
                    'code' => 'BLDG-CIDS-02',
                    'name' => 'CIDS Academic Building',
                    'short' => 'CIDS',
                    'voltage' => 227.9,
                    'current' => 18.2,
                    'power' => 3980,
                    'pf' => 94,
                    'freq' => 60.0,
                    'kwh' => 612.8,
                    'status' => 'Online',
                    'buffer' => 0,
                    'token' => 'dssc_tok_cid_44b2',
                    'color' => '#10b981',
                    'trend' => 'up',
                ],
                [
                    'code' => 'BLDG-ENG-03',
                    'name' => 'Engineering Workshop',
                    'short' => 'Engr',
                    'voltage' => 229.1,
                    'current' => 9.4,
                    'power' => 2065,
                    'pf' => 91,
                    'freq' => 60.0,
                    'kwh' => 305.2,
                    'status' => 'Online',
                    'buffer' => 0,
                    'token' => 'dssc_tok_eng_71c9',
                    'color' => '#f59e0b',
                    'trend' => 'down',
                ],
                [
                    'code' => 'BLDG-LIB-04',
                    'name' => 'University Library',
                    'short' => 'Library',
                    'voltage' => 228.0,
                    'current' => 14.1,
                    'power' => 3085,
                    'pf' => 95,
                    'freq' => 60.0,
                    'kwh' => 489.1,
                    'status' => 'Buffered',
                    'buffer' => 12,
                    'token' => 'dssc_tok_lib_19d4',
                    'color' => '#6366f1',
                    'trend' => 'up',
                ],
            ],
            'monthlySeries' => [
                ['label' => 'JAN', 'val' => 145],
                ['label' => 'FEB', 'val' => 195],
                ['label' => 'MAR', 'val' => 195],
                ['label' => 'APR', 'val' => 335],
                ['label' => 'MAY', 'val' => 390],
                ['label' => 'JUN', 'val' => 285],
                ['label' => 'JUL', 'val' => 335],
                ['label' => 'AUG', 'val' => 145],
                ['label' => 'SEP', 'val' => 390],
                ['label' => 'OCT', 'val' => 475],
                ['label' => 'NOV', 'val' => 525],
                ['label' => 'DEC', 'val' => 580],
            ],
            'attackStats' => [
                ['name' => 'FDIA (Energy Tampering)', 'rate' => 99, 'count' => 2, 'icon' => '⚡'],
                ['name' => 'Replay Packet Injection', 'rate' => 96, 'count' => 1, 'icon' => '🔁'],
                ['name' => 'Spoofing / MITM Probe', 'rate' => 94, 'count' => 1, 'icon' => '🛡️'],
            ],
            'securityLogs' => [
                [
                    'ts' => '2026-12-08 10:42:18',
                    'station' => 'BLDG-CIDS-02',
                    'ip' => '192.168.10.114',
                    'type' => 'FDIA',
                    'conf' => '99.6%',
                    'detail' => 'Injected +45.00 kWh spike & 312V anomaly',
                    'action' => 'QUARANTINE_PAYLOAD',
                ],
                [
                    'ts' => '2026-12-08 10:15:04',
                    'station' => 'BLDG-ADMIN-01',
                    'ip' => '192.168.10.108',
                    'type' => 'Replay',
                    'conf' => '99.1%',
                    'detail' => 'Duplicate nonce detected on telemetry stream',
                    'action' => 'DROP_PACKET & ROTATE_TOKEN',
                ],
                [
                    'ts' => '2026-12-08 09:51:39',
                    'station' => 'BLDG-ENG-03',
                    'ip' => '192.168.10.129',
                    'type' => 'DoS / Flooding',
                    'conf' => '98.8%',
                    'detail' => '184 req/min exceeded gateway rate threshold',
                    'action' => 'RATE_LIMIT_AND_BLOCK_IP',
                ],
                [
                    'ts' => '2026-12-08 09:18:11',
                    'station' => 'BLDG-LIB-04',
                    'ip' => '192.168.10.145',
                    'type' => 'Spoofing / MITM',
                    'conf' => '99.4%',
                    'detail' => 'Invalid station API token & HMAC signature',
                    'action' => 'DENY_ACCESS & REVOKE_TOKEN',
                ],
            ],
        ];
    }

    public function index()
    {
        if (! session()->has('dssc_user')) {
            return redirect()->route('login');
        }

        $user = session('dssc_user');
        $state = session('dssc_energy_state', $this->defaultState());
        $canManageUsers = $user['role'] === 'DSSC IT & Security Admin';
        $managedUsers = $canManageUsers
            ? User::query()->orderBy('name')->get(['id', 'name', 'email', 'role', 'is_active'])
            : collect();

        return view('dashboard.index', compact('user', 'state', 'canManageUsers', 'managedUsers'));
    }

    public function syncState(Request $request)
    {
        if (! session()->has('dssc_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        session(['dssc_energy_state' => $request->all()]);

        return response()->json(['status' => 'synced']);
    }

    public function resetState()
    {
        session()->forget('dssc_energy_state');

        return response()->json(['status' => 'reset', 'state' => $this->defaultState()]);
    }
}
