<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserRoleSeeder::class,
            ProductCategorySeeder::class,
            OrderSeeder::class,
            ConsultationQuestionSeeder::class,
            ConsultationPackageSeeder::class,

        ]);
    }
}