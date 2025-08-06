<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Gorsa Bridge',
                'address' => 'Norway',
                'price' => 200.00,
                'gender' => 'male',
                'image_url' => 'https://images.pexels.com/photos/19210728/pexels-photo-19210728/free-photo-of-gorsa-bridge-en-norvege-vue-de-drone-chute-d-eau-montagne-pont.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Gorsa Bridge 2',
                'address' => 'Norway',
                'price' => 220.00,
                'gender' => 'others',
                'image_url' => 'https://images.pexels.com/photos/19210730/pexels-photo-19210730/free-photo-of-gorsa-bridge-en-norvege-vue-de-drone-chute-d-eau-montagne-pont.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Gorsa Bridge 3',
                'address' => 'Norway',
                'price' => 250.00,
                'gender' => 'female',
                'image_url' => 'https://images.pexels.com/photos/19210729/pexels-photo-19210729/free-photo-of-gorsa-bridge-en-norvege-vue-de-drone-chute-d-eau-montagne-pont.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Fairmont Le Château Frontenac',
                'address' => 'Quebec',
                'price' => 300.00,
                'gender' => 'others',
                'image_url' => 'https://images.pexels.com/photos/18874829/pexels-photo-18874829/free-photo-of-fairmont-le-chateau-frontenac-a-quebec-en-contre-plonge-avec-des-arbres.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Fairmont Le Château Frontenac 2',
                'address' => 'Quebec',
                'price' => 320.00,
                'gender' => 'male',
                'image_url' => 'https://images.pexels.com/photos/18874833/pexels-photo-18874833/free-photo-of-fairmont-le-chateau-frontenac-a-quebec-depuis-la-ville.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Fairmont Le Château Frontenac 3',
                'address' => 'Quebec',
                'price' => 350.00,
                'gender' => 'others',
                'image_url' => 'https://images.pexels.com/photos/18874838/pexels-photo-18874838/free-photo-of-fairmont-le-chateau-frontenac-a-quebec-de-pret.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Christmas Gift Box',
                'address' => 'Dhaka',
                'price' => 50.00,
                'gender' => 'female',
                'image_url' => 'https://images.pexels.com/photos/18186290/pexels-photo-18186290/free-photo-of-edible-cristmas-gift-box.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Fairmont Le Château Frontenac View',
                'address' => 'Quebec',
                'price' => 310.00,
                'gender' => 'others',
                'image_url' => 'https://images.pexels.com/photos/18874825/pexels-photo-18874825/free-photo-of-fairmont-le-chateau-frontenac-a-quebec-depuis-le-port.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Nature Scene',
                'address' => 'Unknown',
                'price' => 150.00,
                'gender' => 'others',
                'image_url' => 'https://images.pexels.com/photos/6348018/pexels-photo-6348018.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
            [
                'title' => 'Cat on Rocks',
                'address' => 'Unknown',
                'price' => 80.00,
                'gender' => 'others',
                'image_url' => 'https://images.pexels.com/photos/15597164/pexels-photo-15597164/free-photo-of-a-cat-sitting-on-top-of-some-rocks.jpeg?auto=compress&cs=tinysrgb&w=600',
                'status' => 'active'
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner); // Ensure your Banner model is set up for mass assignment
        }
    }
}
