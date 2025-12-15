<?php

namespace App\ORM_Model\Report;

use App\Helper\CommonHelper;
use App\ORM_Model\DayEnd\Methods\DayEndInterface;
use App\ORM_Model\DeliveryData\Methods\DeliveryDataInterface;
use App\ORM_Model\Inventory\Methods\InventoryInterface;
use App\ORM_Model\MeterData\Methods\MeterDataInterface;
use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ShiftEnd\Methods\ShiftEndInterface;
use App\ORM_Model\ShiftInventory\Methods\ShiftInventoryInterface;
use App\ORM_Model\StockData\Methods\StockDataInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\Report\DateTime;
use Exception;

class ReportRepo extends BaseRepository implements ReportInterface
{
    protected $shiftEnd;
    protected $shiftInventoryRepo;
    protected $transactionsRepo;
    protected $deliveryRepo;
    protected $dayEndRepo;
    protected $stockDataRepo;
    protected $meterDataRepo; // Dayend_Totalizer
    protected $inventoryRepo;
    protected $shiftEndManualRepo;
    protected $deliveryDataManualRepo;
    public function __construct(
        ShiftEndInterface $shiftEndInterface,
        ShiftInventoryInterface $shiftInventoryInterface,
        TransactionsInterface $transactionsInterface,
        DeliveryDataInterface $deliveryDataInterface,
        DayEndInterface $dayEndInterface,
        StockDataInterface $stockDataInterface,
        MeterDataInterface $meterDataInterface,
        InventoryInterface $inventoryInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface
    ) {
        $this->shiftEnd = $shiftEndInterface;
        $this->shiftInventoryRepo = $shiftInventoryInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->deliveryRepo = $deliveryDataInterface;
        $this->dayEndRepo = $dayEndInterface;
        $this->stockDataRepo = $stockDataInterface;
        $this->meterDataRepo = $meterDataInterface;
        $this->inventoryRepo = $inventoryInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
    }

