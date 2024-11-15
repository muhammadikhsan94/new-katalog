<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class ExportKoperasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $csvFile = fopen(base_path("database/data/ekoperasi.csv"), "r");

        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                User::create([
                    'photo' => null,
                    'name' => $data[1],
                    'username' => $data[2],
                    'email' => $data[2].'@gmail.com',
                    'address' => null,
                    'password' => \Hash::make($data[2]),
                    'role' => 'customer',
                    'a_koperasi' => 1,
                    'id_unit' => $data[7] == '' ? null : $data[7],
                    'soft_delete' => $data[8]
                ]);
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
