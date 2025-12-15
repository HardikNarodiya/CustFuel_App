<?php

namespace App\ORM_Model\CustomerPayment\Methods;

interface CustomerPaymentInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    //Get customer Paymet list which is pendig approve by admin
    public function GetCustomerPaymentList($divisionlist, bool &$isfound = true);

    //Get customer Paymet list which is seen at payment page
    public function GetPaymentList($divisionlist, bool &$isfound = true);

    //Get customer Paymet list which is seen at payment page
    public function GetPaymentListbyCustId($cusid, bool &$isfound = true);

    //GK 27/11/2024
    public function getPaymentAprrove($divisionlist): array;

    public function DeletePayment($id);

    //Report - Payment Status Report
    public function GetPayStatusReportByCustId($params, bool &$isfound = true);
}
