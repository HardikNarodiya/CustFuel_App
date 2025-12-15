<?php

namespace App\ORM_Model\Smart_Invoice\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\Smart_Invoice\Smart_Invoice;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

final class SmartInvoiceRepo extends BaseRepository implements SmartInvoiceInterface
{
    public function __construct(Smart_Invoice $smart_invoice)
    {
        parent::__construct($smart_invoice);
        $this->table = $smart_invoice;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    // public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    // {
    //     try {
    //         if ($isreturn) {
    //             $records = $this->CreateRecord($params, $issaved);
    //             if (!$issaved) {
    //                 throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
    //             } else {
    //                 return $records;
    //             }
    //         } else {
    //             $issaved = $this->InsertRecord($params);
    //             if (!$issaved) {
    //                 throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
    //             }
    //             return null;
    //         }
    //     } catch (Exception $ex) {
    //         $issaved = false;
    //         $this->WriteModelException($ex);
    //         return null;
    //     }
    // }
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
     * Search Record with primary key but no model not found exception
     * @return null|array     
     */
    public final function Search($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->Find($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new Exception("Exception thrown : " . static::class . " Model Search (Find) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    /**
     * Search record with primary key or fail will throw model not found exception
     * @return null|array
     */
    public final function SearchOrFail($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->FindOrFail($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model for Search Or Fail (Find or Fail) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Search record with any arguments
     * @return null|array
     */
    public function FindByROCode($sitecode, &$issuccess): array
    {
        try {
            $params = [
                'Site_Id' => $sitecode
            ];
            $site = $this->FindFirst($params);
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (SmartInvoiceException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    /**
     * Getting all permitted site records 
     * @return null|array
     */
    public final function Select($sitelist, bool &$isfound = true): ?array
    {
        try {
            $site = $this->table;
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site
                ->orderby('Site_Id', 'ASC')
                ->get();
            if ($site === null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Getting all records
     * @return null|array
     */
    public final function SelectAll(bool &$isfound = true): ?array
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
     * Search record with any arguments
     * @return null|array
     */
    public function FindByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->FindBy($data);
            if ($records == null) {
                return [];
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if (array_key_exists('Sid', $params)) {
                $data['Sid'] = $params['Sid'];
            }
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Transaction_Id', $params)) {
                $data['Transaction_Id'] = $params['Transaction_Id'];
            }
            if (array_key_exists('Cust_Tpin', $params)) {
                $data['Cust_Tpin'] = $params['Cust_Tpin'];
            }
            if (array_key_exists('Invoice_no', $params)) {
                $data['Invoice_no'] = $params['Invoice_no'];
            }
            if (array_key_exists('Flag', $params)) {
                $data['Flag'] = $params['Flag'];
            }
            if (array_key_exists('Request_json', $params)) {
                $data['Request_json'] = $params['Request_json'];
            }
            if (array_key_exists('Response_json', $params)) {
                $data['Response_json'] = $params['Response_json'];
            }
            if (array_key_exists('Json', $params)) {
                $data['Json'] = $params['Json'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Modified_By', $params)) {
                $data['Modified_By'] = $params['Modified_By'];
            }
            if (array_key_exists('Modified_Date', $params)) {
                $data['Modified_Date'] = $params['Modified_Date'];
            }
            if (array_key_exists('Data1', $params)) {
                $data['Data1'] = $params['Data1'];
            }
            if (array_key_exists('Data2', $params)) {
                $data['Data2'] = $params['Data2'];
            }
            if (array_key_exists('Data3', $params)) {
                $data['Data3'] = $params['Data3'];
            }
            if ($isreturn) {
                $records = $this->CreateRecord($data, $issaved);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->InsertRecord($data);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
}
