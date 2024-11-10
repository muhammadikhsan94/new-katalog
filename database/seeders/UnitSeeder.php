<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Unit::create(
            [
                'name' => 'Yayasan',
                'soft_delete' => 0
            ]
        );
        \App\Models\Unit::create(
            [
                'name' => 'PB 1',
                'soft_delete' => 0
            ]
        );
    }
}
