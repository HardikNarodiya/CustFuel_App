<?php

namespace App\ORM_Model\DivisionList\Methods;

interface DivisionListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function GetDivisions(bool &$isfound = true): array;

    //set in session for use according to siteaccess
    public function FindDistinctDivision($sitelist): array;

    //Division fetch according to siteaccess list
    public function FindDivisionListById($DivisionId): array;

    //Get filter division list for site permission page
    public function GetFilterDivisions($divisionlist, bool &$isfound = true): array;
}
