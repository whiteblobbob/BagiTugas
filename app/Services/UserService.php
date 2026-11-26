<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    public function createUser(array $attributes): User
    {
        $user = new User($attributes);
        $user->save();

        return $user;
    }

    public function getUsers(int $perPage): LengthAwarePaginator
    {
        return User::latest()->paginate($perPage);
    }

    public function getUser(string $id): User
    {
        return User::findOrFail($id);
    }

    public function updateUser(string $id, array $attributes): void
    {
        User::findOrFail($id)->update($attributes);
    }

    public function deleteUser(string $id): void
    {
        User::findOrFail($id)->delete();
    }
}
