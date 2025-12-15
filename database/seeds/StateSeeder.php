<?php

use App\ORM_Model\StateList\State_List;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        State_List::truncate();
        $states = [
            [
                'State_Name' => 'Gujarat',
                'State_Code' => 'GJ',
                'Zone_Id' => 7
            ]
        ];
        State_List::insert($states);

        // DB::unprepared("
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Orissa','Orissa','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Dadra und Nagar Hav.','Dadra und Nagar Hav.','5');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Maharashtra','Maharashtra','6');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Telangana','Telangana','7');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Punjab','Punjab','1');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Kerala','Kerala','4');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Arunachal Pradesh','Arunachal Pradesh','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Tripura','Tripura','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Uttarakhand','Uttarakhand','1');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('West Bengal','West Bengal','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Rajasthan','Rajasthan','2');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Megalaya','Megalaya','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Nagaland','Nagaland','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Sikkim','Sikkim','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Haryana','Haryana','1');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Jharkhand','Jharkhand','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Uttar Pradesh','Uttar Pradesh','1');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Gujarat','Gujarat','5');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Tamil Nadu','Tamil Nadu','4');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Manipur','Manipur','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Daman und Diu','Daman und Diu','5');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Chhattisgarh','Chhattisgarh','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Andhra Pradesh','Andhra Pradesh','7');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Assam','Assam','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Bihar','Bihar','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Karnataka','Karnataka','7');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Delhi','Delhi','1');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Mizoram','Mizoram','3');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Himachal Pradesh','Himachal Pradesh','1');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Pondicherry','Pondicherry','4');
        //     Insert into State_List(State_Name,State_Code,Zone_Id) values('Madhya Pradesh','Madhya Pradesh','6');
        // ");
    }
}
