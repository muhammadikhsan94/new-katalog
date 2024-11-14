<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = [
            [
                'id' => '1',
                'image_url' => 'images/banner/1.jpg'

            ],
            [
                'id' => '2',
                'image_url' => 'images/banner/2.jpg'

            ],
            [
                'id' => '3',
                'image_url' => 'images/banner/3.jpg'

            ],
            [
                'id' => '4',
                'image_url' => 'images/banner/4.jpg'

            ],
            [
                'id' => '5',
                'image_url' => 'images/banner/5.jpg'

            ],
            [
                'id' => '6',
                'image_url' => 'images/banner/6.jpg'

            ],
            [
                'id' => '7',
                'image_url' => 'images/banner/7.jpg'

            ],
            [
                'id' => '8',
                'image_url' => 'images/banner/8.jpg'

            ],
        ];

        foreach ($items as $item) {
            Banner::firstOrCreate($item);
        }
    }
}
