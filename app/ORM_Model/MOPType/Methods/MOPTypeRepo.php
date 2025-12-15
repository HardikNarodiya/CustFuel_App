<?php

namespace App\ORM_Model\MOPType\Methods;

use App\ORM_Model\MOPType\MOP_Type;
use App\ORM_Model\ORM_Base\BaseRepository;

class MOPTypeRepo extends BaseRepository implements MOPTypeInterface
{
    public function __construct(MOP_Type $MOP_Type)
    {
        parent::__construct($MOP_Type);
        $this->table = $MOP_Type;
    }
}
