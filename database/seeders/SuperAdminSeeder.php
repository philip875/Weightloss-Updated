<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        SuperAdmin::create([
            'name' => 'Hamza',
            'email' => 'hamza@techsolutionspro.co.uk',
            'password' => Hash::make('H\'K6R.?Z6`1n'),
        ]);
    }
}