    public function GetDailysales(array $params, bool &$isfound = true): array
    {
        try {
            $dayend = $this->dayEndRepo->GetDayEndByCloseTime($params);
            $array_main = [];
            $dayid = [];
            $sid = [];

            for ($i = 0; $i < count($dayend); $i++) {
                $temparray = [
                    'Site_Id' => $dayend[$i]['Site_Id'],
                    'Day_Id' => $dayend[$i]['Day_Id'],
                    'Open_Time' => $dayend[$i]['Open_Time'],
                    'Close_Time' => $dayend[$i]['Close_Time'],
                    'Date' => $dayend[$i]['Close_Time'],
                    'Pump_No' => '',
                    'Nozzle_No' => '',
                    'Product' => '',
                    'Start_Tot' => "0.00",
                    'End_Tot' => "0.00",
                    'Total_Sale' => "0.00",
                    'Cum_Total_Sale' => "0.00"
                ];
                $array_main[] = $temparray;
                array_push($sid, $dayend[$i]['Sid']);
                array_push($dayid, $dayend[$i]['Day_Id']);
            }
            if (count($dayid) > 0) {
                $meterData = $this->meterDataRepo->GetMeterDataById($dayid, $sid);

                $data = [
                    'Open_Time' => $dayend[0]['Open_Time'],
                    'Close_Time' => $dayend[count($dayend) - 1]['Close_Time'],
                ];
                //Open_Time:"2022-01-18 13:17:39"  Close_Time: 2022-01-23 23:58:00
                $transaction = $this->transactionsRepo->GetTransactionsForDailySales($data, $sid);
                for ($k = 0; $k < count($meterData); $k++) {

                    // if ($array_main[$k]['Day_Id'] == $meterData[$k]['Record_Id']) {
                    $array_main[$k]['Start_Tot'] = $meterData[$k]['Start_Meter'];
                    $array_main[$k]['End_Tot'] = $meterData[$k]['End_Meter'];
                    $array_main[$k]['Pump_No'] = $meterData[$k]['Pump_No'];
                    $array_main[$k]['Nozzle_No'] = $meterData[$k]['Nozzle_No'];
                    $array_main[$k]['Total_Sale'] = number_format($meterData[$k]['End_Meter'] -  $meterData[$k]['Start_Meter'], 2, '.', '');
                    if ($k == 0) {
                        $array_main[$k]['Cum_Total_Sale'] = number_format($array_main[$k]['Total_Sale'], 2, '.', '');
                    } else {
                        $data = $array_main[$k - 1]['Cum_Total_Sale'] + $array_main[$k]['Total_Sale'];
                        $array_main[$k]['Cum_Total_Sale'] = number_format($data, 2, '.', '');
                    }

                    // }
                }
                for ($i = 0; $i < count($array_main); $i++) {
                    $volume = 0;
                    $productname = 'Diesel';
                    for ($j = 0; $j < count($transaction); $j++) {
                        // $productname = $transaction[$j]['Product_Name'];
                        if ($transaction[$j]['Transaction_Date'] >= $array_main[$i]['Open_Time'] && $transaction[$j]['Transaction_Date'] <= $array_main[$i]['Close_Time']) {

                            if ($transaction[$j]['Pump_No'] == $array_main[$i]['Pump_No']) {
                                if ($transaction[$j]['Nozzle_No'] == $array_main[$i]['Nozzle_No']) {
                                    // $volume += $transaction[$j]['Volume'];
                                    $productname = $transaction[$j]['Product_Name'];
                                }
                            }
                        }
                    }
                    // $array_main[$i]['Total_Sale'] = number_format($volume, 2, '.', '');
                    $array_main[$i]['Product'] = $productname;
                    // if ($i == 0) {
                    //     $array_main[$i]['Cum_Total_Sale'] = number_format($volume, 2, '.', '');
                    // } else {
                    //     $data = $array_main[$i - 1]['Cum_Total_Sale'] + $volume;
                    //     $array_main[$i]['Cum_Total_Sale'] = number_format($data, 2, '.', '');
                    // }
                }
            }
            return $array_main;
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Shift Recon.. (Working)
    public function GetShiftReconciliation(array $params, bool &$isfound = true): array
    {
        try {
            $arrayreconcilation = [];
            // $shift = $this->shiftEnd->GetShiftList($params); //not working
            $shift = $this->shiftEndManualRepo->GetShiftendManualList($params);

            $shiftid = [];
            foreach ($shift as $val) {
                array_push($shiftid, $val['Shift_Id']);
                $temparray = [
                    'Site_Id' => $val['Site_Id'],
                    'Shift_Id' => $val['Shift_Id'],
                    'Open_Time' => $val['Open_Time'],
                    'Close_Time' => $val['Close_Time'],
                    'Tank_No' => '',
                    'Product_Name' => isset($val['Product_Name']) ? $val['Product_Name'] : '',
                    'Opening_Stock' => '0.00',
                    'Close_Stock' => '0.00',
                    'Receipt' => '0.00',
                    'Dip_sale' => '0.00',
                    'Transaction_Sale' => '0.00',
                    'Variation' => '0.00',
                    'Accum_Short' => '0.00',
                    'Accum_Sale' => '0.00',
                    'Short' => '0.00',
                ];
                $arrayreconcilation[] = $temparray;
            }
            if (count($shiftid) > 0) {
                $params['Start_Shift'] = $shift[0]['Open_Time'];
                $params['End_Shift'] = $shift[count($shift) - 1]['Close_Time'];
                $stockdata = $this->shiftInventoryRepo->GetShiftInventory($shiftid, $params['Sid']);
                $delivery = $this->deliveryDataManualRepo->GetReconcilationDelivery($params); //Modified (24012025)
                // $delivery = $this->deliveryRepo->GetReconcilationDelivery($params);
                $transaction = $this->transactionsRepo->GetTransactionForReconcilation($params);
                for ($i = 0; $i < count($arrayreconcilation); $i++) {
                    $shiftindex = array_search($arrayreconcilation[$i]['Shift_Id'], array_column($stockdata, 'Record_Id'));
                    if ($shiftindex === false) {
                        $shiftindex = -1;
                    }
                    if ($shiftindex >= 0) {
                        $startvol = 0;
                        $endvol = 0;
                        $arrayreconcilation[$i]['Tank_No'] = $stockdata[$shiftindex]['Tank_No'];
                        // $arrayreconcilation[$i]['Product_Name'] = $stockdata[$shiftindex]['Product_Name'];
                        for ($j = 0; $j < count($stockdata); $j++) {
                            // calculate Stock  Product wise
                            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                                if ($stockdata[$j]['Record_Id'] == $arrayreconcilation[$i]['Shift_Id']) {
                                    if ($stockdata[$j]['Product_Name'] == $arrayreconcilation[$i]['Product_Name']) {
                                        $startvol += $stockdata[$j]['Start_Volume'];
                                        $arrayreconcilation[$i]['Opening_Stock'] = number_format($startvol, 2, '.', '');
                                        $endvol += $stockdata[$j]['End_Volume'];
                                        $arrayreconcilation[$i]['Close_Stock'] = number_format($endvol, 2, '.', '');
                                    }
                                }
                            } else {
                                if ($stockdata[$j]['Record_Id'] == $arrayreconcilation[$i]['Shift_Id']) {
                                    $startvol += $stockdata[$j]['Start_Volume'];
                                    $arrayreconcilation[$i]['Opening_Stock'] = number_format($startvol, 2, '.', '');
                                    $endvol += $stockdata[$j]['End_Volume'];
                                    $arrayreconcilation[$i]['Close_Stock'] = number_format($endvol, 2, '.', '');
                                }
                            }
                        }
                        //New logic From(26122024)
                        // DipSale(Book stock) = Opening_Stock - Transaction_Sale(Day Sale) + Receipt(oflodedstock)+PumpTest
                        // variation(Day Short) = Close_Stock - DipSale(Book stock)

                        // $arrayreconcilation[$i]['Dip_sale'] = $arrayreconcilation[$i]['Opening_Stock'] - $arrayreconcilation[$i]['Close_Stock'];
                    }
                    $receipt = 0;
                    for ($j = 0; $j < count($delivery); $j++) {
                        if ($delivery[$j]['Sys_Gen_Time'] >= $arrayreconcilation[$i]['Open_Time'] && $delivery[$j]['Sys_Gen_Time'] <= $arrayreconcilation[$i]['Close_Time']) {

                            // calculate Delivery(Receipt)  Product wise
                            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                                if ($delivery[$j]['Product_Name'] == $arrayreconcilation[$i]['Product_Name']) {
                                    $receipt += $delivery[$j]['Net_Volume'];
                                    $arrayreconcilation[$i]['Receipt'] = number_format($receipt, 2, '.', '');
                                }
                            } else {
                                $receipt += $delivery[$j]['Net_Volume'];
                                $arrayreconcilation[$i]['Receipt'] = number_format($receipt, 2, '.', '');
                            }
                        }
                    }
                    // $arrayreconcilation[$i]['Dip_sale'] = number_format($arrayreconcilation[$i]['Dip_sale'] + $arrayreconcilation[$i]['Receipt'], 2, '.', '');
                    $volume = 0;
                    for ($j = 0; $j < count($transaction); $j++) {

                        if ($transaction[$j]['Transaction_Date'] >= $arrayreconcilation[$i]['Open_Time'] && $transaction[$j]['Transaction_Date'] <= $arrayreconcilation[$i]['Close_Time']) {
                            // calculate TRX  Product wise                            
                            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                                if ($transaction[$j]['Product_Name'] == $arrayreconcilation[$i]['Product_Name']) {
                                    $volume += $transaction[$j]['Volume'];
                                    $arrayreconcilation[$i]['Transaction_Sale'] = number_format($volume, 2, '.', '');
                                }
                            } else {
                                $volume += $transaction[$j]['Volume'];
                                $arrayreconcilation[$i]['Transaction_Sale'] = number_format($volume, 2, '.', '');
                            }
                        }
                    }
                    //New logic From(26122024)
                    // DipSale(Book stock) = Opening_Stock - Transaction_Sale(Day Sale) + Receipt(oflodedstock)+PumpTest
                    // variation(Day Short) = Close_Stock - DipSale(Book stock)

                    $Dip_sale = $arrayreconcilation[$i]['Opening_Stock'] - $arrayreconcilation[$i]['Transaction_Sale'] + $arrayreconcilation[$i]['Receipt'];
                    $arrayreconcilation[$i]['Dip_sale'] = number_format($Dip_sale, 2, '.', '');
                    $Variation = $arrayreconcilation[$i]['Close_Stock'] - $arrayreconcilation[$i]['Dip_sale'];
                    $arrayreconcilation[$i]['Variation'] = number_format($Variation, 2, '.', '');

                    // $arrayreconcilation[$i]['Variation'] = number_format($arrayreconcilation[$i]['Transaction_Sale'] - $arrayreconcilation[$i]['Dip_sale'], 2, '.', '');
                    // if ($i == 0) {
                    //     $arrayreconcilation[$i]['Accum_Short'] = $arrayreconcilation[$i]['Variation'];
                    //     $arrayreconcilation[$i]['Accum_Sale'] = $arrayreconcilation[$i]['Transaction_Sale'];
                    // } else {
                    //     $AccumShort =  $arrayreconcilation[$i - 1]['Accum_Short'] + $arrayreconcilation[$i]['Variation'];
                    //     $arrayreconcilation[$i]['Accum_Short'] = number_format($AccumShort, 2, '.', '');
                    //     $AccumSale =  $arrayreconcilation[$i - 1]['Accum_Sale'] + $arrayreconcilation[$i]['Transaction_Sale'];
                    //     $arrayreconcilation[$i]['Accum_Sale'] = number_format($AccumSale, 2, '.', '');

                    // }


                    //drashti
                    $product = $arrayreconcilation[$i]['Product_Name'];
                    if (!isset($productAccumulation[$product])) {
                        // Initialize accumulation for this product if not already set
                        $productAccumulation[$product] = [
                            'Accum_Short' => 0,
                            'Accum_Sale' => 0,
                            'Cuml_Bookstock' => 0
                        ];
                    }

                    if ($i == 0 || $arrayreconcilation[$i]['Product_Name'] !== $arrayreconcilation[$i - 1]['Product_Name']) {
                        // For the first row or when the product changes, use the current row's values
                        $productAccumulation[$product]['Accum_Short'] += $arrayreconcilation[$i]['Variation'];
                        $productAccumulation[$product]['Accum_Sale'] += $arrayreconcilation[$i]['Transaction_Sale'];
                        $productAccumulation[$product]['Cuml_Bookstock'] = $arrayreconcilation[$i]['Dip_sale'];
                    } else {
                        // Continue accumulating for the same product
                        $productAccumulation[$product]['Accum_Short'] += $arrayreconcilation[$i]['Variation'];
                        $productAccumulation[$product]['Accum_Sale'] += $arrayreconcilation[$i]['Transaction_Sale'];
                        $productAccumulation[$product]['Cuml_Bookstock'] = $arrayreconcilation[$i-1]['Dip_sale'] + $arrayreconcilation[$i]['Receipt'] - $arrayreconcilation[$i]['Transaction_Sale'];
                    }

                    // Update the current row with accumulated values for this product
                    $arrayreconcilation[$i]['Accum_Short'] = number_format($productAccumulation[$product]['Accum_Short'], 2, '.', '');
                    $arrayreconcilation[$i]['Accum_Sale'] = number_format($productAccumulation[$product]['Accum_Sale'], 2, '.', '');
                    $arrayreconcilation[$i]['Cuml_Bookstock'] = number_format($productAccumulation[$product]['Cuml_Bookstock'], 2, '.', '');


                    //end

                    if ($arrayreconcilation[$i]['Accum_Short'] != 0 && $arrayreconcilation[$i]['Accum_Sale'] != 0) {
                        $short = ($arrayreconcilation[$i]['Accum_Short'] / $arrayreconcilation[$i]['Accum_Sale']) * 100;
                        $arrayreconcilation[$i]['Short'] = number_format($short, 2, '.', '');
                    }
                }
            }
            return $arrayreconcilation;
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
    //Month shift recon.. new report Working(GK)(07022025)
    public function GetMonthShiftReconciliation(array $params, bool &$isfound = true): array
    {
        try {
            $arrayreconcilation = [];
            // $params['IsRoManual'] = CommonHelper::RoIsManual($params['Sid']);
            // $shift = $this->shiftEnd->GetShiftList($params); //not working
            $shift = $this->shiftEndManualRepo->GetShiftendManualList($params);

            $shiftid = [];
            foreach ($shift as $val) {
                array_push($shiftid, $val['Shift_Id']);
                $temparray = [
                    'Site_Id' => $val['Site_Id'],
                    'Shift_Id' => $val['Shift_Id'],
                    'Open_Time' => $val['Open_Time'],
                    'Close_Time' => $val['Close_Time'],
                    'Tank_No' => '',
                    'Product_Name' => isset($val['Product_Name']) ? $val['Product_Name'] : '',
                    'Opening_Stock' => '0.00',
                    'Close_Stock' => '0.00',
                    'Receipt' => '0.00',
                    'Dip_sale' => '0.00',
                    'Transaction_Sale' => '0.00',
                    'Variation' => '0.00',
                    'Accum_Short' => '0.00',
                    'Accum_Sale' => '0.00',
                    'Short' => '0.00',
                    'Open_Book_Stock' => '0.00'
                ];
                $arrayreconcilation[] = $temparray;
            }
            if (count($shiftid) > 0) {
                $params['Start_Shift'] = $shift[0]['Open_Time'];
                $params['End_Shift'] = $shift[count($shift) - 1]['Close_Time'];
                $stockdata = $this->shiftInventoryRepo->GetShiftInventory($shiftid, $params['Sid']);
                $delivery = $this->deliveryDataManualRepo->GetReconcilationDelivery($params); //Modified (24012025)
                // $delivery = $this->deliveryRepo->GetReconcilationDelivery($params);
                $transaction = $this->transactionsRepo->GetTransactionForReconcilation($params);
                for ($i = 0; $i < count($arrayreconcilation); $i++) {
                    $shiftindex = array_search($arrayreconcilation[$i]['Shift_Id'], array_column($stockdata, 'Record_Id'));
                    if ($shiftindex === false) {
                        $shiftindex = -1;
                    }
                    if ($shiftindex >= 0) {
                        $startvol = 0;
                        $endvol = 0;
                        $arrayreconcilation[$i]['Tank_No'] = $stockdata[$shiftindex]['Tank_No'];
                        // $arrayreconcilation[$i]['Product_Name'] = $stockdata[$shiftindex]['Product_Name'];
                        for ($j = 0; $j < count($stockdata); $j++) {
                            // calculate Stock  Product wise
                            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                                if ($stockdata[$j]['Record_Id'] == $arrayreconcilation[$i]['Shift_Id']) {
                                    if ($stockdata[$j]['Product_Name'] == $arrayreconcilation[$i]['Product_Name']) {
                                        $startvol += $stockdata[$j]['Start_Volume'];
                                        $arrayreconcilation[$i]['Opening_Stock'] = number_format($startvol, 2, '.', '');
                                        $endvol += $stockdata[$j]['End_Volume'];
                                        $arrayreconcilation[$i]['Close_Stock'] = number_format($endvol, 2, '.', '');
                                    }
                                }
                            } else {
                                if ($stockdata[$j]['Record_Id'] == $arrayreconcilation[$i]['Shift_Id']) {
                                    $startvol += $stockdata[$j]['Start_Volume'];
                                    $arrayreconcilation[$i]['Opening_Stock'] = number_format($startvol, 2, '.', '');
                                    $endvol += $stockdata[$j]['End_Volume'];
                                    $arrayreconcilation[$i]['Close_Stock'] = number_format($endvol, 2, '.', '');
                                }
                            }
                        }
                        //New logic From(26122024)
                        // DipSale(Book stock) = Opening_Stock - Transaction_Sale(Day Sale) + Receipt(oflodedstock)+PumpTest
                        // variation(Day Short) = Close_Stock - DipSale(Book stock)

                        // $arrayreconcilation[$i]['Dip_sale'] = $arrayreconcilation[$i]['Opening_Stock'] - $arrayreconcilation[$i]['Close_Stock'];
                    }
                    $receipt = 0;
                    for ($j = 0; $j < count($delivery); $j++) {
                        if ($delivery[$j]['Sys_Gen_Time'] >= $arrayreconcilation[$i]['Open_Time'] && $delivery[$j]['Sys_Gen_Time'] <= $arrayreconcilation[$i]['Close_Time']) {

                            // calculate Delivery(Receipt)  Product wise
                            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                                if ($delivery[$j]['Product_Name'] == $arrayreconcilation[$i]['Product_Name']) {
                                    $receipt += $delivery[$j]['Invoice_Qty']; //set Invoice_Qty in plce of Net_Volume
                                    $arrayreconcilation[$i]['Receipt'] = number_format($receipt, 2, '.', '');
                                }
                            } else {
                                $receipt += $delivery[$j]['Invoice_Qty']; //set Invoice_Qty in plce of Net_Volume
                                $arrayreconcilation[$i]['Receipt'] = number_format($receipt, 2, '.', '');
                            }
                        }
                    }
                    // $arrayreconcilation[$i]['Dip_sale'] = number_format($arrayreconcilation[$i]['Dip_sale'] + $arrayreconcilation[$i]['Receipt'], 2, '.', '');
                    $volume = 0;
                    for ($j = 0; $j < count($transaction); $j++) {

                        if ($transaction[$j]['Transaction_Date'] >= $arrayreconcilation[$i]['Open_Time'] && $transaction[$j]['Transaction_Date'] <= $arrayreconcilation[$i]['Close_Time']) {
                            // calculate TRX  Product wise                            
                            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                                if ($transaction[$j]['Product_Name'] == $arrayreconcilation[$i]['Product_Name']) {
                                    $volume += $transaction[$j]['Volume'];
                                    $arrayreconcilation[$i]['Transaction_Sale'] = number_format($volume, 2, '.', '');
                                }
                            } else {
                                $volume += $transaction[$j]['Volume'];
                                $arrayreconcilation[$i]['Transaction_Sale'] = number_format($volume, 2, '.', '');
                            }
                        }
                    }
                    //New logic From(26122024)
                    // DipSale(Book stock) = Opening_Stock - Transaction_Sale(Day Sale) + Receipt(oflodedstock)+PumpTest
                    // variation(Day Short) = Close_Stock - DipSale(Book stock)

                    $Dip_sale_old = $arrayreconcilation[$i]['Opening_Stock'] - $arrayreconcilation[$i]['Transaction_Sale'] + $arrayreconcilation[$i]['Receipt'];
                    $arrayreconcilation[$i]['Dip_sale_old'] = number_format($Dip_sale_old, 2, '.', '');

                    if (!empty($params['Product_Name'])) {
                        //If User Select Product
                        if ($i == 0) {
                            // First shift - Use the normal formula
                            $Dip_sale = $arrayreconcilation[$i]['Opening_Stock'] - $arrayreconcilation[$i]['Transaction_Sale'] + $arrayreconcilation[$i]['Receipt'];
                        } else {
                            // Subsequent shifts - Cumulative Dip_Sale logic
                            $Dip_sale = $arrayreconcilation[$i - 1]['Dip_sale'] + $arrayreconcilation[$i]['Receipt'] - $arrayreconcilation[$i]['Transaction_Sale'];
                        }
                    } else {
                        //If User Does not select Product
                        if ($i == 0) {
                            // First shift - Use the normal formula
                            $Dip_sale = $arrayreconcilation[$i]['Opening_Stock'] - $arrayreconcilation[$i]['Transaction_Sale'] + $arrayreconcilation[$i]['Receipt'];
                        } else {
                            // Subsequent shifts - Cumulative Dip_Sale logic
                            $Dip_sale = $arrayreconcilation[$i - 1]['Dip_sale'] + $arrayreconcilation[$i]['Receipt'] - $arrayreconcilation[$i]['Transaction_Sale'];
                        }
                    }


                    // Store Dip Sale in the array
                    $arrayreconcilation[$i]['Dip_sale'] = number_format($Dip_sale, 2, '.', '');

                    //set Open Book Stock (Gaurav)(13032025)
                    // ************************************************************************************************************************************
                    //If first row then same value in both field
                    if ($i == 0) {
                        // First shift - Use the same value
                        $Open_Book_Stock = $arrayreconcilation[$i]['Opening_Stock']; //first value required // "Opening_Stock" (Physical Open Stock)
                    } else {
                        //after first row one shift's back close_stock (Dipsale) value
                        $Open_Book_Stock = $arrayreconcilation[$i - 1]['Dip_sale'];
                    }
                    // Store Open_Book_Stock in the array
                    $arrayreconcilation[$i]['Open_Book_Stock'] = number_format($Open_Book_Stock, 2, '.', '');
                    // ************************************************************************************************************************************

                    // Variation Calculation (using updated Dip_Sale)
                    $Variation = $arrayreconcilation[$i]['Dip_sale'] - $arrayreconcilation[$i]['Close_Stock'];
                    $arrayreconcilation[$i]['Variation'] = number_format($Variation, 2, '.', '');
                    //drashti
                    $product = $arrayreconcilation[$i]['Product_Name'];
                    if (!isset($productAccumulation[$product])) {
                        // Initialize accumulation for this product if not already set
                        $productAccumulation[$product] = [
                            'Accum_Short' => 0,
                            'Accum_Sale' => 0
                        ];
                    }
                    if ($i == 0 || $arrayreconcilation[$i]['Product_Name'] !== $arrayreconcilation[$i - 1]['Product_Name']) {
                        // For the first row or when the product changes, use the current row's values
                        $productAccumulation[$product]['Accum_Short'] += $arrayreconcilation[$i]['Variation'];
                        $productAccumulation[$product]['Accum_Sale'] += $arrayreconcilation[$i]['Transaction_Sale'];
                    } else {
                        // this else part modified by (Hardikbhai)(12022025)
                        $oldacum = floatval($arrayreconcilation[$i - 1]['Variation']);
                        $newaccum = floatval($arrayreconcilation[$i]['Variation']);
                        $finaldayshort = $newaccum - $oldacum;
                        $productAccumulation[$product]['Accum_Short'] = $finaldayshort;
                        $productAccumulation[$product]['Accum_Sale'] += $arrayreconcilation[$i]['Transaction_Sale'];
                    }
                    // Update the current row with accumulated values for this product
                    $arrayreconcilation[$i]['Accum_Short'] = number_format($productAccumulation[$product]['Accum_Short'], 2, '.', '');
                    $arrayreconcilation[$i]['Accum_Sale'] = number_format($productAccumulation[$product]['Accum_Sale'], 2, '.', '');
                    //end
                    if ($arrayreconcilation[$i]['Accum_Short'] != 0 && $arrayreconcilation[$i]['Accum_Sale'] != 0) {
                        $short = ($arrayreconcilation[$i]['Accum_Short'] / $arrayreconcilation[$i]['Accum_Sale']) * 100;
                        $arrayreconcilation[$i]['Short'] = number_format($short, 2, '.', '');
                    }
                }
            }
            return $arrayreconcilation;
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //For date data(Not in use)
    public function GetDayReconciliation(array $params, bool &$isfound = true): array
    {
        try {

            $params['Start_Date'] = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['End_Date']));

