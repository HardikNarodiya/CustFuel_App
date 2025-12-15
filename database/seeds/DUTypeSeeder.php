<?php

use App\ORM_Model\DuType\DU_Type;
use Illuminate\Database\Seeder;

class DUTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DU_Type::truncate();
        DU_Type::insert([
            [
                'Dispenser_Id' => 1,
                'Dispenser_Type' => 'Tatsuno',
            ],
            [
                'Dispenser_Id' => 14,
                'Dispenser_Type' => 'Provelco',
            ],
            [
                'Dispenser_Id' => 3,
                'Dispenser_Type' => 'Midco',
            ],
            [
                'Dispenser_Id' => 7,
                'Dispenser_Type' => 'Wayne',
            ],
            [
                'Dispenser_Id' => 9,
                'Dispenser_Type' => 'Gilbarco',
            ],
            [
                'Dispenser_Id' => 13,
                'Dispenser_Type' => 'Tokheim',
            ],
            [
                'Dispenser_Id' => 5,
                'Dispenser_Type' => 'L&T',
            ],
            [
                'Dispenser_Id' => 11,
                'Dispenser_Type' => 'Nuo Pignone',
            ],
            [
                'Dispenser_Id' => 21,
                'Dispenser_Type' => 'Aplab',
            ]
        ]);
    }
}
