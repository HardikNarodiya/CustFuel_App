<?php

use App\ORM_Model\DistrictList\District_List;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        District_List::truncate();
        $district_list = [
            // India - 1
            [
                'Division_Id' => 1,
                'District_Name' => 'Vadodara',
                'District_Code' => 'Vadodara'
            ],
            // Zambia - 2
            [
                'Division_Id' => 2,
                'District_Name' => 'Lusaka',
                'District_Code' => 'Lusaka'
            ],
            [
                'Division_Id' => 2,
                'District_Name' => 'Mumbwa',
                'District_Code' => 'Mumbwa'
            ],
            [
                'Division_Id' => 2,
                'District_Name' => 'Chongwe',
                'District_Code' => 'Chongwe'
            ],
        ];
        District_List::insert($district_list);
    }
}
