<?php

namespace App\ORM_Model\DuType\Methods;

use App\ORM_Model\DuType\DU_Type;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;

class DuTypeRepo extends BaseRepository implements DuTypeInterface
{
    function __construct(DU_Type $model)
    {
        parent::__construct($model);
        $this->table = $model;
    }

    /**
     * Getting all records
     * @return null|array
     */
    public final function Select(bool &$isfound = true): ?array
    {
        try {
            $records = $this->Get($isfound);
            if ($records === null) {
                return null;
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
}
