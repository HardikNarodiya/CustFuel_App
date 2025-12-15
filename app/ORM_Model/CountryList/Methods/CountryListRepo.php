<?php

namespace App\ORM_Model\CountryList\Methods;

use App\ORM_Model\CountryList\Country_List;
use App\ORM_Model\ORM_Base\BaseRepository;

class CountryListRepo extends BaseRepository implements CountryListInterface
{
    public function __construct(Country_List $country_List)
    {
        parent::__construct($country_List);
        $this->table = $country_List;
    }

    public function GetCountry(): array
    {
        try {
            $country = $this->Get();
            if (count($country) == 0) {
                return [];
            } else {
                return $country;
            }
        } catch (CountryListException $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
