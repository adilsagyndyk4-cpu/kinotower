<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\SigninRequest;
use App\Http\Requests\Api\SignupRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController
{
    public function signup(SignupRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {
            $attributes = $request->validated();
            $attributes['password'] = $this->passwordForHash($attributes['password']);

            return $this->issueToken(User::create($attributes), 201);
        });
    }

    public function signin(SigninRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();
        $password = $this->passwordForHash($request->validated('password'));

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json(['status' => 'invalid', 'message' => 'Wrong email or password'], 401);
        }

        return $this->issueToken($user);
    }

    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }

    private function issueToken(User $user, int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('kinotower')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ], $status);
    }

    private function passwordForHash(string $password): string
    {
        // Preserve existing bcrypt passwords and support longer input without truncation.
        if (strlen($password) > 72 || str_contains($password, "\0") || str_starts_with($password, 'long:')) {
            return 'long:'.hash('sha256', $password);
        }

        return $password;
    }
}
