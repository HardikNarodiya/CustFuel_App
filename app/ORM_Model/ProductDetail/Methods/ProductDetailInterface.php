<?php

namespace App\ORM_Model\ProductDetail\Methods;

interface ProductDetailInterface
{
    public function FindFirstByArgument($data, bool &$isfound = true): array;
}
