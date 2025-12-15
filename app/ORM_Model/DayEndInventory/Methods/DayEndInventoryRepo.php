<?php

namespace App\ORM_Model\DayEndInventory\Methods;

use App\ORM_Model\DayEndInventory\DayEnd_Inventory;
use App\ORM_Model\ORM_Base\BaseRepository;

class DayEndInventoryRepo extends BaseRepository implements DayEndInventoryInterface
{
    function __construct(DayEnd_Inventory $model)
    {
        parent::__construct($model);
        $this->table = $model;
    }
}
