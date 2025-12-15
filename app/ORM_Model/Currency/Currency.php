<?php

namespace App\ORM_Model\Currency;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    public $timestamps = false;

    protected $table = 'currency';

    protected $fillable = [
        'Currencytype',
        'Module',
        'Currencyvalue',
        'Create_By',
        'Create_Date'
    ];
}
