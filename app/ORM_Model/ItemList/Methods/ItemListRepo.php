<?php

namespace App\ORM_Model\ItemList\Methods;

use App\ORM_Model\ItemList\Item_List;
use App\ORM_Model\ORM_Base\BaseRepository;

class ItemListRepo extends BaseRepository implements ItemListInterface
{
    public function __construct(Item_List $item_List)
    {
        parent::__construct($item_List);
        $this->table = $item_List;
    }
    private function InsertItemData(array $params): bool
    {
        return $this->InsertRecord($params);
    }
    private function UpdateItemData(array $params): bool
    {
        $item = $this->FindOrFail($params['id']);
        return $this->UpdateRecord($params, $item);
    }
    public function GetItemBySAPCode(string $sapcode, &$issuccess): array
    {
        try {
            $where = [
                'SAP_Code' => $sapcode
            ];
            $item = $this->Find($where);
            if ($item == null) {
                return [];
            } else {
                return $item;
            }
        } catch (ItemListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }
    public function SaveItemDetails(array $params, &$issuccess): bool
    {
        try {
            return $this->InsertItemData($params);
        } catch (ItemListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }
    public function UpdateItemDetails(array $params, &$issuccess): bool
    {
        try {
            $data['id'] = $params['Item_Id'];
            if (array_key_exists('Global_Is', $params)) {
                $data['Global_Id'] = $params['Global_Id'];
            }
            if (array_key_exists('Item_Name', $params)) {
                $data['Item_Name'] = $params['Item_Name'];
            }
            if (array_key_exists('SAP_Code', $params)) {
                $data['SAP_Code'] = $params['SAP_Code'];
            }
            if (array_key_exists('Long_Text', $params)) {
                $data['Long_Text'] = $params['Long_Text'];
            }
            if (array_key_exists('Short_Text', $params)) {
                $data['Short_Text'] = $params['Short_Text'];
            }
            if (array_key_exists('Loyalty_Code', $params)) {
                $data['Loyalty_Code'] = $params['Loyalty_Code'];
            }
            if (array_key_exists('Type', $params)) {
                $data['Type'] = $params['Type'];
            }
            if (array_key_exists('Unit', $params)) {
                $data['Unit'] = $params['Unit'];
            }
            if (array_key_exists('Modified_By', $params)) {
                $data['Modified_By'] = $params['Modified_By'];
            }
            if (array_key_exists('Modified_Date', $params)) {
                $data['Modified_Date'] = $params['Modified_Date'];
            }
            return $this->UpdateItemData($data);
        } catch (ItemListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }
    public function GetAllItemDetails(&$issuccess): array
    {
        try {
            $item = $this->get();
            if ($item == null) {
                return [];
            } else {
                return $item;
            }
        } catch (ItemListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }
    public function GetItemById($itemid, &$issuccess): array
    {
        try {
            $item = $this->Find($itemid);
            if ($item == null) {
                return [];
            } else {
                return $item;
            }
        } catch (ItemListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }
    public function GetLastStoredGlobalId(&$issuccess)
    {
        try {
            return $this->table::max('Global_Id');
        } catch (ItemListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return '';
        }
    }
}
