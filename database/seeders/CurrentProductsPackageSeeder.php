<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ConsultationPackage;
use Illuminate\Database\Seeder;

class CurrentProductsPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some products to associate with packages
        // You may need to adjust this based on your existing products
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('No products found. Please seed products first.');
            return;
        }

        // You may need to adjust these product IDs based on your actual product IDs
        $productIds = [18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28]; // Update these to match your actual product IDs

        $packages = [
            // Mounjaro Packages (matching your HTML structure)
            [
                'product_id' => 18, // Mounjaro 2.5mg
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
                'product_id' => 19, // Mounjaro 5mg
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
                'product_id' => 20, // Mounjaro 7.5mg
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
                'product_id' => 21, // Mounjaro 10mg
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
                'product_id' => 22, // Mounjaro 12.5mg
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
                'product_id' => 23, // Mounjaro 15mg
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
                'product_id' => 24, // Wegovy 0.25mg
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
                'product_id' => 25, // Wegovy 0.5mg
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
                'product_id' => 26, // Wegovy 1mg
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
                'product_id' => 27, // Wegovy 1.7mg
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
                'product_id' => 28, // Wegovy 2.4mg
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
    }
}
