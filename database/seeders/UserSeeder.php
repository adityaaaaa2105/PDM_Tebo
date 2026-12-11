<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pdmtebo.or.id'],
            [
                'name' => 'Administrator PDM Tebo',
                'password' => Hash::make('pdm2026'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sekretaris@pdmtebo.or.id'],
            [
                'name' => 'Sekretaris PDM Tebo',
                'password' => Hash::make('pdm2026'),
                'role' => 'sekretaris',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@pdmtebo.or.id'],
            [
                'name' => 'Operator PDM Tebo',
                'password' => Hash::make('pdm2026'),
                'role' => 'operator',
            ]
        );
    }
}
