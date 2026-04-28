<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ConsultationPackage;
use Illuminate\Database\Seeder;

class ConsultationPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all products to work with
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('No products found. Please seed products first.');
            return;
        }

        // Check if specific product IDs exist, otherwise use available products
        $requiredProductIds = [18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28];
        $existingProductIds = Product::whereIn('id', $requiredProductIds)->pluck('id')->toArray();

        // If we don't have the exact product IDs, use the first available products
        if (count($existingProductIds) < 11) {
            $this->command->warn('Some required product IDs (18-28) do not exist. Using available products...');
            $availableProducts = $products->take(11);

            if ($availableProducts->count() < 11) {
                $this->command->error('Not enough products available. Need at least 11 products. Found: ' . $availableProducts->count());
                return;
            }

            // Map available products to our packages
            $productMapping = $availableProducts->pluck('id')->toArray();
        } else {
            // Use the specific product IDs
            $productMapping = $requiredProductIds;
        }

        $packages = [
            // Mounjaro Packages (matching your HTML structure)
            [
                'product_id' => $productMapping[0], // Mounjaro 2.5mg
                'treatment_type' => 'mounjaro',
                'dosage' => '2.5mg',
                'month_number' => 1,
                'package_name' => 'Mounjaro Kickstart',
                'duration' => 'Week 1-4 Supply',
                'description' => 'Starting dose for new patients. Gentle introduction to help your body adjust to treatment.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Starter dose for beginners',
                    'Professional support included'
                ],
                'is_maintenance' => false,
                'display_order' => 1,
            ],
            [
                'product_id' => $productMapping[1], // Mounjaro 5mg
                'treatment_type' => 'mounjaro',
                'dosage' => '5mg',
                'month_number' => 2,
                'package_name' => 'Mounjaro Build-Up',
                'duration' => 'Week 5-8 Supply',
                'description' => 'Second month dose increase for continued weight loss progress.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Increased effectiveness',
                    'Ongoing medical support'
                ],
                'is_maintenance' => false,
                'display_order' => 2,
            ],
            [
                'product_id' => $productMapping[2], // Mounjaro 7.5mg
                'treatment_type' => 'mounjaro',
                'dosage' => '7.5mg',
                'month_number' => 3,
                'package_name' => 'Mounjaro Boost',
                'duration' => 'Week 9-12 Supply',
                'description' => 'Third month dose for enhanced appetite control and weight loss.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Enhanced appetite control',
                    'Regular progress monitoring'
                ],
                'is_maintenance' => false,
                'display_order' => 3,
            ],
            [
                'product_id' => $productMapping[3], // Mounjaro 10mg
                'treatment_type' => 'mounjaro',
                'dosage' => '10mg',
                'month_number' => 4,
                'package_name' => 'Mounjaro Power-Up',
                'duration' => 'Week 13-16 Supply',
                'description' => 'Fourth month dose for maximum therapeutic benefit.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Optimal therapeutic dose',
                    'Maximum weight loss benefit'
                ],
                'is_maintenance' => false,
                'display_order' => 4,
            ],
            [
                'product_id' => $productMapping[4], // Mounjaro 12.5mg
                'treatment_type' => 'mounjaro',
                'dosage' => '12.5mg',
                'month_number' => 5,
                'package_name' => 'Mounjaro Rise Higher',
                'duration' => 'Week 17-20 Supply',
                'description' => 'Fifth month dose approaching maximum strength.',
                'features' => [
                    '4 pre-filled injection pens',
                    'High-strength dose',
                    'Sustained weight loss'
                ],
                'is_maintenance' => false,
                'display_order' => 5,
            ],
            [
                'product_id' => $productMapping[5], // Mounjaro 15mg
                'treatment_type' => 'mounjaro',
                'dosage' => '15mg',
                'month_number' => 6,
                'package_name' => 'Mounjaro Final Push',
                'duration' => 'Week 21+ Supply',
                'description' => 'Maximum maintenance dose for long-term weight management.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Maximum strength dose',
                    'Long-term maintenance'
                ],
                'is_maintenance' => true,
                'display_order' => 6,
            ],

            // Wegovy Packages (matching your HTML structure)
            [
                'product_id' => $productMapping[6], // Wegovy 0.25mg
                'treatment_type' => 'wegovy',
                'dosage' => '0.25mg',
                'month_number' => 1,
                'package_name' => 'Wegovy Start – for Month 1',
                'duration' => 'Week 1-4 Supply',
                'description' => 'Starting dose for new patients. Gentle introduction to Wegovy treatment.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Starter dose for beginners',
                    'Professional support included'
                ],
                'is_maintenance' => false,
                'display_order' => 1,
            ],
            [
                'product_id' => $productMapping[7], // Wegovy 0.5mg
                'treatment_type' => 'wegovy',
                'dosage' => '0.5mg',
                'month_number' => 2,
                'package_name' => 'Wegovy Progress – for 2',
                'duration' => 'Week 5-8 Supply',
                'description' => 'Second month dose increase for continued progress.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Increased effectiveness',
                    'Ongoing medical support'
                ],
                'is_maintenance' => false,
                'display_order' => 2,
            ],
            [
                'product_id' => $productMapping[8], // Wegovy 1mg
                'treatment_type' => 'wegovy',
                'dosage' => '1mg',
                'month_number' => 3,
                'package_name' => 'Wegovy Advance – for 3',
                'duration' => 'Week 9-12 Supply',
                'description' => 'Third month dose for enhanced appetite control.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Enhanced appetite control',
                    'Regular progress monitoring'
                ],
                'is_maintenance' => false,
                'display_order' => 3,
            ],
            [
                'product_id' => $productMapping[9], // Wegovy 1.7mg
                'treatment_type' => 'wegovy',
                'dosage' => '1.7mg',
                'month_number' => 4,
                'package_name' => 'Wegovy Boost – for 4',
                'duration' => 'Week 13-16 Supply',
                'description' => 'Fourth month dose approaching maximum strength.',
                'features' => [
                    '4 pre-filled injection pens',
                    'High therapeutic dose',
                    'Significant weight loss benefit'
                ],
                'is_maintenance' => false,
                'display_order' => 4,
            ],
            [
                'product_id' => $productMapping[10], // Wegovy 2.4mg
                'treatment_type' => 'wegovy',
                'dosage' => '2.4mg',
                'month_number' => 5,
                'package_name' => 'Wegovy Maintain – for 5+',
                'duration' => 'Week 17+ Supply',
                'description' => 'Maximum maintenance dose for long-term weight management.',
                'features' => [
                    '4 pre-filled injection pens',
                    'Maximum strength dose',
                    'Long-term maintenance'
                ],
                'is_maintenance' => true,
                'display_order' => 5,
            ],
        ];

        foreach ($packages as $packageData) {
            ConsultationPackage::create($packageData);
        }

        $this->command->info('Consultation packages seeded successfully!');
        $this->command->info('Created ' . count($packages) . ' consultation packages.');

        // Show which product IDs were used
        $usedProductIds = collect($packages)->pluck('product_id')->unique()->sort()->values();
        $this->command->info('Used product IDs: ' . $usedProductIds->implode(', '));
    }
}
