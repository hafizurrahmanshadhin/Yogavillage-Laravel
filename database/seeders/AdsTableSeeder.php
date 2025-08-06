<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there is at least one user and one category
        $user = User::first(); // Adjust if you have specific logic to retrieve users
        $category = Category::first(); // Adjust if you have specific logic to retrieve categories

        if (!$user || !$category) {
            $this->command->error('No users or categories found. Please seed users and categories first.');
            return;
        }

        $ads = [
            [
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => 'Vintage Car for Sale',
                'image' => 'uploads/Ad/pexels-alex-montes-892479-1820563.jpg',
                'description' => 'A well-maintained vintage car in excellent condition.',
                'location' => 'New York',
                'gender' => 'male',
                'price' => 15000.00,
                'email' => 'example@example.com',
                'number' => '123-456-7890',
            ],
            [
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => 'Designer Handbag',
                'image' => 'uploads/Ad/pexels-eberhardgross-707344.jpg',
                'description' => 'A stylish designer handbag for sale.',
                'location' => 'Los Angeles',
                'gender' => 'female',
                'price' => 1200.00,
                'email' => 'example@example.com',
                'number' => '098-765-4321',
            ],
            [
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => 'Handbag',
                'image' => 'uploads/Ad/pexels-sebastians-1276518.jpg',
                'description' => 'Lorem ipsum dolor sit amet.',
                'location' => 'Dhaka',
                'gender' => 'male',
                'price' => 200.00,
                'email' => 'exampl1e@example.com',
                'number' => '098-765-4321',
            ],
            [
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => 'Handbag',
                'image' => 'uploads/Ad/pexels-victorfreitas-600114.jpg',
                'description' => 'Lorem ipsum dolor sit amet.',
                'location' => 'Dhaka',
                'gender' => 'male',
                'price' => 200.00,
                'email' => 'exampl1e@example.com',
                'number' => '098-765-4321',
            ]
            // Add more sample ads here
        ];

        foreach ($ads as $ad) {
            Ad::create($ad); // Ensure your Ad model is set up for mass assignment
        }
    }
}
