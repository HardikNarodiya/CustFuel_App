<?php

namespace App\ORM_Model\ProductList\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ProductList\Product_List;
use Exception;
use Illuminate\Support\Facades\DB;

class ProductListRepo extends BaseRepository implements ProductListInterface
{
    public function __construct(Product_List $product_List)
    {
        parent::__construct($product_List);
        $this->table = $product_List;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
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

    public function FindProductForCustomer($data, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->where('Site_Id', $data['Site_Id'])
                ->whereRaw('"Product_Name" ILIKE ?', ['%' . $data['Product_Name'] . '%'])->get();
            if ($records->isEmpty()) {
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
    //Find sites for price change 
    public function FindSiteByRocode($sitelist, $Product, bool &$isfound = true): array
    {
        try {
            $records = $this->table;
            if (is_array($sitelist)) {
                $records = $records->whereIn('Site_Id', $sitelist);
            }
            $records = $records->where('Product_No', $Product)
                ->orderBy('Site_Id', 'ASC')
                ->get([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Product_No',
                    'Product_Name',
                    'Price',
                    'Erp_Price'
                ]);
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

    //Find Product and price details by siteid for shiftend manual
    public function FetchProductBySite($rocode, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->where('Site_Id', $rocode)
                ->get([
                    'Sid',
                    'Site_Id',
                    'Product_No',
                    'Product_Name',
                    'Price'
                ]);
            if ($records == null) {
                return [];
            } else {
                return $records->mapWithKeys(function ($item) {
                    return [$item->Product_Name => [
                        'Sid' => $item->Sid,
                        'Site_Id' => $item->Site_Id,
                        'Product_No' => $item->Product_No,
                        'Product_Name' => $item->Product_Name,
                        'Price' => $item->Price
                    ]];
                })->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Find Product For DDL By Site
    public function FindProductBySid($sid, bool &$isfound = true): array
    {
        try {

            $records = $this->table->where('Sid', $sid)
                ->get([
                    'id',
                    'Product_No',
                    'Product_Name',
                    'Price'
                ]);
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

    //Find Require Product For Order Create Site Wise
    public function FetchProductForOrderBySiteId($siteid, bool &$isfound = true): array
    {
        try {
            $records = $this->table->where('Site_Id', $siteid)->orderby('Product_No')
                ->get([
                    'Product_No',
                    'Product_Name as Product',
                ]);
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

    //Get All products list
    public function GetAllProductList(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->select('Product_Name', 'Product_No')
                ->groupBy('Product_Name', 'Product_No')
                ->orderby('Product_No')
                ->get();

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

    //Find Products For Pricechange
    public function GetProductListBySiteId($data, bool &$isfound = true): array
    {
        try {
            $records = $this->table->Where('Sid', $data['Sid'])
                ->orderby('Product_No')
                ->get();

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
}