            $start = new \DateTime($params['Start_Date']);
            $end = new \DateTime($params['End_Date']);
            // $end = $end->modify('+1 day'); // Ensure the end date is inclusive

            $shiftData = []; // Array to store shift data
            $isfound = true;
            $finaldata = [];
            $temparray = [];
            $finaldatawithpro = [];
            $i = 0;
            if ($start < $end) {
                while ($start < $end) {

                    $startShift = $start->format('Y-m-d 00:00:00');
                    $endShift = $start->format('Y-m-d 23:59:59');

                    $params['Opening_Date'] =  $startShift;
                    $params['Closing_Date'] =  $endShift;

                    if ($params['ReportType'] == null) {

                        $inventorydata = $this->inventoryRepo->GetReconcilationVol($params, $isfound);
                        if (count($inventorydata) > 0) {
                            $finaldata[$i]['Site_Id'] = $params['Site_Id'];
                            $finaldata[$i]['Close_Stock'] = $inventorydata[0]->Total_Volume;
                            $finaldata[$i]['Close_Time'] = $inventorydata[0]->Inventory_Date;
                            $finaldata[$i]['Open_Stock'] = $inventorydata[1]->Total_Volume;
                            $finaldata[$i]['Open_Time'] = $inventorydata[1]->Inventory_Date;
                            $finaldata[$i]['Receipt'] = number_format(0, 2);
                            $finaldata[$i]['Transaction_Sale'] = number_format(0, 2);
                        }


                        $delivery = $this->deliveryRepo->GetReconcilationDeliveryVol($params, $isfound);
                        $array_delivery = json_decode(json_encode($delivery), true);

                        if (count($array_delivery) > 0) {
                            $finaldata[$i]['Receipt'] = $array_delivery[0]['total_volume'];
                        }

                        $transaction_data = $this->transactionsRepo->GetDayReconciliationTranVol($params, $isfound);
                        $array_transactiondata = json_decode(json_encode($transaction_data), true);
                        if (count($transaction_data) > 0) {
                            $finaldata[$i]['Transaction_Sale'] = $transaction_data[0]->total_volume;
                        }

                        // Only calculate dip sale if we have opening and closing stock
                        if (isset($finaldata[$i]['Receipt']) || isset($finaldata[$i]['Open_Stock']) || isset($finaldata[$i]['Close_Stock'])) {
                            $Receipt = floatval(str_replace(',', '', $finaldata[$i]['Receipt'] ?? '0'));
                            $openingStock = floatval(str_replace(',', '', $finaldata[$i]['Open_Stock'] ?? '0'));
                            $closeStock = floatval(str_replace(',', '', $finaldata[$i]['Close_Stock'] ?? '0'));

                            $dipsale = $openingStock - $closeStock + $Receipt;
                            $finaldata[$i]['Dip_sale'] = number_format($dipsale, 2);
                        }

                        // Only calculate variation if we have transaction sale or dip sale
                        if (isset($finaldata[$i]['Transaction_Sale']) || isset($finaldata[$i]['Dip_sale'])) {
                            $transactionSale = floatval(str_replace(',', '', $finaldata[$i]['Transaction_Sale'] ?? '0'));
                            $dipsale = floatval(str_replace(',', '', $finaldata[$i]['Dip_sale'] ?? '0'));
                            $finaldata[$i]['Variation'] = number_format($transactionSale - $dipsale, 2);
                        }

                        // Increment the date by one day
                        $start->modify('+1 day');
                        $i++;
                    } else if ($params['ReportType'] == 1) {  // product wise report

                        // $finaldata[$i]['Site_Id'] = $params['Site_Id'];
                        $inventorydata = $this->inventoryRepo->GetReconcilationVol($params, $isfound);
                        $array_inventorydata = json_decode(json_encode($inventorydata), true);


                        $delivery = $this->deliveryRepo->GetReconcilationDeliveryVol($params, $isfound);
                        $array_delivery = json_decode(json_encode($delivery), true);


                        $transaction_data = $this->transactionsRepo->GetDayReconciliationTranVol($params, $isfound);
                        $array_transactiondata = json_decode(json_encode($transaction_data), true);


                        if (count($array_inventorydata) > 0) {


                            for ($k = 0; $k < count($array_inventorydata); $k++) {
                                $product = $array_inventorydata[$k]['Product_Name']; // Get product name

                                // Initialize the array for the product if it doesn't exist
                                if (!isset($temparray[$product])) {
                                    $temparray[$product] = [
                                        'Site_Id' => $params['Site_Id'],
                                        'Product_Name' => $product,
                                        'Open_Stock' => null,
                                        'Close_Stock' => null,
                                        'Open_Time' => null,
                                        'Close_Time' => null
                                    ];
                                }

                                // Check if it's close_stock or Open_Stock and set values accordingly
                                if ($array_inventorydata[$k]['Stock_Type'] == "close_stock") {
                                    $temparray[$product]['Close_Stock'] = $array_inventorydata[$k]["Total_Volume"];
                                    $temparray[$product]['Close_Time'] = $array_inventorydata[$k]["Inventory_Date"];
                                } elseif ($array_inventorydata[$k]['Stock_Type'] == "Open_Stock") {
                                    $temparray[$product]['Open_Stock'] = $array_inventorydata[$k]["Total_Volume"];
                                    $temparray[$product]['Open_Time'] = $array_inventorydata[$k]["Inventory_Date"];
                                }
                            }

                            // Reindex array to remove product names as keys (if needed)
                            $temparray = array_values($temparray);
                        }

                        foreach ($temparray as &$stock) {
                            $stock['Receipt'] = number_format(0, 2);
                            $stock['Transaction_Sale'] = number_format(0, 2); // Default value for Transaction Sale
                        }
                        unset($stock);
                        foreach ($array_delivery as $delivery) {
                            foreach ($temparray as &$stock) { // Use reference to modify the original array
                                if ($stock["Product_Name"] == $delivery["Product_Name"]) {
                                    $stock["Receipt"] = $delivery["total_volume"];
                                }
                            }

                            // if ($array_inventorydata[$k]['Product_Name'] == 'Diesel') {
                            //     $finaldataproduct[$j]['Product_Name'] = $array_inventorydata[$k]["Product_Name"];
                            //     if ($array_inventorydata[$k]["Stock_Type"] == 'opening_stock') {
                            //         $finaldataproduct[$j]['Open_Time'] = $array_inventorydata[$k]["Inventory_Date"];
                            //         $finaldataproduct[$j]['Opening_Stock'] = $array_inventorydata[$k]["Total_Volume"];
                            //     } else if ($array_inventorydata[$k]['Stock_Type'] == "close_stock") {
                            //         $finaldataproduct[$j]['Close_Stock'] = $array_inventorydata[$k]["Total_Volume"];
                            //         $finaldataproduct[$j]['Close_Time'] = $array_inventorydata[$k]["Inventory_Date"];
                            //     } else {
                            //         $finaldataproduct[$j]['Close_Stock'] = number_format(0, 2);
                            //         $finaldataproduct[$j]['Close_Time'] = "-";
                            //         $finaldataproduct[$j]['Opening_Stock'] = number_format(0, 2);
                            //         $finaldataproduct[$j]['Open_Time'] = "-";
                            //     }
                               
                            // } else if ($array_inventorydata[$k]['Product_Name'] == 'Petrol') {
                            //     if ($array_inventorydata[$k]["Stock_Type"] == 'opening_stock') {
                            //         $finaldataproduct[$j]['Open_Time'] = $array_inventorydata[$k]["Inventory_Date"];
                            //         $finaldataproduct[$j]['Opening_Stock'] = $array_inventorydata[$k]["Total_Volume"];
                            //     } else if ($array_inventorydata[$k]['Stock_Type'] == "close_stock") {
                            //         $finaldataproduct[$j]['Close_Stock'] = $array_inventorydata[$k]["Total_Volume"];
                            //         $finaldataproduct[$j]['Close_Time'] = $array_inventorydata[$k]["Inventory_Date"];
                            //     } else {
                            //         $finaldataproduct[$j]['Close_Stock'] = number_format(0, 2);
                            //         $finaldataproduct[$j]['Close_Time'] = "-";
                            //         $finaldataproduct[$j]['Opening_Stock'] = number_format(0, 2);
                            //         $finaldataproduct[$j]['Open_Time'] = "-";
                            //     }
                               
                            // }
                            // $j++;
                            // for ($j = 0; $k < count($inventory_date); $j++) {

                            // }

                        }
                        unset($stock);


                        foreach ($array_transactiondata as $transaction) {
                            foreach ($temparray as &$stock1) {
                                if ($stock1["Product_Name"] == $transaction["Product_Name"]) {
                                    $stock1["Transaction_Sale"] = $transaction["total_volume"];
                                }
                            }
                        }
                        unset($stock1);

                        foreach ($temparray as $j => &$product) {
                            // Get values or default to 0 if key doesn't exist
                            $openingStock = floatval(str_replace(',', '', $product['Open_Stock'] ?? 0));
                            $closeStock = floatval(str_replace(',', '', $product['Close_Stock'] ?? 0));
                            $receipt = floatval(str_replace(',', '', $product['Receipt'] ?? 0));
                            $transactionSale = floatval(str_replace(',', '', $product['Transaction_Sale'] ?? 0));

                            // Calculate Dip_sale
                            $product['Dip_sale'] = number_format($openingStock - $closeStock + $receipt, 2);

                            // Calculate Variation
                            $dipsale = floatval(str_replace(',', '', $product['Dip_sale']));
                            $product['Variation'] = number_format($transactionSale - $dipsale, 2);
                        }
                        unset($product); // Unset the reference to avoid unexpected behavior later
                        $finaldatawithpro[] = $temparray;
                        $temparray = [];

                        // $finaldata[$i] = $temparray;
                        $start->modify('+1 day');
                        $i++;
                    }
                }
            }


