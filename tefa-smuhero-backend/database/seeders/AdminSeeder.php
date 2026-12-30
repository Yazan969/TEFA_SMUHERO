<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Enums\Auth\UserStatus;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@smuhero.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin12345'),
                'status' => UserStatus::Active->value,
            ]
        );
        $admin->assignRole('admin');
    }
}
