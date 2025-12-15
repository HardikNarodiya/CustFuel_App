<?php

namespace App\ORM_Model\ProductDetail\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ProductDetail\Product_Detail;
use Exception;

class ProductDetailRepo extends BaseRepository implements ProductDetailInterface
{
    public function __construct(Product_Detail $product_Detail)
    {
        parent::__construct($product_Detail);
        $this->table = $product_Detail;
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
}