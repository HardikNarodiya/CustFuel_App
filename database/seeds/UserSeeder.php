<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Generate Fake Data
        // factory(User::class, 1)->create()->each(function ($user) {
        //     $user->save();
        // });
        User::truncate();
        User::insert(
            [
                'Name' => 'Relcon',
                'Login_Id' => 'Relcon',
                'password' => Hash::make('uni#rel@off'),
                'Role_Id' => 1,
                'Access' => 'All',
                'Create_Date' => date('Y-m-d H:i:s'),
                'Create_By' => 'Relcon'
            ]
        );
    }
}
