<?php

use App\ORM_Model\ZoneList\Zone_List;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $zones = [
            [
                'Zone_Name' => 'EAST',
                'Zone_Code' => '11600',
                'Country_Id' => 1
            ],
            [
                'Zone_Name' => 'NORTH CENTRAL',
                'Zone_Code' => '11120',
                'Country_Id' => 1
            ],
            [
                'Zone_Name' => 'NORTH WEST',
                'Zone_Code' => '11370',
                'Country_Id' => 1
            ],
            [
                'Zone_Name' => 'NORTH',
                'Zone_Code' => '11100',
                'Country_Id' => 1
            ],
            [
                'Zone_Name' => 'SOUTH CENTRAL',
                'Zone_Code' => '11770',
                'Country_Id' => 1
            ],
            [
                'Zone_Name' => 'SOUTH',
                'Zone_Code' => '11750',
                'Country_Id' => 1
            ],
            [
                'Zone_Name' => 'WEST',
                'Zone_Code' => '11350',
                'Country_Id' => 1
            ]
        ];

        Zone_List::truncate();
        Zone_List::insert($zones);                
    }
}
