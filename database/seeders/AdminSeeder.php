<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // User::create([
        //     'name' => "Alison Bucker",
        //     'email' => 'alison@bckcode.com.br',
        //     'password' => Hash::make('bckcode@#2021')
        // ]);
        User::create([
            'name' => "Admin",
            'email' => 'admin@permshield.com',
            'password' => Hash::make('Blades4u!')
        ]);
        User::create([
            'name' => "Aimee",
            'email' => 'aimee@permshield.com',
            'password' => Hash::make('Zapaimee2')
        ]);
    }
}
