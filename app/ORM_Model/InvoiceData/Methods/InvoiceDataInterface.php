<?php

namespace App\ORM_Model\InvoiceData\Methods;

interface InvoiceDataInterface
{
    public function FindInvoiceById($sid, $invoice_no, &$issuccess): array;

    public function UpdateInvoice(array $params): bool;

    public function SaveInvoice(array $params): bool;

    public function GetInvoiceDataBySite($data, &$issuccess): array;

    //save button in operation goodsreceipt
    public function SaveGoodsReceiptData($params, &$issaved): bool;

    //display prev record
    public function GetGoodsReceiptData($sitelist, &$isfound): array;

    //get invoice data by rocode -- API
    public function FindInvoiceByRocode($rocode, &$isfound): ?array;

    //update invoice data set FCC_Ack =1 --- API
    public function UpdateInvoiceData($params, &$issaved): bool;

    //Goods Receipt Data Report
    public function FindInvoiceData($params, bool &$isfound = true): array;

    // get Invoice By SiteID AND Product Name WIth Status FCC_Ack=0
    public function FindInvoiceByProduct(array $params, bool &$isfound = true): array;

    //get invoice data by dnote no 
    public function GetInvoiceDataByDnoteno(array $params, bool &$isfound =  true): array;

    // Find InvoiceNo(DenoteNo) to For GoodReceipt
    public function FindDenoteNo($params, bool &$isfound = true): bool;

    //Offloading summary in daily sales report
    public function FindOffloadingsummary($params, bool &$isfound = true): array;

    //fetch site from invoice_data table extra json field for stock in operation
    public function FindStockInSite(): array;

    public function GetStockInInvoiceBySite($data, &$issuccess): array;
}
