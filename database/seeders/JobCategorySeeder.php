<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Software development, IT, and technology roles'],
            ['name' => 'Healthcare', 'slug' => 'healthcare', 'description' => 'Medical, nursing, and healthcare positions'],
            ['name' => 'Finance', 'slug' => 'finance', 'description' => 'Banking, accounting, and financial services'],
            ['name' => 'Education', 'slug' => 'education', 'description' => 'Teaching, training, and educational roles'],
            ['name' => 'Marketing', 'slug' => 'marketing', 'description' => 'Digital marketing, advertising, and PR'],
            ['name' => 'Sales', 'slug' => 'sales', 'description' => 'Sales, business development, and account management'],
            ['name' => 'Engineering', 'slug' => 'engineering', 'description' => 'Mechanical, electrical, and civil engineering'],
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Graphic design, UI/UX, and creative roles'],
            ['name' => 'Customer Service', 'slug' => 'customer-service', 'description' => 'Customer support and service roles'],
            ['name' => 'Human Resources', 'slug' => 'human-resources', 'description' => 'HR, recruitment, and people management'],
            ['name' => 'Operations', 'slug' => 'operations', 'description' => 'Operations, logistics, and supply chain'],
            ['name' => 'Legal', 'slug' => 'legal', 'description' => 'Legal services and compliance roles'],
        ];

        foreach ($categories as $category) {
            \App\Models\JobCategory::create($category);
        }
    }
}
