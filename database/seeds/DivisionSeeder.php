<?php

use App\ORM_Model\DivisionList\Division_List;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Division_List::truncate();      // Set Division  for Karan Project Zambia
        $division_list = [
            [
                'State_Id' => 1,
                'Division_Name' => 'India',
                'Division_Code' => 'India'
            ],
            [
                'State_Id' => 1,
                'Division_Name' => 'Zambia',
                'Division_Code' => 'Zambia'
            ],
        ];

        Division_List::insert($division_list);
    }
}
