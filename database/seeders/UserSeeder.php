<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@maquis.test',
            'password' => config('demo.actif') ? \Illuminate\Support\Str::random(40) : 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Gérant',
            'email' => 'gerant@maquis.test',
            'password' => config('demo.actif') ? \Illuminate\Support\Str::random(40) : 'password',
            'role' => 'gerant',
        ]);

        User::create([
            'name' => 'Employé',
            'email' => 'employe@maquis.test',
            'password' => config('demo.actif') ? \Illuminate\Support\Str::random(40) : 'password',
            'role' => 'employe',
        ]);
    }
}
