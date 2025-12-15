<?php

use App\ORM_Model\UserRole\User_Role;
use Illuminate\Database\Seeder;

class UserroleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User_Role::truncate();
        User_Role::insert([
            [
                'Role_Id' => 1,
                'Role_Name' => 'SuperUser',
                'Discription' => 'Super User',
                'Page_Access' => 'a1,a2,b1,b2,b3,b4,b5,b6,b7,b8,b9,c1,d1,d2'
            ],
            [
                'Role_Id' => 2,
                'Role_Name' => 'Administrator',
                'Discription' => 'Administrator',
                'Page_Access' => 'a1,a2,b1,b2,b3,b4,b5,b6,b7,b8,b9,c1,d1,d2'
            ],
            [
                'Role_Id' => 3,
                'Role_Name' => 'Maintainance',
                'Discription' => 'Maintainance',
                'Page_Access' => 'a1,a2,b1,b2,b3,b4,b5,b6,b7,b8,b9'
            ],
            [
                'Role_Id' => 4,
                'Role_Name' => 'Others',
                'Discription' => 'Others',
                'Page_Access' => 'a1,a2,b1,b2,b3,b4,b5,b6,b7,b8,b9'
            ]
        ]);
    }
}
