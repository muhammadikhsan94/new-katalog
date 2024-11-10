<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Categories::create(
            [
                'title' => 'Dress',
                'soft_delete' => 0
            ]
        );
        \App\Models\Categories::create(
            [
                'title' => 'Shirt',
                'soft_delete' => 0
            ]
        );
    }
}
