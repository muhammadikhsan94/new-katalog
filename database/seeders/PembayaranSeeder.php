<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Payment::create(
            [
                'bank' => 'BNI',
                'no_rekening' => '100100100'
            ]
        );
        \App\Models\Payment::create(
            [
                'bank' => 'BRI',
                'no_rekening' => '213234211'
            ]
        );
    }
}
