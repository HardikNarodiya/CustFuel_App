<?php

namespace App\ORM_Model\PumpType\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\PumpType\Pump_Type;
use Exception;

class PumpTypeRepository extends BaseRepository implements PumpTypeInterface
{
    public function __construct(Pump_Type $pump_Type)
    {
        parent::__construct($pump_Type);
        $this->table = $pump_Type;
    }

    /**
     * Search First record with any arguments
     * @return null|array
     */
    public function FindFirstByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->FindFirst($data);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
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

    public function GetPumpmakeBydutype($duType, bool &$isfound = true): ?array
    {
        try {
            $records = $this->table::where('Pump_Type', 'like', '%' . $duType . '%')->get();
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
}
