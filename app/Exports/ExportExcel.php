<?php

namespace App\Exports;

//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportExcel implements FromArray, WithHeadings
{
    private $isreportflag;
    private $data;
    public function __construct($data, $reportflag)
    {
        $this->data = $data;
        $this->isreportflag = $reportflag;
    }

    /**
     * Excel Data
     */
    public function array(): array
    {
        return $this->data;
    }
    public function headings(): array
    {
        if ($this->isreportflag == 1) {
            // tallySales_report Report Header - 1
            return [
                'Inv Date',
                'Inv No',
                'Reference No',
                'Voucher Type',
                'Sales Ledger',
                'Party Name',
                'SKU Name',
                'Godown',
                'Qty',
                'Base Price',
                'Amount',
                'VAT',
                'Grand total',
                'NARRATION',
                'PO No',
                'PODate',
                'TruckNo',
                'Qty.',
                'Cost Center',
                'TSC Payable',
                'CNT',
                'Shift UDF',
                'Currency',
                'Customer Refrence No',
                'D Note No',

                //OLd

                // 'Inv Date',
                // 'Inv No',
                // 'Reference No.',
                // 'Sales Ledger',
                // 'SKU Name',
                // 'Qty',
                // 'Base Price',
                // 'Amount',
                // 'VAT',
                // 'Grand total',
                // 'NARRATION',
                // 'PO No',
                // 'PODate',
                // 'Qty',
                // 'Cost Center',
                // 'TSC Payable',
                // 'CNT ',
                // 'Shift UDF',
                // 'Currency',
                // 'Customer Refrence No',
                // 'D Note No'
            ];
        }
    }
}
