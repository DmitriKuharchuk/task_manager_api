<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $num = str_pad((string)$i, 2, '0', STR_PAD_LEFT);
            User::updateOrCreate(
                ['email' => "user{$num}@example.com"],
                [
                    'name'              => "User {$num}",
                    'email_verified_at' => now(),
                    'password'          => Hash::make('password'),
                    'remember_token'    => Str::random(10),
                ]
            );
        }
    }
}
