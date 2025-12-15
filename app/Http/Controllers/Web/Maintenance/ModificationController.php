<?php

namespace App\Http\Controllers\Web\Maintenance;

use App\Helper\DateTimeHelper;
use App\Helper\TransactionNoHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\ShiftInventory\Methods\ShiftInventoryInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Tools\OtherTrait;
use DateTime;
use Exception;
use App\Jobs\SendModificationMail;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ModificationController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $auditTrailsRepo;
    private $transactionsRepo;
    private $UsermasterRepo;
    private $productListRepo;
    private $shiftEndManualRepo;
    private $deliveryDataManualRepo;
    private $shiftInventoryRepo;
    private $ordermasterRepo;
    private $customerRepo;
    private $customerledgerRepo;
    private $invoiceDataRepo;
    private $tallyDataRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        AuditTrailsInterface $auditTrailsInterface,
        TransactionsInterface $transactionsInterface,
        UserMasterInterface $userMasterInterface,
        ProductListInterface $productListInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface,
        ShiftInventoryInterface $shiftInventoryInterface,
        OrderMasterInterface $orderMasterInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        CustomerLedgerInterface $customerLedgerInterface,
        InvoiceDataInterface $invoiceDataInterface,
        TallyDataInterface $tallyDataInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->UsermasterRepo = $userMasterInterface;
        $this->productListRepo = $productListInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
        $this->shiftInventoryRepo = $shiftInventoryInterface;
        $this->ordermasterRepo = $orderMasterInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->customerledgerRepo = $customerLedgerInterface;
        $this->invoiceDataRepo = $invoiceDataInterface;
        $this->tallyDataRepo = $tallyDataInterface;
    }

    //fetch site list for trx update
    public function GetSitelist()
    {
        try {
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $sites = $this->siteListRepo->GetMaunalSitelist($sitelist, $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $sites, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch trx list for update
    public function FetchTrxForUpdate(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                //Find trx list for trx update from modification page
                $result = $this->transactionsRepo->FetchTxnByShift($params, $isfound);
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch trans details for edit in modification
    public function FetchTrxByTranid(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $trans_details = $this->transactionsRepo->FetchTrxByTranid($params, $isfound);

            $data = ['Site_Id' => $trans_details['Site_Id']];
            $AttendantList = $this->UsermasterRepo->FindByArgument($data, $isfound);

            $data_product = ['Sid' => $trans_details['Sid']];
            $isfound = true;
            $ProductList = $this->productListRepo->FindProductBySid($data_product, $isfound);

            //this is for card type list for card type update(if trx is crad mop)
            $cardtypelist = [];
            if (isset($trans_details['MOP']) && $trans_details['MOP'] === 'CARD') {
                $cardtypelist = $this->transactionsRepo->FindCardTypesOfTrx($isfound);
            }
            $data_shift = [
                'Site_Id' => $trans_details['Site_Id'],
                'Shift_Id' => $trans_details['Shift_Id']
            ];
            $isfound = true;
            $ShiftList =  $this->shiftEndManualRepo->FetchShiftListBySid($data_shift, $isfound);

            if (count($trans_details) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, ['trans_details' => $trans_details, 'attendantlist' => $AttendantList, 'productlist' => $ProductList, 'shiftlist' => $ShiftList, 'cardtypelist' => $cardtypelist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //update transaction on edit btn in transaction modification
    public function UpdateTransaction(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::guard('admin')->user();
            $isfound = true;
            $params = $request->except('_method', '_token');
            //find old data of transaction id
            $prev_transdetails = $this->transactionsRepo->FetchTrxByTranid($params['id'], $isfound);

            if ($params['Edittype'] == "Attendant") { // attendant change
                //if attendant changes then in that transaction (credit/card) change attendant 
                // find cash transaction of old attendant (same product) and add volume in it, calculate amount again using unit_price
                // find cash transaction of new attendant (same product) minus volume from it, calculate amount again using unit_price
                $vol_attendant = $params['Volume'];
                $new_attendant = $params['Route_Id2'];
                $old_attendant = $prev_transdetails['Route_Id2'];

                $issaved = true;
                $isreturn = true;
                $primary_key = $params['id'];
                $data_update_attendant = [
                    'Sid' => $params['Sid'],
                    'Route_Id2' => $new_attendant,
                    'DSM_No' => $params['DSM_No'],
                    'Remark' => $params['Remark']
                ];
                //update attendant in current transaction
                $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_attendant, $issaved, $isreturn);

                //add vol into cash of old attendant

                //get cash tran details
                $data_cash = [
                    'Site_Id' => $params['Site_Id'],
                    'Product_Name' =>  $params['Product_Name'],
                    'Route_Id2' => $old_attendant,
                    'Shift_Id' => $params['Shift_Id'],
                    'MOP' => 'CASH',
                ];
                $isfound = true;
                //fetch cash trans old attendant
                $prev_cashtrans = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                if (count($prev_cashtrans)  > 0) {
                    $newvol_oldattendant = $vol_attendant + $prev_cashtrans['Volume'];
                    $newamt_oldattendant = $newvol_oldattendant * $prev_cashtrans['Unit_Price'];

                    $data_update_cash = [
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' => $params['Shift_Id'],
                        'Product_Name' =>  $params['Product_Name'],
                        'Attendant' => $old_attendant,
                        'MOP' => 'CASH',
                        'Volume' => $newvol_oldattendant,
                        'Amount' => $newamt_oldattendant
                    ];
                    //change volume in cash transaction
                    $update_oldattendant = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                }
                //deduct vol from cash of new attendant
                //get cash tran details
                $data_cash = [
                    'Site_Id' => $params['Site_Id'],
                    'Product_Name' =>  $params['Product_Name'],
                    'Route_Id2' => $new_attendant,
                    'Shift_Id' => $params['Shift_Id'],
                    'MOP' => 'CASH',
                ];
                $isfound = true;
                //fetch cash trans
                $prev_cashtrans = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                if (count($prev_cashtrans)  > 0) {

                    $newvol_newattendant = $prev_cashtrans['Volume'] - $vol_attendant;
                    $newamt_newattendant = $newvol_newattendant * $prev_cashtrans['Unit_Price'];

                    $data_update_cash = [
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' => $params['Shift_Id'],
                        'Product_Name' =>  $params['Product_Name'],
                        'Attendant' => $new_attendant,
                        'MOP' => 'CASH',
                        'Volume' => $newvol_newattendant,
                        'Amount' => $newamt_newattendant
                    ];
                    //change volume in cash transaction
                    $update_oldattendant = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                }
                if ($issaved) {
                    //save auditrails
                    $wantreturn = false;

                    $auditarray = [
                        'Sid' =>  $params['Sid'],
                        'Site_Id' =>  $params['Site_Id'],
                        'Module' =>  'Transaction Modification',
                        'Operation' => 'Update_Attendant',
                        'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Route_Id2'],
                        'New_Value' => $params['Shift_Id'] . '_' . $params['Route_Id2'],
                        'Remarks' => $params['Remark'],
                        'Created_By' => $user->Name,
                        'Created_Date' => date('Y-m-d H:i:s'),
                    ];

                    $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                    DB::commit();

                    //send mail of modification of attendant
                    $toemail[] = 'drashtifaldu55@gmail.com';
                    $array_mail[] = [
                        'Module' => 'Attendant Update',
                        'Old_Attendant' => $prev_transdetails['Route_Id2'],
                        'New_Attendant' => $params['Route_Id2'],
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' => $params['Shift_Id'],
                        'Product' => $params['Product_Name'],
                        'Remarks' => $params['Remark'],
                        'Created_By' => $user->Name,
                        'Created_Date' => date('Y-m-d H:i:s'),
                    ];
                    //------- Currently not in use - for future purpose do not remove it (15042025)----------------//
                    // $Flag = 11; // Transaction Modification -> Attendant Update Mail
                    // dispatch(new SendModificationMail($array_mail, $toemail, $Flag));
                    return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                }
            } else if ($params['Edittype'] == "Volume") { // volume change

                if ($params['MOP'] == 'CASH') {
                    //when MOP = CASH then only update volume,amount in that transaction  
                    $issaved = true;
                    $isreturn = true;
                    $primary_key = $params['id'];
                    $unit_price = $params['Unit_Price'];
                    $new_amt = $params['Volume'] * $unit_price;
                    $data_update_cashvol = [
                        'Sid' => $params['Sid'],
                        'Volume' => $params['Volume'],
                        'Amount' =>  $params['Amount'],
                        'Remark' => $params['Remark']
                    ];
                    //update attendant in current transaction
                    $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_cashvol, $issaved, $isreturn);
                    if ($issaved) {
                        //save auditrails
                        $wantreturn = false;

                        $auditarray = [
                            'Sid' =>  $params['Sid'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'Transaction Modification',
                            'Operation' => 'Update',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['MOP'] . '_' . $prev_transdetails['Volume'],
                            'New_Value' => $params['Shift_Id'] . '_' . $params['Volume'],
                            'Remarks' => $params['Remark']
                        ];

                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        DB::commit();
                        return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                    }
                } else if ($params['MOP'] == 'CREDIT') {
                    //below for MOP = CREDIT
                    //if volume changes than find old volume and take difference in volume
                    //add difference in that attendent's cash transaction (same product) (if volume increses then minus from cash , if volume decreases then add in cash)
                    $issaved = true;
                    $isreturn = false;
                    $primary_key = $params['id'];
                    $data_update_credit = [
                        'Sid' => $params['Sid'],
                        'Volume' => $params['Volume'],
                        'Remark' => $params['Remark'],
                        'Amount' => $params['Amount']
                    ];
                    //update new volume,amount and remark into credit/card transaction(same trans)
                    $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_credit, $issaved, $isreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                    }
                    $data_cash = [
                        'Site_Id' => $params['Site_Id'],
                        'Product_Name' =>  $params['Product_Name'],
                        'Route_Id2' => $params['Route_Id2'],
                        'Shift_Id' => $params['Shift_Id'],
                        'MOP' => 'CASH',
                    ];
                    $isfound = true;
                    $prev_cashtrans = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);

                    if (count($prev_cashtrans)  > 0) {
                        if ($params['Volume'] > $prev_transdetails['Volume']) {
                            $diff_vol = $params['Volume'] - $prev_transdetails['Volume'];  // take difference of old and new volume and minus it from cash
                            $newvol = $prev_cashtrans['Volume'] - $diff_vol;
                        } else {
                            $diff_vol =  $prev_transdetails['Volume'] - $params['Volume'];  // take difference of old and new volume and add it in cash
                            $newvol = $prev_cashtrans['Volume'] + $diff_vol;
                        }
                        $new_cashamt = $newvol * $prev_cashtrans['Unit_Price'];
                        $data_update_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Shift_Id' => $params['Shift_Id'],
                            'Product_Name' =>  $params['Product_Name'],
                            'Attendant' => $params['Route_Id2'],
                            'MOP' => 'CASH',
                            'Volume' => $newvol,
                            'Amount' => $new_cashamt
                        ];
                        //change volume in cash transaction
                        $update_cashtrans = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                    }
                    //Credit Trx is Modified so we need to update ordermaster also
                    $FindOrderData = ['Order_No' => $params['Depo_No']];
                    $FindOrder = $this->ordermasterRepo->FindFirstByArgument($FindOrderData, $isfound);
                    if ($FindOrder) {
                        $newOrdAmt = $params['Volume'] * $params['Unit_Price'];
                        $updateOrd = [
                            'Qty' => $params['Volume'],
                            'FuelAmount' => $newOrdAmt,
                            'custamt' => $newOrdAmt,
                            'Data1' => $params['Volume'], //store actual qty in this key
                            'Modified_By' => 'TrxModification_' . $user->Name,
                            'Modified_Date' => date('Y-m-d H:i:s'),
                        ];
                        $updateorder = $this->ordermasterRepo->Update($FindOrder['id'], $updateOrd, $issaved, $isreturn);
                        if (!$issaved) {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Unable To Update OrerMaster in TrxModification!'), 500);
                        }
                    }
                    //Executed Order update it means we need to update customer amount (either add new amt or subtract new amt)
                    $findCustdata = ['Customer_No' => $params['Route_Id']];
                    $FindCustomer = $this->customerRepo->FindFirstByArgument($findCustdata, $isfound);
                    if ($FindCustomer) {
                        $differenceAmt = $newOrdAmt - $prev_transdetails['Amount'];
                        if ($differenceAmt > 0) {
                            $newCustAmt = $FindCustomer['Customer_Amount'] - $differenceAmt;
                        } else {
                            $newCustAmt = $FindCustomer['Customer_Amount'] + (-1) * $differenceAmt;
                        }
                        $updateCustdata = [
                            'Customer_Amount' => $newCustAmt,
                            'Modified_By' => 'TrxModification_' . $user->Name,
                            'Modified_Date' => date('Y-m-d H:i:s'),
                        ];
                        $updatecustomer = $this->customerRepo->Update($FindCustomer['id'], $updateCustdata, $issaved, $isreturn);
                        if (!$issaved) {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Unable To Update CustomerDetails in TrxModification!'), 500);
                        }
                    }
                    //Order Modified means update customer_ledger, we need to update amount,Cl_bal,Extra1(Cumulative) (either add new amt or subtract new amt)
                    $findLedgerOrder = ['Ref_No' => $params['Depo_No']];
                    $FindCustLedgerRow = $this->customerledgerRepo->FindFirstByArgument($findLedgerOrder, $isfound);
                    if ($FindCustLedgerRow) {
                        $newcustledOrdAmt = $params['Volume'] * $params['Unit_Price'];
                        $cust_ledger = [
                            'Closing_bal' => $FindCustLedgerRow['Opening_bal'] - $newcustledOrdAmt,
                            'Amount' => $newcustledOrdAmt,
                            'Extra1' => $FindCustLedgerRow['Opening_bal'] - $newcustledOrdAmt, //Store customer_amount as Cumulative Value in this field                            
                            'Modified_By' => 'TrxModification_' . $user->Name,  //we have not this two columns in table to first add new columns and then enable
                            'Modified_Date' => date('Y-m-d H:i:s'),

                        ];
                        $custledgerupdate = $this->customerledgerRepo->Update($FindCustLedgerRow['id'], $cust_ledger, $issaved, $isreturn);
                        if (!$issaved) {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Unable To Update CustomerLedger in TrxModification!'), 500);
                        }
                    }

                    if ($issaved) {
                        //save auditrails
                        $wantreturn = false;

                        $auditarray = [
                            'Sid' =>  $params['Sid'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'Transaction Modification',
                            'Operation' => 'Update_CREDIT_Volume',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Volume'],
                            'New_Value' =>  $params['Shift_Id'] . '_' . $params['Volume'],
                            'Remarks' => $params['Remark']
                        ];

                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        DB::commit();
                        return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                    }
                } else {
                    //below for MOP = CARD/MOBILEPAY
                    //if volume changes than find old volume and take difference in volume
                    //add difference in that attendent's cash transaction (same product) (if volume increses then minus from cash , if volume decreases then add in cash)
                    $issaved = true;
                    $isreturn = false;
                    $primary_key = $params['id'];
                    $data_update_credit = [
                        'Sid' => $params['Sid'],
                        'Volume' => $params['Volume'],
                        'Remark' => $params['Remark'],
                        'Amount' => $params['Amount']
                    ];
                    //update new volume,amount and remark into credit/card transaction(same trans)
                    $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_credit, $issaved, $isreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                    }
                    $data_cash = [
                        'Site_Id' => $params['Site_Id'],
                        'Product_Name' =>  $params['Product_Name'],
                        'Route_Id2' => $params['Route_Id2'],
                        'Shift_Id' => $params['Shift_Id'],
                        'MOP' => 'CASH',
                    ];
                    $isfound = true;
                    $prev_cashtrans = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);

                    if (count($prev_cashtrans)  > 0) {
                        if ($params['Volume'] > $prev_transdetails['Volume']) {
                            $diff_vol = $params['Volume'] - $prev_transdetails['Volume'];  // take difference of old and new volume and minus it from cash
                            $newvol = $prev_cashtrans['Volume'] - $diff_vol;
                        } else {
                            $diff_vol =  $prev_transdetails['Volume'] - $params['Volume'];  // take difference of old and new volume and add it in cash
                            $newvol = $prev_cashtrans['Volume'] + $diff_vol;
                        }
                        $new_cashamt = $newvol * $prev_cashtrans['Unit_Price'];
                        $data_update_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Shift_Id' => $params['Shift_Id'],
                            'Product_Name' =>  $params['Product_Name'],
                            'Attendant' => $params['Route_Id2'],
                            'MOP' => 'CASH',
                            'Volume' => $newvol,
                            'Amount' => $new_cashamt
                        ];
                        //change volume in cash transaction
                        $update_cashtrans = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                    }

                    if ($issaved) {
                        //save auditrails
                        $wantreturn = false;

                        $auditarray = [
                            'Sid' =>  $params['Sid'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'Transaction Modification',
                            'Operation' => 'Update_Volume',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Volume'],
                            'New_Value' =>  $params['Shift_Id'] . '_' . $params['Volume'],
                            'Remarks' => $params['Remark']
                        ];

                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        DB::commit();
                        return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                    }
                }
            } else if ($params['Edittype'] == "Product") { // Product Change
                if ($params['Product_Name'] !== $prev_transdetails['Product_Name']) {
                    //find cash trans for both prev product and new product of that attendent
                    //add volume in cash trans of old product and minus vol from cash trans of new product

                    $issaved = true;
                    $isreturn = true;
                    if ($params['MOP'] === 'CREDIT') {
                        //this is for only CREDIT MOP
                        //Executed Order update it means we need to update customer amount (either add new amt or subtract new amt)
                        $findCustdata = ['Customer_No' => $params['Route_Id']];
                        $FindCustomer = $this->customerRepo->FindFirstByArgument($findCustdata, $isfound);
                        if ($FindCustomer) {
                            $findCustPrice = ['Product' => $params['Product_Name'], 'Site_Id' => $params['Site_Id'], 'Cust_Id' => $FindCustomer['id']];
                            $Custprice = $this->customerRepo->GetCustPrice($findCustPrice, $isfound);
                            if ($Custprice) {
                                $Newprice = $Custprice[0]->cust_price; //find customer price and cal vol with it. (it is further use also )
                                $old_pro = $prev_transdetails['Product_Name'];
                                $new_pro = $params['Product_Name'];
                                $primary_key = $params['id'];
                                $new_amt = $Newprice * $params['Volume'];
                                $data_update_pro = [
                                    'Sid' => $params['Sid'],
                                    'Product_Name' => $new_pro,
                                    'Unit_Price' => $Newprice,
                                    'Amount' => $new_amt,
                                    'Remark' => $params['Remark']
                                ];
                                //update product in current transaction
                                $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_pro, $issaved, $isreturn);

                                //update volume and amount in old product
                                //get cash tran details of old product
                                $data_cash = [
                                    'Site_Id' => $params['Site_Id'],
                                    'Product_Name' =>  $old_pro,
                                    'Route_Id2' => $params['Route_Id2'],
                                    'Shift_Id' => $params['Shift_Id'],
                                    'MOP' => 'CASH',
                                ];
                                $isfound = true;
                                //fetch cash trans old product
                                $prev_cashtrans_oldpro = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                                if (count($prev_cashtrans_oldpro)  > 0) {
                                    $newvol_oldpro = $params['Volume'] + $prev_cashtrans_oldpro['Volume'];
                                    $newamt_oldpro = $prev_cashtrans_oldpro['Unit_Price'] * $newvol_oldpro;

                                    $data_update_cash = [
                                        'Site_Id' => $params['Site_Id'],
                                        'Shift_Id' => $params['Shift_Id'],
                                        'Product_Name' => $old_pro,
                                        'Attendant' => $params['Route_Id2'],
                                        'MOP' => 'CASH',
                                        'Volume' => $newvol_oldpro,
                                        'Amount' => $newamt_oldpro
                                    ];
                                    //change volume in cash transaction of old product
                                    $update_oldproduct = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                                }

                                //update volume and amount in new product
                                //get cash tran details of new product
                                $data_cash = [
                                    'Site_Id' => $params['Site_Id'],
                                    'Product_Name' =>  $new_pro,
                                    'Route_Id2' => $params['Route_Id2'],
                                    'Shift_Id' => $params['Shift_Id'],
                                    'MOP' => 'CASH',
                                ];
                                $isfound = true;
                                //fetch cash trans new product
                                $prev_cashtrans_newpro = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                                if (count($prev_cashtrans_newpro)  > 0) {
                                    $newvol_newpro = $prev_cashtrans_newpro['Volume'] - $params['Volume'];
                                    $newamt_newpro = $prev_cashtrans_newpro['Unit_Price'] * $newvol_newpro;

                                    $data_update_cash = [
                                        'Site_Id' => $params['Site_Id'],
                                        'Shift_Id' => $params['Shift_Id'],
                                        'Product_Name' => $new_pro,
                                        'Attendant' => $params['Route_Id2'],
                                        'MOP' => 'CASH',
                                        'Volume' => $newvol_newpro,
                                        'Amount' => $newamt_newpro
                                    ];
                                    //change volume in cash transaction of new product
                                    $update_newproduct = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                                }
                                //Credit Trx is Modified so we need to update ordermaster also
                                $FindOrderData = ['Order_No' => $params['Depo_No']];
                                $FindOrder = $this->ordermasterRepo->FindFirstByArgument($FindOrderData, $isfound);
                                if ($FindOrder) {
                                    $newOrdAmt = $params['Volume'] * $Newprice; //calcualte with new cust price 
                                    $updateOrd = [
                                        'Cust_Price' => $Newprice,
                                        'Product_No' => $params['Product_No'],
                                        'Product' => $new_pro,
                                        'Qty' => $params['Volume'],
                                        'custamt' => $newOrdAmt,
                                        'FuelAmount' => $newOrdAmt,
                                        'Data1' => $params['Volume'], //store actual qty in this key
                                        'Modified_By' => 'TrxModification_' . $user->Name,
                                        'Modified_Date' => date('Y-m-d H:i:s'),
                                    ];
                                    $updateorder = $this->ordermasterRepo->Update($FindOrder['id'], $updateOrd, $issaved, $isreturn);
                                    if (!$issaved) {
                                        DB::rollBack();
                                        return response($this->GenerateResponse(500, [], 'Unable To Update OrerMaster in TrxModification!'), 500);
                                    }
                                }
                                //Executed Order update it means we need to update customer amount (either add new amt or subtract new amt)
                                $findCustdata = ['Customer_No' => $params['Route_Id']];
                                $FindCustomer = $this->customerRepo->FindFirstByArgument($findCustdata, $isfound);
                                if ($FindCustomer) {
                                    $differenceAmt = $newOrdAmt - $prev_transdetails['Amount'];
                                    if ($differenceAmt > 0) {
                                        $newCustAmt = $FindCustomer['Customer_Amount'] - $differenceAmt;
                                    } else {
                                        $newCustAmt = $FindCustomer['Customer_Amount'] + (-1) * $differenceAmt;
                                    }
                                    $updatecustdata = [
                                        'Customer_Amount' => $newCustAmt,
                                        'Modified_By' => 'TrxModification_' . $user->Name,
                                        'Modified_Date' => date('Y-m-d H:i:s'),
                                    ];
                                    $updatecustomer = $this->customerRepo->Update($FindCustomer['id'], $updatecustdata, $issaved, $isreturn);
                                    if (!$issaved) {
                                        DB::rollBack();
                                        return response($this->GenerateResponse(500, [], 'Unable To Update CustomerDetails in TrxModification!'), 500);
                                    }
                                }
                                //Order Modified means update customer_ledger, we need to update amount,Cl_bal,Extra1(Cumulative) (either add new amt or subtract new amt)
                                $findLedgerOrder = ['Ref_No' => $params['Depo_No']];
                                $FindCustLedgerRow = $this->customerledgerRepo->FindFirstByArgument($findLedgerOrder, $isfound);
                                if ($FindCustLedgerRow) {
                                    $newcustledOrdAmt = $params['Volume'] * $Newprice; //calcualte with new cust price
                                    $cust_ledgerdata = [
                                        'Closing_bal' => $FindCustLedgerRow['Opening_bal'] - $newcustledOrdAmt,
                                        'Amount' => $newcustledOrdAmt,
                                        'Extra1' => $FindCustLedgerRow['Opening_bal'] - $newcustledOrdAmt, //Store customer_amount as Cumulative Value in this field                            
                                        'Modified_By' => 'TrxModification_' . $user->Name,  //we have not this two columns in table to first add new columns and then enable
                                        'Modified_Date' => date('Y-m-d H:i:s'),

                                    ];
                                    $custledgerupdate = $this->customerledgerRepo->Update($FindCustLedgerRow['id'], $cust_ledgerdata, $issaved, $isreturn);
                                    if (!$issaved) {
                                        DB::rollBack();
                                        return response($this->GenerateResponse(500, [], 'Unable To Update CustomerLedger in TrxModification!'), 500);
                                    }
                                }

                                if ($issaved) {
                                    //save auditrails
                                    $wantreturn = false;

                                    $auditarray = [
                                        'Sid' =>  $params['Sid'],
                                        'Site_Id' =>  $params['Site_Id'],
                                        'Module' =>  'Transaction Modification',
                                        'Operation' => 'Update_CREDIT_Product',
                                        'Created_By' => $user->Name,
                                        'Created_Date' => date('Y-m-d H:i:s'),
                                        'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Product_Name'],
                                        'New_Value' => $params['Shift_Id'] . '_' . $params['Product_Name'] . '_' . $params['Depo_No'],
                                        'Remarks' => $params['Remark']
                                    ];

                                    $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                                    DB::commit();
                                    return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                                } else {
                                    DB::rollBack();
                                    return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                                }
                            } else {
                                DB::rollBack();
                                return response($this->GenerateResponse(500, [], 'Unable To Find Customer Product Price!'), 500);
                            }
                        } else {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Unable To Find Customer!'), 500);
                        }
                    } else if ($params['MOP'] === 'CARD') {

                        $old_pro = $prev_transdetails['Product_Name'];
                        $new_pro = $params['Product_Name'];
                        $primary_key = $params['id'];
                        $new_proprice = $params['New_ProPrice'];
                        // $new_amt = $new_proprice * $params['Volume'];
                        $new_vol = $params['Amount'] / $new_proprice; // for mop = card -> vol = amt/unitprice
                        $data_update_pro = [
                            'Sid' => $params['Sid'],
                            'Product_Name' => $new_pro,
                            'Unit_Price' => $params['New_ProPrice'],
                            'Volume' => $new_vol,
                            'Remark' => $params['Remark']
                        ];
                        //update product in current transaction
                        $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_pro, $issaved, $isreturn);

                        //update volume and amount in old product
                        //get cash tran details of old product
                        $data_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Product_Name' =>  $old_pro,
                            'Route_Id2' => $params['Route_Id2'],
                            'Shift_Id' => $params['Shift_Id'],
                            'MOP' => 'CASH',
                        ];
                        $isfound = true;
                        //fetch cash trans old product
                        $prev_cashtrans_oldpro = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                        if (count($prev_cashtrans_oldpro)  > 0) {
                            $newvol_oldpro = $new_vol + $prev_cashtrans_oldpro['Volume'];
                            $newamt_oldpro = $prev_cashtrans_oldpro['Unit_Price'] * $newvol_oldpro;

                            $data_update_cash = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $params['Shift_Id'],
                                'Product_Name' => $old_pro,
                                'Attendant' => $params['Route_Id2'],
                                'MOP' => 'CASH',
                                'Volume' => $newvol_oldpro,
                                'Amount' => $newamt_oldpro
                            ];
                            //change volume in cash transaction of old product
                            $update_oldproduct = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                        }

                        //update volume and amount in new product
                        //get cash tran details of new product
                        $data_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Product_Name' =>  $new_pro,
                            'Route_Id2' => $params['Route_Id2'],
                            'Shift_Id' => $params['Shift_Id'],
                            'MOP' => 'CASH',
                        ];
                        $isfound = true;
                        //fetch cash trans new product
                        $prev_cashtrans_newpro = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                        if (count($prev_cashtrans_newpro)  > 0) {
                            $newvol_newpro = $prev_cashtrans_newpro['Volume'] - $new_vol;
                            $newamt_newpro = $prev_cashtrans_newpro['Unit_Price'] * $newvol_newpro;

                            $data_update_cash = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $params['Shift_Id'],
                                'Product_Name' => $new_pro,
                                'Attendant' => $params['Route_Id2'],
                                'MOP' => 'CASH',
                                'Volume' => $newvol_newpro,
                                'Amount' => $newamt_newpro
                            ];
                            //change volume in cash transaction of new product
                            $update_newproduct = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                        }

                        if ($issaved) {
                            //save auditrails
                            $wantreturn = false;

                            $auditarray = [
                                'Sid' =>  $params['Sid'],
                                'Site_Id' =>  $params['Site_Id'],
                                'Module' =>  'Transaction Modification',
                                'Operation' => 'Update_Product',
                                'Created_By' => $user->Name,
                                'Created_Date' => date('Y-m-d H:i:s'),
                                'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Product_Name'],
                                'New_Value' => $params['Shift_Id'] . '_' . $params['Product_Name'],
                                'Remarks' => $params['Remark']
                            ];

                            $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                            DB::commit();
                            return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                        } else {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                        }
                    } else {
                        //Any other MOP
                        $old_pro = $prev_transdetails['Product_Name'];
                        $new_pro = $params['Product_Name'];
                        $primary_key = $params['id'];
                        $new_proprice = $params['New_ProPrice'];
                        $new_amt = $new_proprice * $params['Volume'];
                        $data_update_pro = [
                            'Sid' => $params['Sid'],
                            'Product_Name' => $new_pro,
                            'Unit_Price' => $params['New_ProPrice'],
                            'Amount' => $new_amt,
                            'Remark' => $params['Remark']
                        ];
                        //update product in current transaction
                        $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_pro, $issaved, $isreturn);

                        //update volume and amount in old product
                        //get cash tran details of old product
                        $data_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Product_Name' =>  $old_pro,
                            'Route_Id2' => $params['Route_Id2'],
                            'Shift_Id' => $params['Shift_Id'],
                            'MOP' => 'CASH',
                        ];
                        $isfound = true;
                        //fetch cash trans old product
                        $prev_cashtrans_oldpro = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                        if (count($prev_cashtrans_oldpro)  > 0) {
                            $newvol_oldpro = $params['Volume'] + $prev_cashtrans_oldpro['Volume'];
                            $newamt_oldpro = $prev_cashtrans_oldpro['Unit_Price'] * $newvol_oldpro;

                            $data_update_cash = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $params['Shift_Id'],
                                'Product_Name' => $old_pro,
                                'Attendant' => $params['Route_Id2'],
                                'MOP' => 'CASH',
                                'Volume' => $newvol_oldpro,
                                'Amount' => $newamt_oldpro
                            ];
                            //change volume in cash transaction of old product
                            $update_oldproduct = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                        }

                        //update volume and amount in new product
                        //get cash tran details of new product
                        $data_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Product_Name' =>  $new_pro,
                            'Route_Id2' => $params['Route_Id2'],
                            'Shift_Id' => $params['Shift_Id'],
                            'MOP' => 'CASH',
                        ];
                        $isfound = true;
                        //fetch cash trans new product
                        $prev_cashtrans_newpro = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                        if (count($prev_cashtrans_newpro)  > 0) {
                            $newvol_newpro = $prev_cashtrans_newpro['Volume'] - $params['Volume'];
                            $newamt_newpro = $prev_cashtrans_newpro['Unit_Price'] * $newvol_newpro;

                            $data_update_cash = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $params['Shift_Id'],
                                'Product_Name' => $new_pro,
                                'Attendant' => $params['Route_Id2'],
                                'MOP' => 'CASH',
                                'Volume' => $newvol_newpro,
                                'Amount' => $newamt_newpro
                            ];
                            //change volume in cash transaction of new product
                            $update_newproduct = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                        }

                        if ($issaved) {
                            //save auditrails
                            $wantreturn = false;

                            $auditarray = [
                                'Sid' =>  $params['Sid'],
                                'Site_Id' =>  $params['Site_Id'],
                                'Module' =>  'Transaction Modification',
                                'Operation' => 'Update_Product',
                                'Created_By' => $user->Name,
                                'Created_Date' => date('Y-m-d H:i:s'),
                                'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Product_Name'],
                                'New_Value' => $params['Shift_Id'] . '_' . $params['Product_Name'],
                                'Remarks' => $params['Remark']
                            ];

                            $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                            DB::commit();
                            return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                        } else {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                        }
                    }
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(500, [], 'Cannot Update Same Product!'), 500);
                }
            } else if ($params['Edittype'] == "Shift") { // Shift Change
                if ($params['Shift_Id'] !== $prev_transdetails['Shift_Id']) {
                    //find cash trans for both prev shift and new shift of that attendent,product
                    //add volume in cash trans of old shift and minus volume from cash trans of new shift

                    $old_shift = $prev_transdetails['Shift_Id'];
                    $new_shift = $params['Shift_Id'];
                    $volume = $params['Volume'];
                    $issaved = true;
                    $isreturn = true;
                    $primary_key = $params['id'];
                    $open_time = $params['Open_Time'];
                    $new_TransactionDate =  date('Y-m-d H:i:s', strtotime($open_time . ' +10 minutes'));
                    $data_update_shift = [
                        'Sid' => $params['Sid'],
                        'Shift_Id' => $new_shift,
                        'Transaction_Date' => $new_TransactionDate,
                        'Remark' => $params['Remark']
                    ];
                    //update shift id in current transaction
                    $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_shift, $issaved, $isreturn);

                    //update volume and amount in old shift
                    //get cash tran details of old shift
                    $data_cash = [
                        'Site_Id' => $params['Site_Id'],
                        'Product_Name' =>  $params['Product_Name'],
                        'Route_Id2' => $params['Route_Id2'],
                        'Shift_Id' => $old_shift,
                        'MOP' => 'CASH',
                    ];
                    $isfound = true;
                    //fetch cash trans old shift
                    $prev_cashtrans_oldshift = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                    if (count($prev_cashtrans_oldshift)  > 0) {
                        $newvol_oldshift = $params['Volume'] + $prev_cashtrans_oldshift['Volume'];
                        $newamt_oldshift = $prev_cashtrans_oldshift['Unit_Price'] * $newvol_oldshift;

                        $data_update_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Shift_Id' => $old_shift,
                            'Product_Name' => $params['Product_Name'],
                            'Attendant' => $params['Route_Id2'],
                            'MOP' => 'CASH',
                            'Volume' => $newvol_oldshift,
                            'Amount' => $newamt_oldshift
                        ];
                        //change volume in cash transaction of old shift
                        $update_oldshift = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                    }

                    //update volume and amount in new shift
                    //get cash tran details of new shift
                    $data_cash = [
                        'Site_Id' => $params['Site_Id'],
                        'Product_Name' =>  $params['Product_Name'],
                        'Route_Id2' => $params['Route_Id2'],
                        'Shift_Id' => $params['Shift_Id'],
                        'MOP' => 'CASH',
                    ];
                    $isfound = true;
                    //fetch cash trans new shift
                    $prev_cashtrans_newshift = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                    if (count($prev_cashtrans_newshift)  > 0) {
                        $newvol_newshift = $prev_cashtrans_newshift['Volume'] - $params['Volume'];
                        $newamt_newshift = $prev_cashtrans_newshift['Unit_Price'] * $newvol_newshift;

                        $data_update_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Shift_Id' => $params['Shift_Id'],
                            'Product_Name' =>  $params['Product_Name'],
                            'Attendant' => $params['Route_Id2'],
                            'MOP' => 'CASH',
                            'Volume' => $newvol_newshift,
                            'Amount' => $newamt_newshift
                        ];
                        //change volume in cash transaction of new shift
                        $update_newshift = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                    }

                    if ($issaved) {
                        $user = Auth::guard('admin')->user();
                        //save auditrails
                        $wantreturn = false;
                        $auditarray = [
                            'Sid' =>  $params['Sid'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'Transaction Modification',
                            'Operation' => 'Update_Shift',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => $params['Transaction_Id'] . '_' . $prev_transdetails['Shift_Id'],
                            'New_Value' => $params['Shift_Id'],
                            'Remarks' => $params['Remark']
                        ];
                        DB::commit();
                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                    } else {
                        return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                    }
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(500, [], 'Cannot Update In Same Shift!'), 500);
                }
            } else if ($params['Edittype'] == "MachineType") {
                //this is only for CARD MachineType Modification
                $issaved = true;
                $isreturn = true;
                $primary_key = $params['id'];
                $data_update_machinetype = [
                    'Sid' => $params['Sid'],
                    'Depo_No' => $params['Depo_No'],
                    'Remark' => $params['Remark']
                ];

                //update machinetype in current transaction
                $update_currenttrans = $this->transactionsRepo->Update($primary_key, $data_update_machinetype, $issaved, $isreturn);
                if ($issaved) {
                    $user = Auth::guard('admin')->user();
                    //save auditrails
                    $wantreturn = false;

                    $auditarray = [
                        'Sid' =>  $params['Sid'],
                        'Site_Id' =>  $params['Site_Id'],
                        'Module' =>  'Transaction Modification',
                        'Operation' => 'Update_MachineType',
                        'Old_Value' => $params['Transaction_Id'] . '_' . $params['Shift_Id'] . '_' . $prev_transdetails['Depo_No'],
                        'New_Value' => $params['Shift_Id'] . '_' . $params['Depo_No'],
                        'Remarks' => $params['Remark'],
                        'Created_By' => $user->Name,
                        'Created_Date' => date('Y-m-d H:i:s'),
                    ];

                    $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                    DB::commit();
                    //No Need to send mail                  
                    return response($this->GenerateResponse(200, [], 'Transaction Updated Successfully'), 200);
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(500, [], 'Unable To Update Transaction!'), 500);
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function FetchShiftData($siteId)
    {
        try {
            $isfound = true;
            $ShiftList = $this->shiftEndManualRepo->GetClosedShiftBySite($siteId, $isfound);
            return response($this->GenerateResponse(200, ['ShiftList' => $ShiftList, 'message' => ''], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch shift data by row id
    public function FetchShiftDataByRowId(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $data = [
                'id' => $params['shiftrowid']
            ];
            $shifteditdata = $this->shiftEndManualRepo->FindByArgument($data, $isfound);
            if (count($shifteditdata) > 0) {
                return response($this->GenerateResponse(200, ['Shifteditdata' => $shifteditdata[0], 'message' => ''], '', true), 200);
            } else {
                return response($this->GenerateResponse(400, [], 'Unable To Fetch Shift Data', true), 400);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //update shift data 
    public function ModifyShiftData(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $params = $request->except('_method', '_token');

            if ($params['Edittype'] == "Close Time") {
                //find current shif's old close time for adding into audit trails
                $find_cuurentshift = [
                    "Sid" => $params['Sid'],
                    "Shift_Id" => $params['Shift_Id']
                ];
                $currentshift_data = $this->shiftEndManualRepo->FindFirstByArgument($find_cuurentshift, $isfound);
                //update close time of shift 
                $primary_key = $params['id'];
                $data_currentshift = [
                    'Sid' => $params['Sid'],
                    'Close_Time' => $params['Close_Time']
                ];
                $issaved = true;
                $isreturn = true;
                $update_shiftclosetime = $this->shiftEndManualRepo->Update($primary_key, $data_currentshift, $issaved, $isreturn);
                $nextshiftid = $params['Shift_Id'] + 1;
                //find next shift id data to update open time 
                $nextshiftdata = [
                    "Sid" => $params['Sid'],
                    "Shift_Id" => $nextshiftid
                ];
                $isfound = true;
                $nextshiftdata =  $this->shiftEndManualRepo->FindFirstByArgument($nextshiftdata, $isfound);
                $islateopen = false;
                if (count($nextshiftdata) > 0) {
                    if ($nextshiftdata['Close_Time'] == null) {
                        $islateopen = false;
                    } else {
                        //this is to make sure difference between open time and close time must be greater than one hour 
                        $nextshift_closetime = new DateTime($nextshiftdata['Close_Time']);
                        $nextshift_opentime = new DateTime($params['Close_Time']);

                        if ($nextshift_closetime < $nextshift_opentime) {
                            $islateopen = true;
                        } else {
                            // Calculate difference
                            $interval = $nextshift_closetime->diff($nextshift_opentime);
                            $diffInSeconds = ($interval->h * 3600) + ($interval->i * 60) + $interval->s + ($interval->days * 86400);
                            // Minimum required difference (1 hour 5 minutes = 3900 seconds)

                            if ($diffInSeconds < 3900) {
                                $islateopen = true;
                            } else {
                                $islateopen = false;
                            }
                        }
                    }
                    if ($islateopen == true) { // it means difference between open and close timne of shift is less than one hour
                        return response($this->GenerateResponse(400, [], 'Please Select Smaller Date & Time'), 400);
                    } else {
                        //update open time of next shift
                        $primarykey  = $nextshiftdata['id'];
                        $data_nextshift = [
                            'Sid' => $params['Sid'],
                            'Open_Time' => $params['Close_Time']
                        ];
                        $update_shiftopentime = $this->shiftEndManualRepo->Update($primarykey, $data_nextshift, $issaved, $isreturn);
                        //update transaction date according to current shift 
                        $new_TransactionDate =  date('Y-m-d H:i:s', strtotime($params['Open_Time'] . ' +10 minutes'));
                        $data_transaction_current = [
                            'Sid' => $params['Sid'],
                            'Shift_Id' => $params['Shift_Id'],
                            'Transaction_Date' => $new_TransactionDate
                        ];
                        $update_transofnextshiftid = $this->transactionsRepo->UpdateTrxDateByShift($data_transaction_current);

                        //update transaction date according to new shift 
                        $new_TransactionDate =  date('Y-m-d H:i:s', strtotime($params['Close_Time'] . ' +10 minutes'));
                        $data_transaction_next = [
                            'Sid' => $params['Sid'],
                            'Shift_Id' => $nextshiftid,
                            'Transaction_Date' => $new_TransactionDate
                        ];
                        $update_transofnextshiftid = $this->transactionsRepo->UpdateTrxDateByShift($data_transaction_next);
                    }
                }
                $user = Auth::guard('admin')->user();
                //save auditrails
                $wantreturn = false;
                $auditarray = [
                    'Sid' =>  $params['Sid'],
                    'Site_Id' =>  $params['Site_Id'],
                    'Module' =>  'Shift Modification',
                    'Operation' => 'Update_Close_Time',
                    'Created_By' => $user->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => $params['Shift_Id'] . '_' . $currentshift_data['Close_Time'],
                    'New_Value' => $params['Close_Time'],
                    'Remarks' => $params['Remark']
                ];
                DB::commit();
                $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                return response($this->GenerateResponse(200, [], 'Shift Data Updated Successfully'), 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch pump test data

    public function FetchPumpTestData(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $result = $this->shiftEndManualRepo->GetDailyShiftData($params, $isfound);
                $totdifference = 0;
                // Pump Reading
                $pump_data = [];
                //tank reading
                $tank_data = [];
                if (count($result) > 0) {
                    // $total = [
                    //     'Shift_Date' => $params['Start_Date'],
                    //     'Site_Id' => $params['Site_Id'],
                    //     'Shift_No' => (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0,
                    //     'DU_No' => '',
                    //     'Nozzle_No' => '',
                    //     'Pump_No' => '',
                    //     'Start_Totalizer' => '',
                    //     'End_Totalizer' => '',
                    //     'Difference' => 0,
                    //     'Product_Name' => '',
                    //     'Attendant_Name' => '',
                    //     'Attendant_No' => ''
                    // ];
                    for ($j = 0; $j < count($result); $j++) {
                        $result = json_decode(json_encode($result), true);
                        if (isset($result[$j]['pump_info_json'])) {

                            $shiftpumpdata = json_decode($result[$j]['pump_info_json'], true);
                            if ($shiftpumpdata['isELCSelected'] == true) {
                                $status = 'Active';
                            } else {
                                $status = 'Inactive';
                            }
                            // $isDuplicate ( First condition =>is use as true or false when 'isELCSelected' found then check it if it is true then we consider for array ,
                            //  Second condition => when 'isELCSelected' Not found then isDuplicate should be true )
                            // $isDuplicate = !isset($shiftpumpdata['isELCSelected']) || $shiftpumpdata['isELCSelected'];
                            // if ($isDuplicate) {
                            $pump_data[$j]['Shift_Date'] = $params['Start_Date'];
                            $pump_data[$j]['Site_Id'] = $params['Site_Id'];
                            $pump_data[$j]['Shift_No'] = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
                            $pump_data[$j]['DU_No'] = $shiftpumpdata['DU_No'];
                            $pump_data[$j]['Pump_No'] = $shiftpumpdata['Pump_No'];
                            $pump_data[$j]['Nozzle_No'] = $shiftpumpdata['Nozzle_No'];
                            $pump_data[$j]['Start_Totalizer'] = $shiftpumpdata['Start_Totalizer'];
                            $pump_data[$j]['End_Totalizer'] = $shiftpumpdata['End_Totalizer'];
                            $pump_data[$j]['Difference'] = number_format((float)$shiftpumpdata['End_Totalizer'] - $shiftpumpdata['Start_Totalizer'], 2, '.', '');
                            $pump_data[$j]['Product_Name'] = $result[$j]['Product_Name']; //Get prod_name from result
                            $pump_data[$j]['Attendant_Name'] = (isset($shiftpumpdata['Attendant_Name'])) ? $shiftpumpdata['Attendant_Name'] : ''; //Get Attendant_Name from shiftpumpdata if found
                            $pump_data[$j]['Attendant_No'] = (isset($shiftpumpdata['Attendant'])) ? $shiftpumpdata['Attendant'] : ''; //Get Attendant_No from shiftpumpdata if found
                            $pump_data[$j]['Open_Time'] = $result[$j]['Open_Time']; //Get prod_name from result
                            $pump_data[$j]['Close_Time'] = $result[$j]['Close_Time']; //Get prod_name from result
                            $pump_data[$j]['Mode'] = $shiftpumpdata['Mode'];
                            $pump_data[$j]['Status'] = $status;
                            $pump_data[$j]['isELCSelected'] = $shiftpumpdata['isELCSelected'];


                            // $totdifference += $pump_data[$j]['Difference'];
                            // $total['Difference'] = number_format((float)$totdifference, 2, '.', '');
                            // }
                        }
                    }
                    // it is use for reset index of Pump_data array                
                    // Reset array index to maintain proper structure
                    $pump_data[] = array_values($pump_data);

                    // Append total array at the end
                    // $pump_data[] = $total;
                }
                //tank reading part 
                $transStockSummary = $this->shiftEndManualRepo->GetdailystocksummaryReport($params, $isfound);
                $StockSummaryData = $this->deliveryDataManualRepo->getstocksummarydata($params, $isfound);


                if (count($transStockSummary) > 0) {
                    for ($j = 0; $j < count($transStockSummary); $j++) {
                        $TankSummary = json_decode($transStockSummary[$j]->tank_info, true);
                        $tank_data[$j]['Shift_Date'] = $params['Start_Date'];
                        $tank_data[$j]['Site_Id'] = $params['Site_Id'];
                        $tank_data[$j]['Shift_No'] = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_No'] : 0;
                        $tank_data[$j]['Tank_No'] = $TankSummary['Tank_No'];
                        $tank_data[$j]['Ini_Volume'] = number_format((float)$TankSummary['Ini_Volume'], 2, '.', '');
                        $tank_data[$j]['Final_Volume'] = array_key_exists('Ini_Final_Volume', $TankSummary)
                            ? number_format((float)$TankSummary['Ini_Final_Volume'], 2, '.', '')
                            : '0.00';
                        $tank_data[$j]['Product_Name'] = $transStockSummary[$j]->Product_Name;

                        $foundMatch = false;
                        for ($z = 0; $z < count($StockSummaryData); $z++) {
                            if ($tank_data[$j]['Tank_No'] == $StockSummaryData[$z]['Tank_No']) {
                                $tank_data[$j]['Tank_Sale'] = number_format(
                                    (float)$tank_data[$j]['Ini_Volume'] - (float)$tank_data[$j]['Final_Volume'] + (float)$StockSummaryData[$z]['Net_Volume'],
                                    2,
                                    '.',
                                    ''
                                );
                                $foundMatch = true;
                                break;
                            }
                        }

                        // Default Tank_Sale if no match is found
                        if (!$foundMatch) {
                            $tank_data[$j]['Tank_Sale'] = number_format(
                                (float)$tank_data[$j]['Ini_Volume'] - (float)$tank_data[$j]['Final_Volume'],
                                2,
                                '.',
                                ''
                            );
                        }
                    }
                }

                // return response($this->GenerateResponse(200, $pump_data, '', true), 200);
                return response($this->GenerateResponse(200, ['Pump_Data' => $pump_data, 'Tank_Data' => $tank_data], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //update pump test and  End Totalizer update
    public function UpdatePumpTest(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                if ($params['selectedEditType'] == 1) { // Pump Test Volume - Save Trx
                    //find product unit price 
                    $data_price = [
                        'Sid' => $site['id'],
                        'Product_Name' =>  $params['Product_Name']
                    ];
                    $prodetails = $this->productListRepo->FindFirstByArgument($data_price, $isfound);
                    if (count($prodetails) > 0) {
                        $params['Unit_Price'] = $prodetails['Price'];
                        $amount = number_format((float)($prodetails['Price'] * $params['Volume']), 2, '.', '');
                        $params['Amount'] = $amount;
                    }
                    $issaved = true;
                    $isreturn = true;
                    $params['Sid'] = $site['id'];
                    $params['Transaction_Id'] = TransactionNoHelper::GenerateTrxNumber();
                    $params['Transaction_Date'] = date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($params['Open_Time'])));
                    $params['ReceivedDate'] = date("Y-m-d H:i:s");
                    $params['MOP'] = 'PUMPTEST';
                    unset($params['Open_Time']);
                    unset($params['Difference_Tot']);
                    $savetrx = $this->transactionsRepo->Save($params, $issaved, $isreturn);
                    if ($issaved) {
                        //get cash tran details
                        $data_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Product_Name' =>  $params['Product_Name'],
                            'Route_Id2' => $params['Route_Id2'],
                            'Shift_Id' => $params['Shift_Id'],
                            'MOP' => 'CASH',
                        ];
                        $isfound = true;
                        //fetch cash trans of attendant
                        $prev_cashtrans = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                        if (count($prev_cashtrans)  > 0) {
                            $newvol_cash = $prev_cashtrans['Volume'] - $params['Volume'];
                            $newamt_cash = $prev_cashtrans['Unit_Price'] * $newvol_cash;

                            $data_update_cash = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $params['Shift_Id'],
                                'Product_Name' =>  $params['Product_Name'],
                                'Attendant' => $params['Route_Id2'],
                                'MOP' => 'CASH',
                                'Volume' => $newvol_cash,
                                'Amount' => $newamt_cash
                            ];
                            //change volume in cash transaction
                            $update_oldcash = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                        }

                        // ===============================================================================================
                        $user = Auth::guard('admin')->user();
                        $wantreturn = false;
                        $auditarray = [
                            'Sid' =>  $site['id'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'PumpTest & EndTot. Modification',
                            'Operation' => 'Add Trx - Pump Test',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'Shift_Id_' . $params['Shift_Id'],
                            'New_Value' => $params['Transaction_Id'] . '_' . $params['MOP'] . '_' . $params['Volume'],
                            'Remarks' => $params['Remark']
                        ];
                        DB::commit();
                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        return response($this->GenerateResponse(200, [], 'Pump Data Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Create Pump Test Trx!'), 500);
                    }
                } else if ($params['selectedEditType'] == 2) { // End Totalizer update
                    $issaved = true;
                    $isendupdate =  true;
                    //update current shift's end totalizer
                    $data_update = [
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' =>  $params['Shift_Id'],
                        'DU_No' => $params['DU_No'],
                        'Pump_No' => $params['Pump_No'],
                        'Nozzle_No' => $params['Nozzle_No'],
                        'Attendant' => $params['DSM_No'],
                        'Product_Name' => $params['Product_Name'],
                        'End_Tot' => $params['End_Totalizer'],
                        'Diff' => $params['Difference_Tot'],
                        'IsEndUpdate' => $isendupdate,
                        "Mode" => $params['Mode'],
                        "isELCSelected" => $params['isELCSelected']
                    ];
                    $update_current = $this->shiftEndManualRepo->UpdatePumpJsonForModifyEndTot($data_update, $issaved);

                    //fetch next shift's end totalizer for update 
                    $data_nextshift = [
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' =>  $params['Shift_Id'] + 1,
                        'Pump_No' => $params['Pump_No'],
                        'Nozzle_No' => $params['Nozzle_No'],
                        'Product_Name' => $params['Product_Name'],
                        'DU_No' => $params['DU_No'],
                        'Mode' => $params['Mode'],
                        'isELCSelected' => $params['isELCSelected']
                    ];
                    $fetchnextshift = $this->shiftEndManualRepo->FetchNextShiftEndTot($data_nextshift, $isfound);
                    $nextshiftid = $params['Shift_Id'] + 1;
                    $isendupdate = false;
                    if (count($fetchnextshift) > 0 && $fetchnextshift['end_totalizer'] != null && $fetchnextshift['end_totalizer'] != '') {
                        $nextshiftendtot = $fetchnextshift['end_totalizer'];
                        $currnewendtot = $params['End_Totalizer'];

                        if ($currnewendtot > $nextshiftendtot && $params['Site_Id'] != 'KP27') { //set KP27 condition for temp until they finish update tot(Gaurav(10102025))
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Cannot Update This Value As This Is Greater Than Next Shifts Endtot. Add Smaller Value!'), 500);
                        } else {
                            //update next shift's start tot and difference tot
                            $diffnextshift = $nextshiftendtot - $currnewendtot;

                            $data_update_next = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $nextshiftid,
                                'DU_No' => $params['DU_No'],
                                'Pump_No' => $params['Pump_No'],
                                'Nozzle_No' => $params['Nozzle_No'],
                                'Product_Name' => $params['Product_Name'],
                                'Start_Tot' => $params['End_Totalizer'],
                                'Next_Diff' => $diffnextshift,
                                'IsEndUpdate' => $isendupdate,
                                "Mode" => $params['Mode'],
                                "isELCSelected" => $params['isELCSelected']
                            ];
                            $update_next = $this->shiftEndManualRepo->UpdatePumpJsonForModifyEndTot($data_update_next, $issaved);
                        }
                    } else { // Case when next shift is open - only update start tot , do not update difffrence
                        $data_update_next = [
                            'Site_Id' => $params['Site_Id'],
                            'Shift_Id' => $nextshiftid,
                            'DU_No' => $params['DU_No'],
                            'Pump_No' => $params['Pump_No'],
                            'Nozzle_No' => $params['Nozzle_No'],
                            'Product_Name' => $params['Product_Name'],
                            'Start_Tot' => $params['End_Totalizer'],
                            'Next_Diff' => null,
                            'IsEndUpdate' => $isendupdate,
                            "Mode" => $params['Mode'],
                            "isELCSelected" => $params['isELCSelected']
                        ];
                        $update_next = $this->shiftEndManualRepo->UpdatePumpJsonForModifyEndTot($data_update_next, $issaved);
                    }

                    if ($issaved) {
                        $user = Auth::guard('admin')->user();
                        $wantreturn = false;
                        $auditarray = [
                            'Sid' =>  $site['id'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'PumpTest & EndTot. Modification',
                            'Operation' => 'Update End Totalizer',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => $params['Shift_Id'] . '_' . $params['DSM_No'] . '_' . $params['Product_Name'] . '_' . $params['OldEndTot'],
                            'New_Value' => $params['End_Totalizer'],
                            'Remarks' => $params['Remark']
                        ];
                        DB::commit();
                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        return response($this->GenerateResponse(200, [], 'End Totalizer Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Update End Totalizer!'), 500);
                    }
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //modify tank reading 
    public function UpdateTankData(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {

                $issaved = true;
                $isendupdate =  true;
                //update current shift's end vol,close dip
                $data_update = [
                    'Site_Id' => $params['Site_Id'],
                    'Shift_Id' =>  $params['Shift_Id'],
                    'Tank_No' => $params['Tank_No'],
                    'End_Vol' => $params['End_Vol'],
                    'Close_Dip' => $params['closedip'],
                    'IsEndUpdate' => $isendupdate,
                    'Sid' => $site['id']
                ];
                $update_current = $this->shiftEndManualRepo->UpdateTankJsonForModifyEndVol($data_update, $issaved);

                //update in shift inventorty table (end vol)
                $update_currentshiftinv = $this->shiftInventoryRepo->UpdateShiftInvenForTankModify($data_update, $issaved);

                //update next shift's start vol,open dip
                $isendupdate = false;
                $data_update_next = [
                    'Site_Id' => $params['Site_Id'],
                    'Shift_Id' =>  $params['Shift_Id'] + 1,
                    'Tank_No' => $params['Tank_No'],
                    'Start_Vol' => $params['End_Vol'],
                    'Open_Dip' => $params['closedip'],
                    'IsEndUpdate' => $isendupdate,
                    'Sid' => $site['id']
                ];
                $update_next = $this->shiftEndManualRepo->UpdateTankJsonForModifyEndVol($data_update_next, $issaved); //update start vol 

                //update in shift inventorty table (next shift start vol)
                $update_nextshiftinv = $this->shiftInventoryRepo->UpdateShiftInvenForTankModify($data_update_next, $issaved);

                if ($issaved) {
                    $user = Auth::guard('admin')->user();
                    $wantreturn = false;
                    $auditarray = [
                        'Sid' =>  $site['id'],
                        'Site_Id' =>  $params['Site_Id'],
                        'Module' =>  'Tank Modification',
                        'Operation' => 'Update End Volume',
                        'Created_By' => $user->Name,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'Shift_' . $params['Shift_Id'] . '_TankNo_' . $params['Tank_No'] . '_OldEndVol_' . $params['OldEndVol'],
                        'New_Value' => 'NewEndVol_' .  $params['End_Vol'] . '_CloseDip_' . $params['closedip'],
                        'Remarks' => $params['Remark']
                    ];
                    DB::commit();
                    $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                    return response($this->GenerateResponse(200, [], 'End Volume Updated Successfully'), 200);
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(500, [], 'Unable To Update End Volume!'), 500);
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Oflloading - fetch offloading data 
    public function FetchOffloadingData(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $offloadings = $this->deliveryDataManualRepo->GetOffloadingForModification($params, $isfound);

            $arr_offloading = json_decode(json_encode($offloadings), true);
            return response($this->GenerateResponse(200, ['Offloading_Data' => $arr_offloading], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //offloading - update offloading data
    public function UpdateOffloading(Request $request)
    {
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token');
            $currenttime = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('admin')->user();
            $issaved = true;
            $isreturn = true;
            $primary_key = $params['offloadingid'];
            $auditOperationmsg = '';
            $OldValue = null;
            $NewValue = null;

            if ($params['selectedtype'] == "Generate Date") {
                $auditOperationmsg = 'Update Sys Gen Date';
                $OldValue = 'DeliveryTable_Id -' . $primary_key . '_OldDate -' . $params['olddate'];
                $NewValue = $params['newgeneratedate'];
                $data = [
                    'Sys_Gen_Time' => $params['newgeneratedate'],
                    'Para1' => $params['remark'], //Store Modification remark
                    'Modified_By' => $user->Name,
                    'Modified_Date' => $currenttime
                ];
                $update = $this->deliveryDataManualRepo->Update($primary_key, $data, $issaved, $isreturn);
            } elseif ($params['selectedtype'] == "Offloading Qty") {

                $dnoteqty = $params['dnoteqty'];
                $newoffloadingqty = $params['offloadingqty'];
                $oldoffloadingqty = $params['oldoffloadingqty'];
                //find sum of prev invoice qty 
                $isfound = true;
                $invoice_data = [
                    'Invoice_No' => $params['dnoteno'],
                    'Sid' => $params['sid']
                ];
                $previnvoicesum = $this->deliveryDataManualRepo->SelectSumInvoiceQtyByNo($invoice_data, $isfound);
                if (count($previnvoicesum) > 0) {
                    $prevsum = $previnvoicesum[0]['sum'];
                } else {
                    $prevsum = 0;
                }
                $totalqty = $prevsum - $oldoffloadingqty + $newoffloadingqty;

                $allowednoteqty = $dnoteqty + 200;
                if ($totalqty < $allowednoteqty) {
                    $auditOperationmsg = 'Update Offloading Qty';
                    $OldValue = 'DeliveryTable_Id -' . $primary_key . '_OldOffQty -' . $params['oldoffloadingqty'];
                    $NewValue = $params['offloadingqty'];
                    $data = [
                        'Invoice_Qty' => $params['offloadingqty'],
                        'Para1' => $params['remark'], //Store Modification remark
                        'Modified_By' => $user->Name,
                        'Modified_Date' => $currenttime
                    ];
                    $update = $this->deliveryDataManualRepo->Update($primary_key, $data, $issaved, $isreturn);


                    $diff_invoicenddelivery = $dnoteqty - $totalqty; // find diff of dnote qty and total used qty
                    $Fcc_Ack_invoicedata = 0;
                    //when difference of Product Quantity from Invoice_data and sum of Invoice_Qty from Deliverydata_Manual is within 500 then set Fcc_Ack in Invoice_Data = 1
                    if ($diff_invoicenddelivery >= 0 && $diff_invoicenddelivery <= 500) {
                        $Fcc_Ack_invoicedata = 1; // it means this dnote is completely used it will not display in ddl of manual offloading
                    }
                    $invoicedata = [
                        'id' => $params['invoice_id'],
                        'FCC_Ack' => $Fcc_Ack_invoicedata, //update
                        'Receive_Date' => $currenttime
                    ];
                    $UpdateInvoiceData = $this->invoiceDataRepo->UpdateInvoice($invoicedata);
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(442, [], 'Unable To Update Offloading As Offloading Qty Is Higher Than Dnote Qty!'), 442);
                }
            } elseif ($params['selectedtype'] == "Received Qty") {

                $dnoteqty = $params['dnoteqty'];
                $NewValue = $params['receivedqty'];

                //Received Qty cannot Be Greater than Dnote Qty
                if ($NewValue <= $dnoteqty) {
                    $auditOperationmsg = 'Update Received Qty';
                    $OldValue = 'DeliveryTable_Id -' . $primary_key . '_OldRecQty -' . $params['oldreceivedqty'];
                    $NewValue = $params['receivedqty'];
                    $data = [
                        'Net_Volume' => $params['receivedqty'],
                        'Para1' => $params['remark'], //Store Modification remark
                        'Modified_By' => $user->Name,
                        'Modified_Date' => $currenttime
                    ];
                    $update = $this->deliveryDataManualRepo->Update($primary_key, $data, $issaved, $isreturn);
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(442, [], 'Unable To Update Offloading As Received Qty Is Higher Than Dnote Qty!'), 442);
                }
            }
            if ($issaved) {
                $user = Auth::guard('admin')->user();
                $wantreturn = false;
                $auditarray = [
                    'Site_Id' =>  $params['siteid'],
                    'Module' =>  'Offloading Modification',
                    'Operation' => $auditOperationmsg,
                    'Created_By' => $user->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => $OldValue,
                    'New_Value' => $NewValue,
                ];
                DB::commit();
                $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                return response($this->GenerateResponse(200, [], 'Offloading Updated Successfully'), 200);
            } else {
                DB::rollBack();
                return response($this->GenerateResponse(500, [], 'Unable To Update Offloading!'), 500);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Tally Modification - fetch tally data 
    public function FetchTallyData(Request $request)
    {
        try {

            $isfound = true;
            $params = $request->except('_method', '_token');

            $tallydata = $this->tallyDataRepo->FetchTallyTrxDataForModification($params, $isfound);

            $array_tallydata = json_decode(json_encode($tallydata), true);

            $filtered = array_values(array_filter($array_tallydata, function ($item) {
                return (
                    $item['tally_cash'] != $item['trx_cash'] ||
                    $item['tally_credit'] != $item['trx_credit'] ||
                    $item['tally_card'] != $item['trx_card']
                );
            }));

            return response($this->GenerateResponse(200, ['Tally_Data' => $filtered], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Settle Tally Data By Modification
    public function UpdateTallyDataByModification(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $issuccess = true;
            //Delete Data In Tally of that site's shift 
            $deletefromtally = $this->tallyDataRepo->DeleteDataByModification($params, $issuccess);

            if ($issuccess) {
                $auditarray = [
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'Tally Modification',
                    'Operation' => 'Reset',
                    'Created_By' => $user->Name,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'Data Deleted Of Date_' . $params['Date'] . ' Shift - ' . $params['Shift']
                    // 'New_Value' => '',
                    // 'Extra' => $extrajson
                ];
                $isreturn = true;
                $issaved = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            }

            //**************************************************  Save Tally Data   ******************************************************************************//

            //find open time and close time from shiftend manual

            $data = [
                'Site_Id' => $params['Site_Id'],
                'Shift_Id' => $params['Shift_Id']
            ];
            $isfound = true;

            $shiftenddata = $this->shiftEndManualRepo->FindByArgument($data, $isfound);
            if (count($shiftenddata) > 0) {
                $opentime = $shiftenddata[0]['Open_Time'];
                $closetime = $shiftenddata[0]['Close_Time'];
            }
            //Arrange data for transaction data fetch [Build Array As per Crone Job]

            $shiftName = $params['Shift'];
            $shiftCode = strtoupper(substr($shiftName, -1));
            $startKey = "Shift{$shiftCode}_start_date";
            $endKey   = "Shift{$shiftCode}_end_date";
            $shiftName = $params['Shift']; // e.g., "Shift A"
            $shiftCode = strtoupper(substr($shiftName, -1)); // "A" or "B"

            $startKey = "Shift{$shiftCode}_start_date";
            $endKey   = "Shift{$shiftCode}_end_date";

            $formatted_trx = [
                'Site_Id' => [$params['Site_Id']],
                'ShiftCode' => [$shiftCode],
                $startKey => $opentime,
                $endKey => $closetime,
            ];

            $Sitetallydata = $this->transactionsRepo->GetTallySalesData($formatted_trx, $isfound);

            $result = json_decode(json_encode($Sitetallydata), true);
            $invoiceDate = date('d-m-Y', strtotime($params['Date']));
            $StoreDate = $params['Date'];
            $poDate = date('d.m.Y', strtotime($StoreDate));

            $Finalresult = [];
            $wantreturn = true;
            foreach ($result as $val) {
                //Generate Invoice No For All MOP
                $InvoiceNo = '';

                // Set Voucher Type
                if ($val['MOP'] === 'CREDIT') {
                    $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
                } elseif ($val['MOP'] === 'CASH') {
                    $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['Site_Name']));
                } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                    $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
                } elseif ($val['MOP'] === 'ONLINE') {
                    $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
                } else {
                    $voucherType = ''; // Default case, if needed
                }

                // Set Party Name
                if ($val['MOP'] === 'CREDIT') {
                    $partyName = $val['site_name'];
                } elseif ($val['MOP'] === 'CASH') {
                    $partyName = $val['Site_Name'] . ' Collection';
                } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                    $partyName = $val['order_no'] . ' ' . $val['ro_name'];
                } elseif ($val['MOP'] === 'ONLINE') {
                    $partyName =  'ONLINE' . ' ' . $val['ro_name'];
                } else {
                    $partyName = ''; // Default case, if needed
                }

                // Set Truck No
                if ($val['MOP'] === 'CREDIT') {
                    $truckNo = $val['Vehicle_No'];
                } elseif ($val['MOP'] === 'CASH') {
                    $truckNo = 'CASH SALE';
                } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                    $truckNo = $val['order_no'] . ' ' . $val['ro_name'];
                } else {
                    $truckNo = ''; // Default case, if needed
                }

                // Set PO No
                if ($val['MOP'] === 'CREDIT' || $val['MOP'] === 'Credit') {
                    $PoNO = $val['order_no'];
                } elseif ($val['MOP'] === 'CASH' || $val['MOP'] === 'Cash') {
                    $PoNO = ($val['shift'] == 'Shift A') ? 1 : 2;
                } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'Card' || $val['MOP'] === 'MOBILEPAY') {
                    // $PoNO = $val['Transaction_Id'];
                    $PoNO = ($val['shift'] == 'Shift A') ? 1 : 2;
                } else {
                    $PoNO = ''; // Default case, if needed
                }

                //New Set Sales_Ledger
                //Remove KARAN Name From SiteName where Country Rwanda
                $SalesLedger = '';
                if ($val['Division_Id'] === 7) {
                    $result = preg_replace("/karan/i", "", $val['ro_name']);
                    $result = trim($result);
                    $SalesLedger = 'Fuel Retail Sales ' . $result;
                } else {
                    $SalesLedger = 'Fuel Retail Sales'; // Default case
                }

                // Diesel Shimabala

                $Finalresult = [
                    'Site_Id' => $val['Site_Id'],
                    'Inv_Date' => $invoiceDate,
                    'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo,
                    // 'Inv No' => $val['Transaction_Id'],
                    'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, // Assuming this is a key in $val
                    'Voucher_Type' => $voucherType,
                    'Sales_Ledger' => $SalesLedger,
                    'Party_Name' => $partyName,
                    'SKU_Name' => str_replace(' ', '&nbsp;', $val['skuname']),
                    'Godown' => isset($val['ro_name']) ? $val['ro_name'] . ' Location' : $val['Site_Name'] . ' Location',
                    'Qty' => $val['tot_volume'],
                    'Base_Price' => $val['base_price'],
                    'Amount' => $val['amount'],
                    'VAT' => $val['vat_amount'],
                    'Grand_total' => $val['grand_amount'],
                    'NARRATION' => $val['narration'],
                    'PO_No' => $PoNO,
                    'PODate' => $poDate,
                    'TruckNo' => $truckNo,
                    'Qty.' => $val['tot_volume'],
                    'Cost_Center' => '', // Assuming this is a key in $val
                    'TSC_Payable' => '', // Assuming this is a key in $val
                    'CNT' => '', // Assuming this is a key in $val
                    'Shift_UDF' => '', // Assuming this is a key in $val
                    'Currency' => '', // Assuming this is a key in $val
                    'Customer_Refrence_No' => '', // Assuming this is a key in $val
                    'D_Note_No' => '', // Assuming this is a key in $val
                    'Shift' => $val['shift'],
                    'Payment_Type' => $val['MOP'], //set mop value for further use
                    'Shift_Id' => $val['Shift_Id'],
                    'Cost_Center' => isset($val['Site_Name']) ? $val['Site_Name'] : $val['ro_name'] //add site name
                ];
                if (count($Finalresult) > 0) {
                    $saveArray = [
                        'Sid' => $val['Sid'],
                        'Site_Id' => $val['Site_Id'],
                        'Invoice_No' => $InvoiceNo,
                        'Date' => $StoreDate,
                        'MOP' => $val['MOP'],
                        'Create_By' => $user->Name,
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Tallyjson' => json_encode($Finalresult),
                        'Shift' => $val['shift'],
                        'Shift_Id' => $val['Shift_Id']
                    ];
                    $save = $this->tallyDataRepo->Save($saveArray, $issaved, $wantreturn);
                }
            }

            if ($issaved) {
                DB::commit();
                return response($this->GenerateResponse(200, [], 'Tally Data Updated Successfully'), 200);
            } else {
                DB::rollBack();
                return response($this->GenerateResponse(500, [], 'Unable To Update Tally!'), 500);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //Automation Modication Start

    //Pump Tank modification
    public function GetPumpTankDataOfAutoSite(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $result = $this->shiftEndManualRepo->GetDailyShiftData($params, $isfound);
                // $totdifference = 0;
                //tank reading
                $tank_data = [];

                //tank reading part 
                $transStockSummary = $this->shiftEndManualRepo->GetdailystocksummaryReport($params, $isfound);
                $StockSummaryData = $this->deliveryDataManualRepo->getstocksummarydata($params, $isfound);


                if (count($transStockSummary) > 0) {
                    for ($j = 0; $j < count($transStockSummary); $j++) {
                        $TankSummary = json_decode($transStockSummary[$j]->tank_info, true);
                        $tank_data[$j]['Shift_Date'] = $params['Start_Date'];
                        $tank_data[$j]['Site_Id'] = $params['Site_Id'];
                        $tank_data[$j]['Shift_No'] = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_No'] : 0;
                        $tank_data[$j]['Open_Time'] = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
                        $tank_data[$j]['Close_Time'] = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
                        $tank_data[$j]['Tank_No'] = $TankSummary['Tank_No'];
                        $tank_data[$j]['Ini_Volume'] = number_format((float)$TankSummary['Ini_Volume'], 2, '.', '');
                        $tank_data[$j]['Final_Volume'] = array_key_exists('Ini_Final_Volume', $TankSummary)
                            ? number_format((float)$TankSummary['Ini_Final_Volume'], 2, '.', '')
                            : '0.00';
                        $tank_data[$j]['Product_Name'] = $transStockSummary[$j]->Product_Name;

                        $foundMatch = false;
                        for ($z = 0; $z < count($StockSummaryData); $z++) {
                            if ($tank_data[$j]['Tank_No'] == $StockSummaryData[$z]['Tank_No']) {
                                $tank_data[$j]['Tank_Sale'] = number_format(
                                    (float)$tank_data[$j]['Ini_Volume'] - (float)$tank_data[$j]['Final_Volume'] + (float)$StockSummaryData[$z]['Net_Volume'],
                                    2,
                                    '.',
                                    ''
                                );
                                $foundMatch = true;
                                break;
                            }
                        }

                        // Default Tank_Sale if no match is found
                        if (!$foundMatch) {
                            $tank_data[$j]['Tank_Sale'] = number_format(
                                (float)$tank_data[$j]['Ini_Volume'] - (float)$tank_data[$j]['Final_Volume'],
                                2,
                                '.',
                                ''
                            );
                        }
                    }
                }

                // Pump Reading
                $pump_data = [];


                if (count($result) > 0) {
                    for ($j = 0; $j < count($result); $j++) {
                        $result = json_decode(json_encode($result), true);
                        if (isset($result[$j]['pump_info_json'])) {

                            $shiftpumpdata = json_decode($result[$j]['pump_info_json'], true);
                            // if ($shiftpumpdata['isELCSelected'] == true) {
                            //     $status = 'Active';
                            // } else {
                            //     $status = 'Inactive';
                            // }
                            // $isDuplicate ( First condition =>is use as true or false when 'isELCSelected' found then check it if it is true then we consider for array ,
                            //  Second condition => when 'isELCSelected' Not found then isDuplicate should be true )
                            // $isDuplicate = !isset($shiftpumpdata['isELCSelected']) || $shiftpumpdata['isELCSelected'];
                            // if ($isDuplicate) {
                            $pump_data[$j]['Shift_Date'] = $params['Start_Date'];
                            $pump_data[$j]['Site_Id'] = $params['Site_Id'];
                            $pump_data[$j]['Shift_No'] = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
                            $pump_data[$j]['DU_No'] = $shiftpumpdata['DU_No'];
                            $pump_data[$j]['Pump_No'] = $shiftpumpdata['Pump_No'];
                            $pump_data[$j]['Nozzle_No'] = $shiftpumpdata['Nozzle_No'];
                            $pump_data[$j]['Start_Totalizer'] = $shiftpumpdata['Start_Totalizer'];
                            $pump_data[$j]['End_Totalizer'] = $shiftpumpdata['End_Totalizer'];
                            $pump_data[$j]['Difference'] = number_format((float)$shiftpumpdata['End_Totalizer'] - $shiftpumpdata['Start_Totalizer'], 2, '.', '');
                            $pump_data[$j]['Product_Name'] = $result[$j]['Product_Name']; //Get prod_name from result
                            // $pump_data[$j]['Attendant_Name'] = (isset($shiftpumpdata['Attendant_Name'])) ? $shiftpumpdata['Attendant_Name'] : ''; //Get Attendant_Name from shiftpumpdata if found
                            // $pump_data[$j]['Attendant_No'] = (isset($shiftpumpdata['Attendant'])) ? $shiftpumpdata['Attendant'] : ''; //Get Attendant_No from shiftpumpdata if found
                            $pump_data[$j]['Open_Time'] = $result[$j]['Open_Time'];
                            $pump_data[$j]['Close_Time'] = $result[$j]['Close_Time'];
                            // $pump_data[$j]['Mode'] = $shiftpumpdata['Mode'];
                            // $pump_data[$j]['Status'] = $status;
                            // $pump_data[$j]['isELCSelected'] = $shiftpumpdata['isELCSelected'];


                            // $totdifference += $pump_data[$j]['Difference'];
                            // $total['Difference'] = number_format((float)$totdifference, 2, '.', '');
                            // }
                        }
                    }
                    // it is use for reset index of Pump_data array                
                    // Reset array index to maintain proper structure
                    $pump_data = array_values($pump_data);

                    // Append total array at the end
                    // $pump_data[] = $total;
                }

                // return response($this->GenerateResponse(200, $pump_data, '', true), 200);
                return response($this->GenerateResponse(200, ['Pump_Data' => $pump_data, 'Tank_Data' => $tank_data], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //modify tank reading 
    public function UpdateAutoTankData(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {

                $issaved = true;
                $isendupdate =  true;
                //update current shift's end vol,close dip
                $data_update = [
                    'Site_Id' => $params['Site_Id'],
                    'Shift_Id' =>  $params['Shift_Id'],
                    'Tank_No' => $params['Tank_No'],
                    'End_Vol' => $params['End_Vol'],
                    'IsEndUpdate' => $isendupdate,
                    'Sid' => $site['id']
                ];
                $update_current = $this->shiftEndManualRepo->UpdateEndVolInTankJsonAutoSite($data_update, $issaved);

                //update in shift inventorty table (end vol)
                $update_currentshiftinv = $this->shiftInventoryRepo->UpdateShiftInvenForTankModify($data_update, $issaved);

                //update next shift's start vol,open dip
                $isendupdate = false;
                $data_update_next = [
                    'Site_Id' => $params['Site_Id'],
                    'Shift_Id' =>  $params['Shift_Id'] + 1,
                    'Tank_No' => $params['Tank_No'],
                    'Start_Vol' => $params['End_Vol'],
                    // 'Open_Dip' => $params['closedip'],
                    'IsEndUpdate' => $isendupdate,
                    'Sid' => $site['id']
                ];
                $update_next = $this->shiftEndManualRepo->UpdateEndVolInTankJsonAutoSite($data_update_next, $issaved); //update start vol 

                //update in shift inventorty table (next shift start vol)
                $update_nextshiftinv = $this->shiftInventoryRepo->UpdateShiftInvenForTankModify($data_update_next, $issaved);

                if ($issaved) {
                    $user = Auth::guard('admin')->user();
                    $wantreturn = false;
                    $auditarray = [
                        'Sid' =>  $site['id'],
                        'Site_Id' =>  $params['Site_Id'],
                        'Module' =>  'Auto Tank Modification',
                        'Operation' => 'Update End Volume',
                        'Created_By' => $user->Name,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'Shift_' . $params['Shift_Id'] . '_TankNo_' . $params['Tank_No'] . '_OldEndVol_' . $params['OldEndVol'],
                        'New_Value' => 'NewEndVol_' .  $params['End_Vol'],
                        'Remarks' => $params['Remark']
                    ];
                    DB::commit();
                    $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                    return response($this->GenerateResponse(200, [], 'End Volume Updated Successfully'), 200);
                } else {
                    DB::rollBack();
                    return response($this->GenerateResponse(500, [], 'Unable To Update End Volume!'), 500);
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //update pump test and End Totalizer update
    public function UpdateAutoPumpTest(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                if ($params['selectedEditType'] == 1) { // Pump Test Volume - Save Trx
                    //find product unit price 
                    $data_price = [
                        'Sid' => $site['id'],
                        'Product_Name' =>  $params['Product_Name']
                    ];
                    $prodetails = $this->productListRepo->FindFirstByArgument($data_price, $isfound);
                    if (count($prodetails) > 0) {
                        $params['Unit_Price'] = $prodetails['Price'];
                        $amount = number_format((float)($prodetails['Price'] * $params['Volume']), 2, '.', '');
                        $params['Amount'] = $amount;
                    }
                    $issaved = true;
                    $isreturn = true;
                    $params['Sid'] = $site['id'];
                    $params['Transaction_Id'] = TransactionNoHelper::GenerateTrxNumber();
                    $params['Transaction_Date'] = date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($params['Open_Time'])));
                    $params['ReceivedDate'] = date("Y-m-d H:i:s");
                    $params['MOP'] = 'PUMPTEST';
                    unset($params['Open_Time']);
                    unset($params['Difference_Tot']);
                    $savetrx = $this->transactionsRepo->Save($params, $issaved, $isreturn);
                    if ($issaved) {
                        //get cash tran details
                        $data_cash = [
                            'Site_Id' => $params['Site_Id'],
                            'Product_Name' =>  $params['Product_Name'],
                            'Route_Id2' => $params['Route_Id2'],
                            'Shift_Id' => $params['Shift_Id'],
                            'MOP' => 'CASH',
                        ];
                        $isfound = true;
                        //fetch cash trans of attendant
                        $prev_cashtrans = $this->transactionsRepo->LatestCashTransDetails($data_cash, $isfound);
                        if (count($prev_cashtrans)  > 0) {
                            $newvol_cash = $prev_cashtrans['Volume'] - $params['Volume'];
                            $newamt_cash = $prev_cashtrans['Unit_Price'] * $newvol_cash;

                            $data_update_cash = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $params['Shift_Id'],
                                'Product_Name' =>  $params['Product_Name'],
                                'Attendant' => $params['Route_Id2'],
                                'MOP' => 'CASH',
                                'Volume' => $newvol_cash,
                                'Amount' => $newamt_cash
                            ];
                            //change volume in cash transaction
                            $update_oldcash = $this->transactionsRepo->UpdateCashTransForModification($data_update_cash);
                        }

                        // ===============================================================================================
                        $user = Auth::guard('admin')->user();
                        $wantreturn = false;
                        $auditarray = [
                            'Sid' =>  $site['id'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'PumpTest & EndTot. Modification',
                            'Operation' => 'Add Trx - Pump Test',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'Shift_Id_' . $params['Shift_Id'],
                            'New_Value' => $params['Transaction_Id'] . '_' . $params['MOP'] . '_' . $params['Volume'],
                            'Remarks' => $params['Remark']
                        ];
                        DB::commit();
                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        return response($this->GenerateResponse(200, [], 'Pump Data Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Create Pump Test Trx!'), 500);
                    }
                } else if ($params['selectedEditType'] == 2) { // End Totalizer update
                    $issaved = true;
                    $isendupdate =  true;

                    //update current shift's end totalizer
                    $data_update = [
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' =>  $params['Shift_Id'],
                        'DU_No' => $params['DU_No'],
                        'Pump_No' => $params['Pump_No'],
                        'Nozzle_No' => $params['Nozzle_No'],
                        'End_Tot' => $params['End_Totalizer'],
                        'IsEndUpdate' => $isendupdate,
                    ];
                    $update_current = $this->shiftEndManualRepo->UpdateAutoPumpJsonForModifyEndTot($data_update, $issaved);

                    //fetch next shift's end totalizer for update 
                    $data_nextshift = [
                        'Site_Id' => $params['Site_Id'],
                        'Shift_Id' =>  $params['Shift_Id'] + 1,
                        'Pump_No' => $params['Pump_No'],
                        'Nozzle_No' => $params['Nozzle_No'],
                        'Product_Name' => $params['Product_Name'],
                        'DU_No' => $params['DU_No'],
                    ];
                    $fetchnextshift = $this->shiftEndManualRepo->FetchNextShiftEndTotAutoSite($data_nextshift, $isfound);
                    $nextshiftid = $params['Shift_Id'] + 1;
                    $isendupdate = false;
                    if (count($fetchnextshift) > 0 && $fetchnextshift['end_totalizer'] != null && $fetchnextshift['end_totalizer'] != '') {
                        $nextshiftendtot = $fetchnextshift['end_totalizer'];
                        $currnewendtot = $params['End_Totalizer'];

                        if ($currnewendtot > $nextshiftendtot && $params['Site_Id'] != 'KP14' && $params['Site_Id'] != 'KP16') {
                            DB::rollBack();
                            return response($this->GenerateResponse(500, [], 'Cannot Update This Value As This Is Greater Than Next Shifts Endtot. Add Smaller Value!'), 500);
                        } else {
                            //update next shift's start tot and difference tot
                            $diffnextshift = $nextshiftendtot - $currnewendtot;

                            $data_update_next = [
                                'Site_Id' => $params['Site_Id'],
                                'Shift_Id' => $nextshiftid,
                                'DU_No' => $params['DU_No'],
                                'Pump_No' => $params['Pump_No'],
                                'Nozzle_No' => $params['Nozzle_No'],
                                'Start_Tot' => $params['End_Totalizer'],
                                'Next_Diff' => $diffnextshift,
                                'IsEndUpdate' => $isendupdate
                            ];
                            $update_next = $this->shiftEndManualRepo->UpdateAutoPumpJsonForModifyEndTot($data_update_next, $issaved);
                        }
                    } else { // Case when next shift is open - only update start tot , do not update difffrence
                        $data_update_next = [
                            'Site_Id' => $params['Site_Id'],
                            'Shift_Id' => $nextshiftid,
                            'DU_No' => $params['DU_No'],
                            'Pump_No' => $params['Pump_No'],
                            'Nozzle_No' => $params['Nozzle_No'],
                            'Product_Name' => $params['Product_Name'],
                            'Start_Tot' => $params['End_Totalizer'],
                            'IsEndUpdate' => $isendupdate,
                        ];
                        $update_next = $this->shiftEndManualRepo->UpdateAutoPumpJsonForModifyEndTot($data_update_next, $issaved);
                    }

                    if ($issaved) {
                        $user = Auth::guard('admin')->user();
                        $wantreturn = false;
                        $auditarray = [
                            'Sid' =>  $site['id'],
                            'Site_Id' =>  $params['Site_Id'],
                            'Module' =>  'Auto Pump EndTot Modification',
                            'Operation' => 'Update End Totalizer',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => $params['Shift_Id'] . '_' . $params['Product_Name'] . '_' . $params['OldEndTot'],
                            'New_Value' => $params['End_Totalizer'],
                            'Remarks' => $params['Remark']
                        ];
                        DB::commit();
                        $save = $this->auditTrailsRepo->Save($auditarray, $issaved, $wantreturn);
                        return response($this->GenerateResponse(200, [], 'End Totalizer Updated Successfully'), 200);
                    } else {
                        DB::rollBack();
                        return response($this->GenerateResponse(500, [], 'Unable To Update End Totalizer!'), 500);
                    }
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
