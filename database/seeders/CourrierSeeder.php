<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Courrier;

class CourrierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courriers = [
            [
                'name' => 'Ahmad Ghozali',
                'level' => 1,
                'email' => 'AhmadGhozali@gmail.com',
                'phone' => '081234567890',
                'address' => 'Surabaya',
            ],
            [
                'name' => 'Rene Tara',
                'level' => 3,
                'email' => 'Rene2001@hotmail.com',
                'phone' => '081298765432',
                'address' => 'Jakarta',
            ],
            [
                'name' => 'Budiono Hadi Agung',
                'level' => 5,
                'email' => 'budibudi@gmail.com',
                'phone' => '082211223344',
                'address' => 'Bandung',
            ],
        ];

        foreach ($courriers as $courrier) {
            Courrier::create($courrier);
        }
    }
}
