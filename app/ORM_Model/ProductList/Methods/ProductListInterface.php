<?php

namespace App\ORM_Model\ProductList\Methods;

interface ProductListInterface
{

    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindProductForCustomer($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    //Find sites for price change 
    public function FindSiteByRocode($sitelist, $Product, bool &$isfound = true): array;

    //Find Product and price details by siteid for shiftend manual
    public function FetchProductBySite($rocode, bool &$isfound = true): array;

    //Find Product For DDL By Site
    public function FindProductBySid($sid, bool &$isfound = true): array;

    //Find Require Product For Order Create Site Wise
    public function FetchProductForOrderBySiteId($siteid, bool &$isfound = true): array;

    //Get All products list
    public function GetAllProductList(bool &$isfound = true): array;

    //Find Products For Pricechange
    public function GetProductListBySiteId($data, bool &$isfound = true): array;
}
