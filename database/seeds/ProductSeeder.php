<?php

use App\ORM_Model\Fld_Product\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // This is for Test Base Project Only
        Product::truncate();
        factory(Product::class, 10)->create()->each(function ($user) {
            $user->save();
        });
    }
}
