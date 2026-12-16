<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    private const ADMIN_ROLE = 'DSSC IT & Security Admin';

    private const ENGINEER_ROLE = 'DSSC Campus Engineer';

    public function store(Request $request): JsonResponse
    {
        $this->authorizeAdministrator();
        $request->merge(['email' => strtolower(trim($request->input('email', '')))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([self::ENGINEER_ROLE, self::ADMIN_ROLE])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::query()->create($validated);

        return response()->json([
            'message' => 'User account created.',
            'user' => $this->present($user),
        ], 201);
    }

    public function update(Request $request, User $managedUser): JsonResponse
    {
        $this->authorizeAdministrator();
        $request->merge(['email' => strtolower(trim($request->input('email', '')))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($managedUser)],
            'role' => ['required', Rule::in([self::ENGINEER_ROLE, self::ADMIN_ROLE])],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($managedUser->role === self::ADMIN_ROLE
            && $validated['role'] !== self::ADMIN_ROLE
            && User::query()->where('role', self::ADMIN_ROLE)->count() <= 1) {
            return response()->json(['message' => 'At least one system administrator must remain.'], 422);
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $managedUser->update($validated);

        return response()->json([
            'message' => 'User account updated.',
            'user' => $this->present($managedUser->refresh()),
        ]);
    }

    public function updateStatus(Request $request, User $managedUser): JsonResponse
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);
        $isActive = (bool) $validated['is_active'];

        if ((int) session('dssc_user.id') === $managedUser->id && ! $isActive) {
            return response()->json(['message' => 'You cannot disable the account currently signed in.'], 422);
        }

        if ($managedUser->role === self::ADMIN_ROLE
            && $managedUser->is_active
            && ! $isActive
            && User::query()->where('role', self::ADMIN_ROLE)->where('is_active', true)->count() <= 1) {
            return response()->json(['message' => 'At least one enabled system administrator must remain.'], 422);
        }

        $managedUser->update(['is_active' => $isActive]);

        return response()->json([
            'message' => $isActive ? 'Account enabled.' : 'Account disabled.',
            'user' => $this->present($managedUser->refresh()),
        ]);
    }

    public function destroy(User $managedUser): JsonResponse
    {
        $this->authorizeAdministrator();

        if ((int) session('dssc_user.id') === $managedUser->id) {
            return response()->json(['message' => 'You cannot remove the account currently signed in.'], 422);
        }

        if ($managedUser->role === self::ADMIN_ROLE
            && User::query()->where('role', self::ADMIN_ROLE)->count() <= 1) {
            return response()->json(['message' => 'At least one system administrator must remain.'], 422);
        }

        $managedUser->delete();

        return response()->json(['message' => 'User account removed.']);
    }

    private function authorizeAdministrator(): void
    {
        abort_unless(session('dssc_user.role') === self::ADMIN_ROLE, 403);
    }

    /**
     * @return array{id: int, name: string, email: string, role: string, is_active: bool}
     */
    private function present(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ];
    }
}
