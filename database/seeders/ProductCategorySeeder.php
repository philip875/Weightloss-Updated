<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Main parent categories for weight loss products
        $mainCategories = [
            [
                'name' => 'Weight Loss Supplements',
                'description' => 'Natural and effective supplements to support your weight loss journey',
                'is_featured' => true,
                'sort_order' => 1,
                'meta_data' => json_encode([
                    'meta_title' => 'Weight Loss Supplements - Natural & Effective Solutions',
                    'meta_description' => 'Discover our range of high-quality weight loss supplements designed to support your health goals.',
                    'meta_keywords' => 'weight loss supplements, fat burners, metabolism boosters, appetite suppressants'
                ])
            ],
            [
                'name' => 'Fitness Equipment',
                'description' => 'Specialized equipment designed to enhance your weight loss workouts',
                'is_featured' => true,
                'sort_order' => 2,
                'meta_data' => json_encode([
                    'meta_title' => 'Fitness Equipment for Weight Loss - Maximize Your Results',
                    'meta_description' => 'Quality fitness equipment specifically designed to help you achieve your weight loss goals faster.',
                    'meta_keywords' => 'weight loss equipment, fitness gear, workout tools, exercise equipment'
                ])
            ],
            [
                'name' => 'Meal Replacement',
                'description' => 'Nutritious meal replacements and protein shakes for weight management',
                'is_featured' => true,
                'sort_order' => 3,
                'meta_data' => json_encode([
                    'meta_title' => 'Meal Replacements - Nutritious Weight Loss Solutions',
                    'meta_description' => 'Balanced meal replacement options that help control calories while providing essential nutrients.',
                    'meta_keywords' => 'meal replacement, protein shakes, weight loss shakes, nutrition'
                ])
            ],
            [
                'name' => 'Weight Loss Programs',
                'description' => 'Structured weight loss programs and digital guides',
                'is_featured' => false,
                'sort_order' => 4,
                'meta_data' => json_encode([
                    'meta_title' => 'Weight Loss Programs - Guided Paths to Success',
                    'meta_description' => 'Comprehensive weight loss programs designed by experts to help you reach your goals.',
                    'meta_keywords' => 'weight loss programs, diet plans, fitness guides, weight management'
                ])
            ],
            [
                'name' => 'Wellness & Support',
                'description' => 'Products to support overall wellness during your weight loss journey',
                'is_featured' => false,
                'sort_order' => 5,
                'meta_data' => json_encode([
                    'meta_title' => 'Wellness Support for Weight Loss - Holistic Solutions',
                    'meta_description' => 'Supporting products to enhance your weight loss experience and maintain overall wellness.',
                    'meta_keywords' => 'wellness products, weight loss support, health supplements, self-care'
                ])
            ]
        ];

        $now = Carbon::now();

        // Insert main categories and store their IDs
        $mainCategoryIds = [];
        
        foreach ($mainCategories as $category) {
            $id = DB::table('categories')->insertGetId([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'parent_id' => null,
                'is_active' => true,
                'is_featured' => $category['is_featured'],
                'sort_order' => $category['sort_order'],
                'meta_data' => $category['meta_data'],
                'created_at' => $now,
                'updated_at' => $now
            ]);
            
            $mainCategoryIds[$category['name']] = $id;
        }

        // Sub-categories
        $subCategories = [
            // Weight Loss Supplements sub-categories
            [
                'name' => 'Fat Burners',
                'description' => 'Supplements designed to increase metabolism and burn fat',
                'parent' => 'Weight Loss Supplements',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Appetite Suppressants',
                'description' => 'Natural supplements to help control hunger and cravings',
                'parent' => 'Weight Loss Supplements',
                'is_featured' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Metabolism Boosters',
                'description' => 'Products designed to enhance your metabolic rate',
                'parent' => 'Weight Loss Supplements',
                'is_featured' => false,
                'sort_order' => 3
            ],
            [
                'name' => 'Detox & Cleanse',
                'description' => 'Products that support body detoxification for weight loss',
                'parent' => 'Weight Loss Supplements',
                'is_featured' => false,
                'sort_order' => 4
            ],
            
            // Fitness Equipment sub-categories
            [
                'name' => 'Cardio Equipment',
                'description' => 'Equipment designed for maximum calorie burning',
                'parent' => 'Fitness Equipment',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Resistance Training',
                'description' => 'Tools to build muscle and increase metabolic rate',
                'parent' => 'Fitness Equipment',
                'is_featured' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Fitness Trackers',
                'description' => 'Devices to monitor your activity and weight loss progress',
                'parent' => 'Fitness Equipment',
                'is_featured' => false,
                'sort_order' => 3
            ],
            
            // Meal Replacement sub-categories
            [
                'name' => 'Protein Shakes',
                'description' => 'High-protein meal replacements for weight management',
                'parent' => 'Meal Replacement',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Nutrition Bars',
                'description' => 'Convenient nutrition bars for meal replacement or snacking',
                'parent' => 'Meal Replacement',
                'is_featured' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Low-Calorie Meals',
                'description' => 'Ready-to-eat meals with controlled calorie content',
                'parent' => 'Meal Replacement',
                'is_featured' => false,
                'sort_order' => 3
            ],
            
            // Weight Loss Programs sub-categories
            [
                'name' => 'Digital Guides',
                'description' => 'Downloadable guides and e-books for weight loss',
                'parent' => 'Weight Loss Programs',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Subscription Programs',
                'description' => 'Monthly subscription programs with ongoing support',
                'parent' => 'Weight Loss Programs',
                'is_featured' => false,
                'sort_order' => 2
            ],
            
            // Wellness & Support sub-categories
            [
                'name' => 'Sleep Support',
                'description' => 'Products to improve sleep quality for better weight loss',
                'parent' => 'Wellness & Support',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Stress Management',
                'description' => 'Products to help manage stress during weight loss',
                'parent' => 'Wellness & Support',
                'is_featured' => false,
                'sort_order' => 2
            ],
            [
                'name' => 'Hydration Products',
                'description' => 'Products to support proper hydration for weight loss',
                'parent' => 'Wellness & Support',
                'is_featured' => false,
                'sort_order' => 3
            ]
        ];

        // Insert sub-categories
        foreach ($subCategories as $category) {
            $parentId = $mainCategoryIds[$category['parent']] ?? null;
            
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'parent_id' => $parentId,
                'is_active' => true,
                'is_featured' => $category['is_featured'],
                'sort_order' => $category['sort_order'],
                'meta_data' => json_encode([
                    'meta_title' => $category['name'] . ' - Effective Weight Loss Solutions',
                    'meta_description' => $category['description'],
                    'meta_keywords' => strtolower(str_replace('\'', '', $category['name'])) . ', weight loss, ' . strtolower(str_replace('&', 'and', $category['parent']))
                ]),
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }
    }
}