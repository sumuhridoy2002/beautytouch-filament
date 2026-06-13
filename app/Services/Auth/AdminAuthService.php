<?php

namespace App\Services\Auth;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminAuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function createAdmin(string $name, string $email, string $password, string $role): User
    {
        return DB::transaction(function () use ($name, $email, $password, $role): User {
            $user = $this->userRepository->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);

            $user->assignRole($role);

            return $user->load('roles');
        });
    }
}
