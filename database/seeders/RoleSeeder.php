<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Читатель',
                'slug' => 'reader',
            ],
            [
                'name' => 'Администратор',
                'slug' => 'admin',
            ],
            [
                'name' => 'Модератор',
                'slug' => 'moderator',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                [
                    'slug' => $role['slug'],
                ],
                [
                    'name' => $role['name'],
                ]
            );
        }
    }
}
