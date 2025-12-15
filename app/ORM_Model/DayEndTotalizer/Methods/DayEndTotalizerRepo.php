<?php

namespace App\ORM_Model\DayEndTotalizer\Methods;

use App\ORM_Model\DayEndTotalizer\DayEnd_Totalizer;
use App\ORM_Model\ORM_Base\BaseRepository;

class DayEndTotalizerRepo extends BaseRepository implements DayEndTotalizerInterface
{
    function __construct(DayEnd_Totalizer $model)
    {
        parent::__construct($model);
        $this->table = $model;
    }
}
