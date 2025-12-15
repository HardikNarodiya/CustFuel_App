<?php

use App\ORM_Model\ProductDetail\Product_Detail;
use Illuminate\Database\Seeder;

class ProductDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product_detail = [
            [
                'Product_No' => 1,
                'Product_SAP_Code' => '1',
                'Product_Name' => 'HSD',
                'Product_Unit' => 'Ltr',
                'Product_Type' => 'Fuel',
                'Product_Color' => '#FF0000',
                'Created_By' => 'Relcon',
                'Created_Date' => '2022-02-16 16:55:01'
            ],
            [
                'Product_No' => 2,
                'Product_SAP_Code' => '2',
                'Product_Name' => 'MS',
                'Product_Unit' => 'Ltr',
                'Product_Type' => 'Fuel',
                'Product_Color' => '#008000',
                'Created_By' => 'Relcon',
                'Created_Date' => '2022-02-16 16:55:01'
            ],
            [
                'Product_No' => 3,
                'Product_SAP_Code' => '3',
                'Product_Name' => 'XTRAPREMIUM',
                'Product_Unit' => 'Ltr',
                'Product_Type' => 'Fuel',
                'Product_Color' => '#000000',
                'Created_By' => 'Relcon',
                'Created_Date' => '2022-02-16 16:55:01'
            ],
            [
                'Product_No' => 4,
                'Product_SAP_Code' => '4',
                'Product_Name' => 'XTRAMILE',
                'Product_Unit' => 'Ltr',
                'Product_Type' => 'Fuel',
                'Product_Color' => '#0000FF',
                'Created_By' => 'Relcon',
                'Created_Date' => '2022-02-16 16:55:01'
            ]
        ];

        Product_Detail::truncate();
        Product_Detail::insert($product_detail);
    }
}
