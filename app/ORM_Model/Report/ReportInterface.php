<?php

namespace App\ORM_Model\Report;

interface ReportInterface
{
    public function GetDailysales(array $params, bool &$isfound = true): array;

    public function GetShiftReconciliation(array $params, bool &$isfound = true): array;

    public function GetDayReconciliation(array $params, bool &$isfound = true): array;

    public function GetMonthReconciliation(array $params, bool &$isfound = true): array;

    public function GetMonthShiftReconciliation(array $params, bool &$isfound = true): array;
}