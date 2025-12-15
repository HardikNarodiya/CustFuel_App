<?php

use App\ORM_Model\CountryList\Country_List;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //DB::unprepared("INSERT INTO Country_List (Country_Name, Currency, Country_Code) VALUES ('INDIA', 'INR', 'IND');");
        Country_List::truncate();
        Country_List::create([
            'Country_Name' => 'INDIA',
            'Currency' => 'INR',
            'Country_Code' => 'IND'
        ]);
    }
}
