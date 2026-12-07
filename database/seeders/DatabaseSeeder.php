<?php

namespace Database\Seeders;

use App\Models\Administrator;
use App\Models\Coach;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $admin = Administrator::create([
            'name' => 'Admin',
            'lastname' => 'Forge',
            'email' => 'admin@forge.gym',
            'password' => Hash::make('password'),
            'status' => 1,
        ]);

        $coach = Coach::create([
            'name' => 'Marko',
            'lastname' => 'Trener',
            'email' => 'coach@forge.gym',
            'password' => Hash::make('password'),
            'status' => 1,
        ]);

        $user = User::create([
            'name' => 'Ana',
            'lastname' => 'Član',
            'email' => 'user@forge.gym',
            'password' => Hash::make('password'),
            'status' => 0,
            'coach_id' => $coach->id,
        ]);

        User::factory(8)->create([
            'coach_id' => $coach->id,
            'status' => 1,
        ]);

        Coach::factory(3)->create(['status' => 1]);

        $programs = [
            ['program_name' => 'Full Body Starter', 'trening_weight' => 'Beginner'],
            ['program_name' => 'Hypertrophy Push', 'trening_weight' => 'Intermediate'],
            ['program_name' => 'Strength Cycle', 'trening_weight' => 'Advanced'],
            ['program_name' => 'Conditioning Circuit', 'trening_weight' => 'All levels'],
        ];

        foreach ($programs as $program) {
            TrainingProgram::create($program);
        }

        unset($admin, $user);
    }
}
