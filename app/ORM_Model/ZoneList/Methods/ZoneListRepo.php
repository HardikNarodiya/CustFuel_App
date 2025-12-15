<?php

namespace App\ORM_Model\ZoneList\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ZoneList\Zone_List;

class ZoneListRepo extends BaseRepository implements ZoneListInterface
{
    public function __construct(Zone_List $zone_List)
    {
        parent::__construct($zone_List);
        $this->table = $zone_List;
    }
    private function SaveDetails(array $params): bool
    {
        return $this->InsertRecord($params);
    }
    public function FindZoneByName(string $zonename, &$issuccess): array
    {
        try {
            $zonename = ucfirst($zonename);
            $zone = $this->table->where('Zone_Name', 'like', '%' . $zonename . '%')->get();
            if ($zone == null) {
                return [];
            } else {
                return $zone->toArray();
            }
        } catch (ZoneListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function SaveZone(array $params, &$issuccess): bool
    {
        try {
            $where =  [
                'Zone_Name' => $params['Zone_Name']
            ];
            $result = $this->Find($where);
            if ($result) {
                return false;
            } else {
                return $this->SaveDetails($params);
            }
        } catch (ZoneListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }

    public function GetZone(): array
    {
        try {
            // $zone = $this->SelectDataWithoutWhere();
            $zone = Zone_List::join('Country_List', 'Country_List.id', '=', 'Zone_List.Country_Id')
                ->get([
                    'Zone_List.id',
                    'Country_List.Country_Name',
                    'Zone_Code',
                    'Zone_Name'
                ]);
            if (count($zone) == 0) {
                return [];
            } else {
                return $zone->toArray();
            }
        } catch (ZoneListException $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
    public function GetZoneByCountryId(int $countryid, &$issuccess): array
    {
        try {
            $where = [
                'Country_Id' => $countryid
            ];
            $result = $this->FindOrFail($where);
            if ($result == null) {
                return [];
            } else {
                return $result;
            }
        } catch (ZoneListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetZoneByZoneId(int $zoneid, &$issuccess): array
    {
        try {
            $result = $this->Find($zoneid);
            if ($result == null) {
                return [];
            } else {
                return $result;
            }
        } catch (ZoneListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
