<?php

use App\ORM_Model\PumpType\Pump_Type;
use Illuminate\Database\Seeder;

class PumpTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Pump_Type::truncate();
        Pump_Type::insert([
            [
                'Pump_Id' => 1,
                'Pump_Type' => 'Tatsuno'
            ],
            [
                'Pump_Id' => 14,
                'Pump_Type' => 'Provelco'
            ],
            [
                'Pump_Id' => 3,
                'Pump_Type' => 'Midco'
            ],
            [
                'Pump_Id' => 7,
                'Pump_Type' => 'Wayne'
            ],
            [
                'Pump_Id' => 9,
                'Pump_Type' => 'Gilbarco'
            ],
            [
                'Pump_Id' => 13,
                'Pump_Type' => 'Tokheim'
            ],
            [
                'Pump_Id' => 5,
                'Pump_Type' => 'L&T'
            ],
            [
                'Pump_Id' => 11,
                'Pump_Type' => 'Nuo Pignone'
            ],
            [
                'Pump_Id' => 2,
                'Pump_Type' => 'TatsunoPostMix'
            ],
            [
                'Pump_Id' => 4,
                'Pump_Type' => 'MidcoPostMix'
            ],
            [
                'Pump_Id' => 8,
                'Pump_Type' => 'WaynePostMix'
            ],
            [
                'Pump_Id' => 10,
                'Pump_Type' => 'GilbarcoPostMix'
            ],
            [
                'Pump_Id' => 6,
                'Pump_Type' => 'L&TPostMix'
            ],
            [
                'Pump_Id' => 12,
                'Pump_Type' => 'Nuo PignonePostMix'
            ],

            [
                'Pump_Id' => 26,
                'Pump_Type' => 'L&T 4 Digit'
            ],
            [
                'Pump_Id' => 28,
                'Pump_Type' => 'L&T Pacemaker'
            ],
            [
                'Pump_Id' => 20,
                'Pump_Type' => 'TOKHEIMQ330'
            ],
            [
                'Pump_Id' => 21,
                'Pump_Type' => 'Aplab'
            ],
            [
                'Pump_Id' => 15,
                'Pump_Type' => 'Midco Cobra'
            ],
            [
                'Pump_Id' => 16,
                'Pump_Type' => 'Midco SFH'
            ],
            [
                'Pump_Id' => 17,
                'Pump_Type' => 'Midco Accufill'
            ],
            [
                'Pump_Id' => 18,
                'Pump_Type' => 'L&T Topline'
            ],
            [
                'Pump_Id' => 19,
                'Pump_Type' => 'Gilbarco Tulip I'
            ],
            [
                'Pump_Id' => 22,
                'Pump_Type' => 'Midco Bullet'
            ],
            [
                'Pump_Id' => 23,
                'Pump_Type' => 'Midco MMS'
            ],
            [
                'Pump_Id' => 24,
                'Pump_Type' => 'L&T Sprint'
            ],
            [
                'Pump_Id' => 25,
                'Pump_Type' => 'Gilbarco Sprint'
            ],
            [
                'Pump_Id' => 27,
                'Pump_Type' => 'L&T Z Line'
            ],
            [
                'Pump_Id' => 29,
                'Pump_Type' => 'Gilbarco Tulip II'
            ],
            [
                'Pump_Id' => 30,
                'Pump_Type' => 'Tokheim PostMix'
            ],
            [
                'Pump_Id' => 31,
                'Pump_Type' => 'Gilbarco Endavour'
            ],
            [
                'Pump_Id' => 32,
                'Pump_Type' => 'Tokheim Kaizan'
            ],
            [
                'Pump_Id' => 33,
                'Pump_Type' => 'Tokheim 400T'
            ],
            [
                'Pump_Id' => 34,
                'Pump_Type' => 'Aplab Swadesh'
            ],
            [
                'Pump_Id' => 35,
                'Pump_Type' => 'Aplab Swadesh 07'
            ],
            [
                'Pump_Id' => 36,
                'Pump_Type' => 'Aplab Excel'
            ]
        ]);
    }
}
