<?php

namespace App\ORM_Model\InvoiceData;

use Illuminate\Database\Eloquent\Model;

class Invoice_Data extends Model
{
        public $timestamps = false;

        protected $table = 'Invoice_Data';
        protected $fillable = [
                'id',
                'Sid',
                'Site_Id',
                'Invoice_No', //Consider as Denote_No
                'FCC_Ack',   // 0 => Pending, 1 => Used
                'Receive_Date',
                'FCC_Receive_Date',
                'Invoice_Generate_Date',
                'Para1', // Product Name
                'Para2', // Product quantity
                'Para3', //Transporter
                'Para4', //Driver
                'Para5', //TruckNumber,
                'Supply_Point', //Loaded Port/From
                'extra'
        ];
}
