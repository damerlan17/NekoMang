<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@nekomang.test',
        ]);

        if (!$admin->exists) {
            $admin->username = 'Admin';

            $admin->password = Hash::make(
                'Admin12345!'
            );

            $admin->avatar_url = null;

            $admin->avatar_alt = null;
        }

        $admin->role_id = Role::where(
            'slug', 'admin'
        )->firstOrFail()->id;

        $admin->save();

        $reader = User::firstOrNew([
            'email' => 'reader@nekomang.test',
        ]);

        if (!$reader->exists) {
            $reader->username = 'Reader';

            $reader->password = Hash::make(
                'Reader12345!'
            );

            $reader->avatar_url = null;

            $reader->avatar_alt = null;
        }

        $reader->role_id = Role::where(
            'slug', 'reader'
        )->firstOrFail()->id;

        $reader->save();
    }
}
