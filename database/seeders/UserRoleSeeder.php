<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\SuperAdmin;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Dispensary;

class UserRoleSeeder extends Seeder
{
    public function run()
    {
        SuperAdmin::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('superadmin12'),
        ]);

        Doctor::create([
            'name' => 'Dr. Shahazain',
            'email' => 'doctor@gmail.com',
            'password' => Hash::make('doctor12'),
        ]);

        User::create([
            'name' => 'Bilal',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('customer12')
        ]);

        Dispensary::create([
            'name' => 'Dispensary One',
            'email' => 'dispensary@gmail.com',
            'password' => Hash::make('dispensary12'),
        ]);
    }
}
