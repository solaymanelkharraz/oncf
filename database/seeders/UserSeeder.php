<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'login'    => 'soulayman',
            'password' => Hash::make('123456'), // Always hash passwords! [cite: 195]
            'nom'      => 'Elkharraz',
            'prenom'   => 'Soulayman',
            'email'    => 'soulayman@oncf.ma',
            'tel'      => '0600112233',
            'role'     => 'USER', // Default role for clients [cite: 112]
        ]);
    }
}
