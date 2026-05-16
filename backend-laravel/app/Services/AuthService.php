<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * @return array{token: string, user: User}
     */
    public function authenticate(string $email, string $password): array
    {
        if (! Auth::attempt(['email' => $email, 'password' => $password])) {
            throw ValidationException::withMessages([
                'email' => ['Invalid email or password'],
            ])->status(401);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();
            throw new AuthenticationException('Account is not activated yet');
        }

        // Revoke previous tokens for this user
        $user->tokens()->delete();

        $token = $user->createToken('api')->plainTextToken;

        return ['token' => $token, 'user' => $user];
    }

    public function register(string $name, string $email, string $password): User
    {
        if (User::where('email', $email)->exists()) {
            throw ValidationException::withMessages([
                'email' => ['Email already registered'],
            ])->status(409);
        }

        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => UserRole::PENDING,
            'status' => UserStatus::PENDING,
        ]);
    }

    public function approve(int $userId, UserStatus $status): User
    {
        /** @var User $user */
        $user = User::findOrFail($userId);

        $user->status = $status;

        if ($status === UserStatus::ACTIVE) {
            $user->role = UserRole::USER;
        }

        $user->save();

        return $user;
    }

    public function logout(User $user): void
    {
        $currentToken = $user->currentAccessToken();

        if ($currentToken) {
            $currentToken->delete();
        } else {
            $user->tokens()->delete();
        }
    }
}
