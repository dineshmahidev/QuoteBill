<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function format(User $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role ?? 'Staff',
            'avatar' => $u->avatar ?? '',
            'createdAt' => $u->created_at?->toDateString() ?? now()->toDateString(),
        ];
    }

    public function index(): JsonResponse
    {
        $users = User::orderBy('id')->get()->map(fn ($u) => $this->format($u));
        return response()->json($users);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'role' => 'nullable|string',
            'avatar' => 'nullable|string',
            'password' => 'required|string|min:4',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'] ?? 'Staff',
            'avatar' => $data['avatar'] ?? '',
            'password' => $data['password'],
        ]);

        return response()->json($this->format($user), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string|max:120',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role' => 'sometimes|string',
            'avatar' => 'nullable|string',
            'password' => 'nullable|string|min:4',
        ]);

        $payload = [
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
            'role' => $data['role'] ?? $user->role,
            'avatar' => array_key_exists('avatar', $data) ? $data['avatar'] : $user->avatar,
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return response()->json($this->format($user));
    }

    public function destroy(int $id): JsonResponse
    {
        User::where('id', $id)->delete();
        return response()->json(['deleted' => true]);
    }
}
