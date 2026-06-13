<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /** @var list<string> */
    private array $roles = [
        'super_admin',
        'admin',
        'manager',
        'inventory_manager',
        'support_agent',
    ];

    public function run(): void
    {
        foreach ($this->roles as $role) {
            Role::query()->firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }
    }
}
