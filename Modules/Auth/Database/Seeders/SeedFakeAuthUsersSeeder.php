<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\App\Models\User;
use Illuminate\Support\Facades\Hash;

class SeedFakeAuthUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'امیر حسین',
            'last_name'  => 'گاپله',
            'mobile'     => '09122114604',
            'password'   => Hash::make('123'),
        ]);
    }
}