            $Prowisedata = [];

            // Loop through each index and merge the inner arrays into $Prowisedata
            foreach ($finaldatawithpro as $subArray) {
                foreach ($subArray as $innerArray) {
                    $Prowisedata[] = $innerArray; // Add the inner arrays into newArray
                }
            }

            if ($params['ReportType'] == null) {
                return $finaldata;
            } else {
                return $Prowisedata;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //For Month data(Not in use)
    public function GetMonthReconciliation(array $params, bool &$isfound = true): array
    {
        try {
            $arrayreconcilation = [];
            $day = $this->dayEndRepo->GetDayEndDetails($params);
            $dayid = [];
            foreach ($day as $val) {
                array_push($dayid, $val['Day_Id']);
                $temparray = [
                    'Site_Id' => $val['Site_Id'],
                    'Day_Id' => $val['Day_Id'],
                    'Open_Time' => $val['Open_Time'],
                    'Close_Time' => $val['Close_Time'],
                    'Tank_No' => '',
                    'Product_Name' => '',
                    'Open_Stock' => '0.00',
                    'Close_Stock' => '0.00',
                    'Receipt' => '0.00',
                    'Dip_sale' => '0.00',
                    'Transaction_Sale' => '0.00',
                    'Variation' => '0.00'
                ];
                $arrayreconcilation[] = $temparray;
            }
            if (count($dayid) > 0) {
                $params['End_Shift'] = $day[0]['Close_Time'];
                $params['Start_Shift'] = $day[count($day) - 1]['Open_Time'];
                $stockdata = $this->stockDataRepo->GetStockData($dayid, $params['Sid']);

                $delivery = $this->deliveryRepo->GetReconcilationDelivery($params);
                $transaction = $this->transactionsRepo->GetTransactionForReconcilation($params);

                for ($i = 0; $i < count($arrayreconcilation); $i++) {

                    $shiftindex = array_search($arrayreconcilation[$i]['Day_Id'], array_column($stockdata, 'Record_Id'));
                    if ($shiftindex === false) {
                        $shiftindex = -1;
                    }
                    if ($shiftindex >= 0) {
                        $startvol = 0;
                        $endvol = 0;
                        $arrayreconcilation[$i]['Tank_No'] = $stockdata[$shiftindex]['Tank_No'];
                        $arrayreconcilation[$i]['Product_Name'] = $stockdata[$shiftindex]['Product_Name'];
                        for ($j = 0; $j < count($stockdata); $j++) {

                            if ($stockdata[$j]['Record_Id'] == $arrayreconcilation[$i]['Day_Id']) {
                                $startvol += $stockdata[$j]['Start_Volume'];
                                $arrayreconcilation[$i]['Open_Stock'] = number_format($startvol, 2, '.', '');
                                $endvol += $stockdata[$j]['End_Volume'];
                                $arrayreconcilation[$i]['Close_Stock'] = number_format($endvol, 2, '.', '');
                            }
                        }
                        $arrayreconcilation[$i]['Dip_sale'] = $arrayreconcilation[$i]['Open_Stock'] - $arrayreconcilation[$i]['Close_Stock'];
                    }


                    $receipt = 0;
                    for ($j = 0; $j < count($delivery); $j++) {

                        if ($delivery[$j]['Start_Time'] >= $arrayreconcilation[$i]['Open_Time'] && $delivery[$j]['Start_Time'] <= $arrayreconcilation[$i]['Close_Time']) {
                            // if ($delivery[$j]['Tank_No'] == $arrayreconcilation[$i]['Tank_No']) {
                            $receipt += $delivery[$j]['Net_Volume'];
                            $arrayreconcilation[$i]['Receipt'] = number_format($receipt, 2, '.', '');
                            // }
                        }
                    }
                    $arrayreconcilation[$i]['Dip_sale'] = number_format($arrayreconcilation[$i]['Dip_sale'] + $arrayreconcilation[$i]['Receipt'], 2, '.', '');
                    $volume = 0;
                    for ($j = 0; $j < count($transaction); $j++) {

                        if ($transaction[$j]['Transaction_Date'] >= $arrayreconcilation[$i]['Open_Time'] && $transaction[$j]['Transaction_Date'] <= $arrayreconcilation[$i]['Close_Time']) {
                            // if ($transaction[$j]['Tank_No'] == $arrayreconcilation[$i]['Tank_No']) {
                            $volume += $transaction[$j]['Volume'];
                            $arrayreconcilation[$i]['Transaction_Sale'] = number_format($volume, 2, '.', '');
                            // }
                        }
                    }
                    $arrayreconcilation[$i]['Variation'] = number_format($arrayreconcilation[$i]['Transaction_Sale'] - $arrayreconcilation[$i]['Dip_sale'], 2, '.', '');
                }
            }
            return $arrayreconcilation;
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
}
