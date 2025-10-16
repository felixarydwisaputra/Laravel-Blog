<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()->create(
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'color' => 'bg-amber-500',
            ]
        );
        Category::factory()->create(
            [
                'name' => 'UI/UX',
                'slug' => 'ui-ux',
                'color' => 'bg-blue-500',
            ]
        );
        Category::factory()->create(
            [
                'name' => 'Machine Learning',
                'slug' => 'machine-learning',
                'color' => 'bg-green-500',
            ]
        );
        Category::factory()->create(
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'color' => 'bg-red-500',
            ]
        );
    }
}
