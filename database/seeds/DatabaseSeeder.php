<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(UserroleSeeder::class);
        $this->call(UserSeeder::class);
        // $this->call(ProductSeeder::class);      // For Test Product Table Only (Not used in KSRTC)
        $this->call(CountrySeeder::class);
        $this->call(ZoneSeeder::class);
        $this->call(StateSeeder::class);
        $this->call(DivisionSeeder::class);
        $this->call(DistrictSeeder::class);
        $this->call(DUTypeSeeder::class);
        $this->call(PumpTypeSeeder::class);
        $this->call(MOPTypeSeeder::class);
        $this->call(ProductDetailSeeder::class);        // All products(Product_Detail)       
        $this->call(PageListSeeder::class);
    }
}
