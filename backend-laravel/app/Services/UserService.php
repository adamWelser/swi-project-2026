<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function all(): Collection
    {
        return User::orderBy('uid')->get();
    }

    public function byStatus(UserStatus $status): Collection
    {
        return User::where('status', $status->value)->orderBy('uid')->get();
    }

    public function find(int $id): User
    {
        return User::findOrFail($id);
    }

    public function findByEmail(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function create(array $data): User
    {
        if (User::where('email', $data['email'])->exists()) {
            throw ValidationException::withMessages([
                'email' => ['User with email '.$data['email'].' already exists'],
            ])->status(409);
        }
        if (User::where('name', $data['name'])->exists()) {
            throw ValidationException::withMessages([
                'name' => ['User with name '.$data['name'].' already exists'],
            ])->status(409);
        }

        return User::create($data);
    }

    public function update(int $id, ?string $name, ?string $email, ?string $password, ?UserStatus $status, ?UserRole $role = null): User
    {
        $user = $this->find($id);

        if ($name !== null && $name !== '' && $name !== $user->name) {
            $user->name = $name;
        }

        if ($email !== null && $email !== '' && $email !== $user->email) {
            if (User::where('email', $email)->where('uid', '!=', $id)->exists()) {
                throw ValidationException::withMessages(['email' => ['Email taken']])->status(409);
            }
            $user->email = $email;
        }

        if ($password !== null && $password !== '') {
            $user->password = $password; // hashed cast
        }

        if ($status !== null && $user->status !== $status) {
            $user->status = $status;
        }

        if ($role !== null && $user->role !== $role) {
            $user->role = $role;
        }

        $user->save();

        return $user;
    }

    public function delete(int $id): void
    {
        $user = $this->find($id);
        $user->tokens()->delete();
        $user->delete();
    }
}
