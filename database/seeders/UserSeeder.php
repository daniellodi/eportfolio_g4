<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
Use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Ana López',
            'email' => 'ana.lopez@eportfolio.test',
            'password' => Hash::make('ana-secreta'),
        ]);
        User::factory(3)->create();
    }
}
