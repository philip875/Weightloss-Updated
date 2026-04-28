<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GpLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Temporarily disable foreign key constraints
        Schema::disableForeignKeyConstraints();

        // Clear existing data
        DB::table('gp_locations')->truncate();

        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();

        $this->command->info('Reading GP locations data from SQL file...');

        // Path to the gp_locations.sql file
        $sqlFilePath = database_path('seeders/data/gp_locations.sql');
        
        // Check if file exists, if not, try alternative location
        if (!file_exists($sqlFilePath)) {
            $sqlFilePath = 'C:\Users\S.S.T\Downloads\gp_locations.sql';
        }

        if (!file_exists($sqlFilePath)) {
            $this->command->error('GP locations SQL file not found. Please place gp_locations.sql in database/seeders/data/ directory');
            return;
        }

        // Read the SQL file
        $sqlContent = file_get_contents($sqlFilePath);

        // Extract VALUES part using regex
        preg_match_all('/\((\d+),\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\'\)/', $sqlContent, $matches, PREG_SET_ORDER);

        $this->command->info('Found ' . count($matches) . ' GP locations. Importing...');

        $batchSize = 500;
        $batch = [];
        $imported = 0;

        foreach ($matches as $index => $match) {
            $batch[] = [
                'id' => $match[1],
                'practice_code' => $match[2],
                'practice_name' => $match[3],
                'org_code' => $match[4] ?: null,
                'sub_location_code' => $match[5] ?: null,
                'building_name' => $match[6] ?: null,
                'street' => $match[7] ?: null,
                'city' => $match[8] ?: null,
                'county' => $match[9] ?: null,
                'postcode' => $match[10] ?: null,
                'open_date' => $match[11] ?: null,
                'close_date' => $match[12] ?: null,
                'status_code' => $match[13] ?: null,
                'org_sub_type_code' => $match[14] ?: null,
                'parent_org_code' => $match[15] ?: null,
                'join_parent_date' => $match[16] ?: null,
                'left_parent_date' => $match[17] ?: null,
                'phone' => $match[18] ?: null,
                'prescribing_setting' => $match[19] ?: null,
                'ccg_code' => $match[20] ?: null,
                'type' => $match[21] ?: null,
                'gp_email' => null, // Will be populated by admin
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($batch) >= $batchSize) {
                DB::table('gp_locations')->insert($batch);
                $imported += count($batch);
                $this->command->info("Imported {$imported} GP locations...");
                $batch = [];
            }
        }

        // Insert remaining records
        if (!empty($batch)) {
            DB::table('gp_locations')->insert($batch);
            $imported += count($batch);
        }

        $this->command->info("✓ Successfully imported {$imported} GP locations!");
    }
}