<?php

namespace App\Http\Controllers\Web\Payment;

use App\Helper\DateTimeHelper;
use App\Helper\ImageHelper;
use App\Helper\SessionHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Currency\Methods\CurrencyInterface;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerPayment\Methods\CustomerPaymentInterface;
use App\ORM_Model\ParaConfig\Methods\ParaConfigInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Support\Facades\DB;

class CustomerPaymentController extends Controller
{

    use OtherTrait;
    private $issuccess = true;
    private $paymentRepo;
    private $customerRepo;
    private $customerledgerRepo;
    private $auditTrailsRepo;
    private $paraConfigRepo;
    private $currencyRepo;
    public function __construct(
        CustomerPaymentInterface $customerPaymentInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        CustomerLedgerInterface $customerLedgerInterface,
        AuditTrailsInterface $auditTrailsInterface,
        ParaConfigInterface $paraConfigInterface,
        CurrencyInterface $currencyInterface
    ) {
        $this->paymentRepo = $customerPaymentInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->customerledgerRepo = $customerLedgerInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->paraConfigRepo = $paraConfigInterface;
        $this->currencyRepo = $currencyInterface;
    }

    //Get Login customer For Payment
    public function GetCustomerlist()
    {
        try {
            $isfound = true;
            $user = Auth::guard('admin')->user();
            $divisionlist = SessionHelper::GetDivisionaccess();
            $customer = $this->customerRepo->GetCustomer($divisionlist, $isfound);
            if ($customer === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['customerlist' => $customer, 'user' => $user], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Create Payment By Customer
    public function CreatePayment(Request $request)
    {
        //Method_Type = 1 Cash, 2 = UPI/Online
        try {
            DB::beginTransaction();
            $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');
            $getmoneyexchange = $this->currencyRepo->FindExchangeCurrencyList($isfound);
            $params['Create_By'] = Auth::guard('admin')->user()->Login_Id;
            $params['Create_Date'] =  $Zambiadatetime;
            $params['Pay_Date'] = $params['Create_Date'];
            $customer = $this->customerRepo->Search($params['Custid'], $isfound);
            if (!$customer) {
                return response($this->GenerateResponse(400, [], "Error In Find Customer..."), 400);
            }
            $data = [
                "Custid" => $params['Custid'],
                'Cust_No' => $customer['Customer_No'],
            ];
            //Image set path and save
            $Img = [];
            if (isset($params['Image'])) {
                foreach ($params['Image'] as $index => $Image) {
                    $PaymentImage = ImageHelper::PaymentImageUpload($data, $Image);
                    $Img['Payment_Img'][] = $PaymentImage;
                }
            } else {
                $Img['Payment_Img'] = [];
            }
            if (array_key_exists('Customer_Name', $params)) {
                unset($params['Customer_Name']);
            }
            $params['Image'] =  json_encode($Img);

            $amount = $params['Amount'];
            $exchangeValue = null;
            $paycurrency = $params['Paycurrency'];
            if ($paycurrency != 'null') {
                foreach ($getmoneyexchange as $exchange) {
                    if ($exchange['Currencytype'] === $paycurrency) {
                        $exchangeValue = (float)$exchange['Currencyvalue'];
                        break;
                    }
                }
                if ($exchangeValue == 0) {
                    return response($this->GenerateResponse(400, [], "Please Add Exchange Rate First(Contact to Admin)"), 400);
                }
                if (in_array($paycurrency, ["RWF", "MWK", "MZN"]) && $exchangeValue) {
                    $amount = $amount / $exchangeValue;
                } elseif ($paycurrency === "USD" && $exchangeValue) {
                    $amount = $amount * $exchangeValue;
                } else {
                    $amount = $amount;
                }
            }
            $savepaymennt = [
                'Custid' => $params['Custid'],
                'Method' => $params['Method'] != 'null' ? $params['Method'] : null,
                'Ref_No' => $params['Ref_No'] != 'null' ? $params['Ref_No'] : null,
                'Description' => $params['Description'] != 'null' ? $params['Description'] : null,
                'Amount' => $amount,
                'Pay_Date' => $params['Create_Date'],
                'Image' => $params['Image'],
                'Create_By' => Auth::guard('admin')->user()->Login_Id,
                'Create_Date' =>  $Zambiadatetime,
                'Data1' => $params['Paycurrency'] . '_' . $params['Amount'], //Payment Currency
                'Data2' => $params['CustCurrency'], //Customer Currnecy
            ];
            $Payment = $this->paymentRepo->Save($savepaymennt, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception saving Payment");
            }
            $auditarray = [
                // 'Sid' =>  $sid,
                // 'Site_Id' => $params['Site_Id'],
                'Module' =>  'Payment Create',
                'Operation' => 'Save',
                'Created_By' =>  Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'Customer_No ' . $customer['Customer_No'],
                'New_Value' => 'Amount ' . number_format($params['Amount'], 2, '.', ""),
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], "Payment Created SuccessFully Waiting For Admin Approval..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get Customer Payment List For admin (Approve & pending)
    public function GetPaymentlist()
    {
        try {
            $isfound = true;
            $divisionlist = SessionHelper::GetDivisionaccess();
            $custpaylist = $this->paymentRepo->GetCustomerPaymentList($divisionlist, $isfound);
            if ($custpaylist === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            for ($i = 0; $i < count($custpaylist); $i++) {
                if ($custpaylist[$i]['Ref_No'] == 'null') {
                    $custpaylist[$i]['Ref_No'] = '-';
                }
                if ($custpaylist[$i]['Flag'] == 0) {
                    $custpaylist[$i]['Flag'] = 'Pending';
                    $custpaylist[$i]['stclass'] = 'bg-danger';
                } else {
                    $custpaylist[$i]['Flag'] = 'Approved';
                    $custpaylist[$i]['stclass'] = 'bg-success';
                }
            }
            return response()->json($this->GenerateResponse(200, $custpaylist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Update Pay Status (Old Working)
    public function UpdatePayStatus($id)
    {
        //Method_Type = 1 Cash, 2 = UPI/Online
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
            $paylist = $this->paymentRepo->Search($id, $isfound);
            $user = Auth::guard('admin')->user();
            $username = $user->Name;
            $current_date = date('Y-m-d H:i:s');
            if (!$isfound) {
                return response($this->GenerateResponse(400, [], "Error In Found Payment..."), 400);
            }
            $data = [
                'Flag' => 1,    //Flag  1  is indicate payment accept by admin
                'Modified_By' => Auth::guard('admin')->user()->Login_Id,
                'Modified_Date' => $Zambiadatetime,
            ];
            $paylistUpdate = $this->paymentRepo->Update($id, $data, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception Update Payment");
            }
            $customer = $this->customerRepo->Search($paylist['Custid'], $isfound);
            if (!$customer) {
                return response($this->GenerateResponse(400, [], "Error In Find Customer..."), 400);
            }
            $cust_ledger = [
                'Custid' => $paylist['Custid'],
                'EntryType' => 'Credit',                   // Debit  0 and Credit 1
                'DateTime' =>  $Zambiadatetime,
                'Ref_No' => ($paylist['Ref_No'] == 'null') ? null : $paylist['Ref_No'],
                'Opening_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'], //We should Add amount to customer amount
                'Closing_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'] + $paylist['Amount'],
                'Amount' => $paylist['Amount'],
                'Extra1' => $customer['Customer_Amount'] + $paylist['Amount'], //Store customer_amount Value in this field
                'Create_By' => Auth::guard('admin')->user()->Login_Id,
                'Create_Date' => date('Y-m-d H:i:s'),
            ];
            $cust_ledger = $this->customerledgerRepo->Save($cust_ledger, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(400, [], "Error In Save CustomerLedger..."), 400);
            }
            $customerup = ['Customer_Amount' => $customer['Customer_Amount'] + $paylist['Amount']]; //We should Add amount to customer amount;
            $customerup = $this->customerRepo->Update($customer['id'], $customerup, $issaved);
            if (!$issaved) {
                return response($this->GenerateResponse(400, [], "Error In Update Customer..."), 400);
            }
            $auditarray = [
                'Module' =>  'Payment Approve',
                'Operation' => 'Update',
                'Created_By' => $username,
                'Created_Date' => $current_date,
                'Old_Value' => 'Customer_No ' . $customer['Customer_No'],
                'New_Value' => 'Amount ' . $paylist['Amount'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], "Payment Status Updated SuccessFully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Update Pay Status
    // public function UpdatePayStatus($id)
    // {

    //     //Method_Type = 1 Cash, 2 = UPI/Online
    //     try {
    //         DB::beginTransaction();
    //         $isfound = true;
    //         $issaved = true;
    //         $isreturn = true;
    //         $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
    //         $paylist = $this->paymentRepo->Search($id, $isfound);
    //         $user = Auth::guard('admin')->user();
    //         $username = $user->Name;
    //         $current_date = date('Y-m-d H:i:s');
    //         if (!$isfound) {
    //             return response($this->GenerateResponse(400, [], "Error In Found Payment..."), 400);
    //         }
    //         $data = [
    //             'Flag' => 1,    //Flag  1  is indicate payment accept by admin
    //             'Modified_By' => Auth::guard('admin')->user()->Login_Id,
    //             'Modified_Date' => $Zambiadatetime
    //         ];
    //         $paylistUpdate = $this->paymentRepo->Update($id, $data, $issaved, $isreturn);
    //         if (!$issaved) {
    //             throw new Exception("Model Exception : " . __METHOD__ . " exception Update Payment");
    //         }
    //         $customer = $this->customerRepo->Search($paylist['Custid'], $isfound);
    //         if (!$customer) {
    //             return response($this->GenerateResponse(400, [], "Error In Find Customer..."), 400);
    //         }
    //         // ****************************************************************************************************
    //         // Calculate payment using exchange rate of currency 
    //         // Rule of calculation:=
    //         // 1) if  currency is usd and payment method usd same as store
    //         // 2) if custemer payment in zmw and customer currency usd devide by usd exchange
    //         // 3) if customer payment in usd and customer currency zmw so multiply by exchange rate

    //         $FinalAmount = $paylist['Amount']; //if no condition is match then set default value
    //         // check customer currency(Customer_Details) and check payment currency(params)
    //         // if ($paylist['Data1'] != null && $paylist['Data2'] != null) {
    //         //     //Data1 = Payment_Currency
    //         //     //Data2 = Customer_Currnecy
    //         //     //Find Currency Rate
    //         //     $CurrencyRatelist = $this->paraConfigRepo->FindExchangeCurrencyList($isfound);
    //         //     if (count($CurrencyRatelist) > 0) {
    //         //         //matchcurrency
    //         //         $Payment_Currency   = $paylist['Data1'];     // e.g. "ZMW"
    //         //         $Customer_Currency  = $paylist['Data2'];     // e.g. "USD"
    //         //         $Amount             = $paylist['Amount'];
    //         //         $FinalAmount        = 0;                     // Default

    //         //         // Get the exchange rate for USD (assuming it's base)
    //         //         $rate = null;
    //         //         foreach ($CurrencyRatelist as $entry) {
    //         //             if ($entry['Para_Text'] === $Payment_Currency) {
    //         //                 $rate = $entry['Para_Value']; // e.g., 25 ZMW = 1 USD
    //         //                 break;
    //         //             }
    //         //         }
    //         //         if ($rate != null) {
    //         //             if ($Payment_Currency === $Customer_Currency) {
    //         //                 $FinalAmount = $Amount;
    //         //             } elseif ($Payment_Currency === 'ZMW' && $Customer_Currency === 'USD') {
    //         //                 // ZMW paid, customer expects USD → divide by rate
    //         //                 $FinalAmount = ($rate > 0) ? $Amount / $rate : 0;
    //         //             } elseif ($Payment_Currency === 'USD' && $Customer_Currency === 'ZMW') {
    //         //                 // USD paid, customer expects ZMW → multiply by rate
    //         //                 $FinalAmount = $Amount * $rate;
    //         //             } else {
    //         //                 // Other cases (e.g., RWF or MZN etc.)
    //         //                 // Optionally add logic here
    //         //                 $FinalAmount = $Amount;
    //         //             }
    //         //         } else {
    //         //             return response($this->GenerateResponse(400, [], "Exchange Rate is not found, Please Contact to Admin..."), 400);
    //         //         }
    //         //     }
    //         // }
    //         // if ($FinalAmount == 0) {
    //         //     return response($this->GenerateResponse(400, [], "Error In Exchange Rate ..."), 400);
    //         // }
    //         // ****************************************************************************************************

    //         $cust_ledger = [
    //             'Custid' => $paylist['Custid'],
    //             'EntryType' => 'Credit',                   // Debit  0 and Credit 1
    //             'DateTime' =>  $Zambiadatetime,
    //             'Ref_No' => ($paylist['Ref_No'] == 'null') ? null : $paylist['Ref_No'],
    //             'Opening_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'], //We should Add amount to customer amount
    //             'Closing_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'] + $FinalAmount,
    //             'Amount' => $FinalAmount,
    //             'Extra1' => $customer['Customer_Amount'] + $FinalAmount, //Store customer_amount Value in this field
    //             'Create_By' => Auth::guard('admin')->user()->Login_Id,
    //             'Create_Date' => date('Y-m-d H:i:s'),
    //         ];
    //         $cust_ledger = $this->customerledgerRepo->Save($cust_ledger, $issaved, $isreturn);
    //         if (!$issaved) {
    //             return response($this->GenerateResponse(400, [], "Error In Save CustomerLedger..."), 400);
    //         }
    //         $customerup = ['Customer_Amount' => $customer['Customer_Amount'] + $paylist['Amount']]; //We should Add amount to customer amount;
    //         $customerup = $this->customerRepo->Update($customer['id'], $customerup, $issaved);
    //         if (!$issaved) {
    //             return response($this->GenerateResponse(400, [], "Error In Update Customer..."), 400);
    //         }
    //         $auditarray = [
    //             'Module' =>  'Payment Approve',
    //             'Operation' => 'Update',
    //             'Created_By' => $username,
    //             'Created_Date' => $current_date,
    //             'Old_Value' => 'Customer_No ' . $customer['Customer_No'],
    //             'New_Value' => 'Amount ' . $paylist['Amount'],
    //         ];
    //         $isreturn = true;
    //         $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
    //         DB::commit();
    //         return response()->json($this->GenerateResponse(200, [], "Payment Status Updated SuccessFully..."), 200);
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         $this->StoreException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    //For customer and admin also
    public function Paymentlist()
    {
        try {
            $isfound = true;
            $user = Auth::guard('admin')->user();
            $divisionlist = SessionHelper::GetDivisionaccess();
            if ($user->Role_Id === 1 || $user->Role_Id === 2) {
                $custpaylist = $this->paymentRepo->GetPaymentList($divisionlist, $isfound);
            } else {
                $cusid = $user['Custid'];
                $custpaylist = $this->paymentRepo->GetPaymentListbyCustId($cusid, $isfound);
            }
            if ($custpaylist === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            for ($i = 0; $i < count($custpaylist); $i++) {
                $custpaylist[$i]['Role_Id'] = $user['Role_Id'];
                if ($custpaylist[$i]['Ref_No'] == 'null') {
                    $custpaylist[$i]['Ref_No'] = '-';
                }
                if ($custpaylist[$i]['Flag'] == 0) {
                    $custpaylist[$i]['Flag'] = 'Pending';
                    $custpaylist[$i]['stclass'] = 'bg-danger';
                } else {
                    $custpaylist[$i]['Flag'] = 'Approved';
                    $custpaylist[$i]['stclass'] = 'bg-success';
                }
            }
            return response()->json($this->GenerateResponse(200, $custpaylist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    public function destroypaymentapprove($id)
    {
        try {
            $isreturn = true;
            $issaved = true;

            $deleted = $this->paymentRepo->DeletePayment($id); // Assumes soft/hard delete based on repo logic

            if ($deleted) {
                $auditarray = [
                    'Module' => "Customer Payment",
                    'Operation' => "Payment Deleted",
                    'Old_Value' => 'CustPayId_' . $id,
                    'New_Value' => 'Deleted',
                    'Created_By' => Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s')
                ];
                $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);

                return response()->json($this->GenerateResponse(200, [], "Customer payment deleted successfully"), 200);
            } else {
                return response()->json($this->GenerateResponse(404, [], "Customer payment not found"), 404);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            return response()->json($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }
}
