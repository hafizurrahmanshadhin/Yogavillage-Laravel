<?php

namespace Database\Seeders;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Meditation', 'image_url' => 'backend/images/Category/maditation.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(1)],
            ['name' => 'Tantra', 'image_url' => 'backend/images/Category/tantra.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(2)],
            ['name' => 'Ayurveda', 'image_url' => 'backend/images/Category/ayurveda.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(3)],
            ['name' => 'Massage', 'image_url' => 'backend/images/Category/message.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(4)],
            ['name' => 'Yoga', 'image_url' => 'backend/images/Category/yoga.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(5)],
            ['name' => 'Coaching', 'image_url' => 'backend/images/Category/coacing.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(6)],
            ['name' => 'Dance', 'image_url' => 'backend/images/Category/dance.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(7)],
            ['name' => 'Self-Exploration Tools', 'image_url' => 'backend/images/Category/self-explationtools.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(8)],
            ['name' => 'Spiritual Practices', 'image_url' => 'backend/images/Category/spiritual.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(9)],
            ['name' => 'Energy Healing', 'image_url' => 'backend/images/Category/energy healing.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(10)],
            ['name' => 'Relationship', 'image_url' => 'backend/images/Category/ralationship.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(11)],
            ['name' => 'Breathwork', 'image_url' => 'backend/images/Category/breathwork.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(12)],
            ['name' => 'Healing Therapy', 'image_url' => 'backend/images/Category/healing therapy.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(13)],
            ['name' => 'Sound Healing', 'image_url' => 'backend/images/Category/sound healing.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(14)],
            ['name' => 'Mind-Body Practices', 'image_url' => 'backend/images/Category/mind body.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(15)],
            ['name' => 'Music', 'image_url' => 'backend/images/Category/music.png', 'status' => 'active', 'created_at' => Carbon::now()->addMinute(16)],
        ];

        // Assuming mass assignment is set correctly on Category model
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
