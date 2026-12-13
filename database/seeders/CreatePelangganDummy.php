<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreatePelangganDummy extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $password = Hash::make('password'); // di-hash sekali saja supaya cepat

        foreach (range(1, 100) as $i) {
            DB::table('pelanggans')->insert([
                'nama'       => $faker->name,
                'email'      => $faker->unique()->safeEmail,
                'password'   => $password,
                'no_hp'      => $faker->unique()->numerify('08##########'),
                'alamat'     => $faker->address,
                'role'       => 'pelanggan',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
