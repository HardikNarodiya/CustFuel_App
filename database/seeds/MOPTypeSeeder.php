<?php

use App\ORM_Model\MOPType\MOP_Type;
use Illuminate\Database\Seeder;

class MOPTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MOP_Type::truncate();
        MOP_Type::insert([
            [
                'Type_Id' => 1,
                'Type_Name' => 'Cash'
            ],
            [
                'Type_Id' => 2,
                'Type_Name' => 'Credit Card'
            ],
            [
                'Type_Id' => 3,
                'Type_Name' => 'Local Account'
            ],
            [
                'Type_Id' => 4,
                'Type_Name' => 'Loyalty'
            ],
            [
                'Type_Id' => 5,
                'Type_Name' => 'Wallet'
            ],
            [
                'Type_Id' => 6,
                'Type_Name' => 'Fleet POS'
            ],
            [
                'Type_Id' => 7,
                'Type_Name' => 'Testing'
            ],
            [
                'Type_Id' => 8,
                'Type_Name' => 'Sampling'
            ],
            [
                'Type_Id' => 9,
                'Type_Name' => 'Own Use'
            ],
            [
                'Type_Id' => 10,
                'Type_Name' => 'Others'
            ],
            [
                'Type_Id' => 97,
                'Type_Name' => 'Fastlane(W)'
            ],
            [
                'Type_Id' => 98,
                'Type_Name' => 'Fastlane(WB)'
            ],
            [
                'Type_Id' => 99,
                'Type_Name' => 'Fastlane(C)'
            ]
        ]);
    }
}
