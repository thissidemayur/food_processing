<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'System Admin',
                'email' => 'admin@fps.local',
                'password' => Hash::make('Admin@12345'),
                'role' => UserRole::Admin->value,
            ],
            [
                'name' => 'Processing Staff',
                'email' => 'staff@fps.local',
                'password' => Hash::make('Staff@12345'),
                'role' => UserRole::ProcessingStaff->value,
            ],
            [
                'name' => 'QC Inspector',
                'email' => 'qc@fps.local',
                'password' => Hash::make('QC@12345678'),
                'role' => UserRole::QCInspector->value,
            ],
            [
                'name' => 'Distributor One',
                'email' => 'dist@fps.local',
                'password' => Hash::make('Dist@12345'),
                'role' => UserRole::Distributor->value,
            ],
            [
                'name' => 'Manager',
                'email' => 'manager@fps.local',
                'password' => Hash::make('Manager@12345'),
                'role' => UserRole::Manager->value,
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            $user->assignRole($role);
        }
    }
}