<?php

namespace App\ORM_Model\ConnectionStatus\Methods;

use App\ORM_Model\ConnectionStatus\ConnectionStatus;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\Log;

class ConnectionRepo extends BaseRepository implements ConnectionInterface
{
    public function __construct(ConnectionStatus $connectionStatus)
    {
        parent::__construct($connectionStatus);
        $this->table = $connectionStatus;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $where = [
                'Site_Id' => $params['Site_Id']
            ];
            $result = $this->FindFirst($where);         // Check if site already present in Connection_Status
            if ($result) {
                // Nothing if already present
                return null;
            } else {
                if ($isreturn) {
                    $records = $this->CreateRecord($params, $issaved);
                    if (!$issaved) {
                        throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                    } else {
                        return $records;
                    }
                } else {
                    $issaved = $this->InsertRecord($params);
                    if (!$issaved) {
                        throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
                    }
                    return null;
                }
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    /**
     * Update and return if isreturn=true else only save
     * @return null|array
     */
    public final function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if ($isreturn) {
                $records = $this->UpdateTapRecord($params, $primarykey, $issaved);
                if (!$issaved && $records === null) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Tap Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->UpdateRecord($params, $primarykey);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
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
    public function GetOnlineSiteCount($sitelist): int
    {
        try {
            $count = $this->table::where('Status', 1);
            if (is_array($sitelist)) {
                $count = $count->whereIn('Sid', $sitelist);
            }
            $count = $count->count();
            return $count;
        } catch (ConnectionExceptions $ex) {
            Log::alert("ConnectionRepo_\n" . $ex);
            $this->WriteModelException($ex);
            return 0;
        }
    }

    public function GetOfflineSiteCount($sitelist): int
    {
        try {
            $count = $this->table::where('Status', 0);
            if (is_array($sitelist)) {
                $count = $count->whereIn('Sid', $sitelist);
            }
            $count = $count->count();
            return $count;
        } catch (ConnectionExceptions $ex) {
            $this->WriteModelException($ex);
            return 0;
        }
    }
}
