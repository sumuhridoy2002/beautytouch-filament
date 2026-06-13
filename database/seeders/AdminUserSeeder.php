<?php

namespace Database\Seeders;

use App\Services\Auth\AdminAuthService;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminAuthService = app(AdminAuthService::class);

        $adminAuthService->createAdmin(
            name: 'BeautyTouch Admin',
            email: 'admin@beautytouch.com',
            password: 'password',
            role: 'super_admin',
        );
    }
}
