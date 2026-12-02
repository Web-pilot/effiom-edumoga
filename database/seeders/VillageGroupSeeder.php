<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VillageGroup;
use App\Models\User;

class VillageGroupSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereIn('role', ['super_admin', 'admin'])
            ->first();

        if (!$admin) {
            throw new RuntimeException(
                'No administrator account found. Create an administrator first.'
            );
        }

        $groups = [
            'Ai-Ochonu',
            'Ai-Okwori',
            'Ai-Unata',
            'Ai-Oko',
            'Ai-Ugbaja',
        ];

        foreach ($groups as $group) {
            VillageGroup::firstOrCreate(
                ['group_name' => $group],
                ['registered_by' => $admin->id]
            );
        }
    }
}
