<?php

namespace App\Http\Controllers\WEB;

use App\Helper\ZRASmartInvoiceAPIHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Smart_Invoice\Methods\SmartInvoiceInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SmartInvoiceController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $shiftEndManualRepo;
    private $transactionsRepo;
    private $productlistRepo;
    private $auditTrailsRepo;
    private $UsermasterRepo;
    private $smartinvoiceRepo;

    public function __construct(
        SiteListInterface $siteListInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        TransactionsInterface $transactionsInterface,
        ProductListInterface $productListInterface,
        AuditTrailsInterface $auditTrailsInterface,
        UserMasterInterface $userMasterInterface,
        SmartInvoiceInterface $smartInvoiceInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->productlistRepo = $productListInterface;
        $this->auditTrailsRepo =  $auditTrailsInterface;
        $this->UsermasterRepo = $userMasterInterface;
        $this->smartinvoiceRepo = $smartInvoiceInterface;
    }

    //Fetch Ro Details For Smart Invoice
    public function FetchRoDetails(Request $request)
    {
        try {
            $isfound = true;
            $ProductList = [];
            $AttendantList = [];
            $attendant = [];
            $params = $request->except('_method', '_token');
            $data = ['Site_Id' => $params['Site_Id']];
            $ProductList = $this->productlistRepo->FindByArgument($data, $isfound);
            if ($ProductList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $AttendantList = $this->UsermasterRepo->FindByArgument($data, $isfound);
            if ($AttendantList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['ProductList' => $ProductList, 'AttendantList' => $AttendantList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Save Smart invoice details (From ZRA Server using Request)(Gaurav(26072025))
    // public function SaveSmartinvoiceData(Request $request)
    // {
    //     try {
    //         $isfound = true;
    //         $params = $request->except('_method', '_token');

    //         return response()->json($this->GenerateResponse(200, [], '', true), 200);
    //     } catch (Exception $e) {
    //         $this->StoreException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    public function SaveSmartinvoiceData(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            $issaved = true;
            $isreturn = true;
            $VAT_RATE = 0.16;
            $taxAmt   = round($params['Amount'] * $VAT_RATE / (1 + $VAT_RATE), 3);
            $taxblAmt = round($params['Amount'] - $taxAmt, 3);


            $invoicepayload = [
                "tpin" => "1013128499",
                "bhfId" => "000",
                "orgInvcNo" => 0,
                "lastReqDt" => now()->format('YmdHis'),
                "cisInvcNo" => $params['Site_Id']['Site_Id'] . '-' . now()->format('YmdHis'),
                "custTpin" => $params['Cusmtpin'] ?? '',
                "cfmDt" => now()->format('YmdHis'),
                "salesDt" => now()->format('Ymd'),
                "taxblAmtA" => $taxblAmt,
                "taxAmtA" => $taxAmt,
                "totTaxblAmt" => $taxblAmt,
                "totTaxAmt" => $taxAmt,
                "totAmt" => $params['Amount'],
                "custNm" => "",
                "salesTyCd" => "N",
                "rcptTyCd" => "S",
                "pmtTyCd" => "01",
                "salesSttsCd" => "02",
                "totItemCnt" => 1,
                "taxRtA" => 16,
                "taxRtB" => 16,
                "taxRtRvat" => 16,
                "taxRtF" => 10,
                "taxRtIpl1" => 5,
                "taxRtTl" => 1.5,
                "taxRtEcm" => 5,
                "taxRtExeeg" => 3,
                "prchrAcptcYn" => "N",
                "remark" => "",
                "regrId" => "admin",
                "regrNm" => "admin",
                "modrId" => "admin",
                "modrNm" => "admin",
                "saleCtyCd" => "1",
                "currencyTyCd" => "ZMW",
                "exchangeRt" => "1",
                "destnCountryCd" => "",
                "dbtRsnCd" => "",
                "invcAdjustReason" => "",
                "stockRlsDt" => null,
                "cnclReqDt" => null,
                "cnclDt" => null,
                "rfdDt" => null,
                "rfdRsnCd" => null,
                "taxRtE" => 0,
                "taxRtIpl2" => 0,
                "taxRtTot" => 0,
                "taxblAmtB" => 0.0,
                "taxblAmtC" => 0.0,
                "taxblAmtC1" => 0.0,
                "taxblAmtC2" => 0.0,
                "taxblAmtC3" => 0.0,
                "taxblAmtD" => 0.0,
                "taxblAmtRvat" => 0.0,
                "taxblAmtE" => 0.0,
                "taxblAmtF" => 0.0,
                "taxblAmtIpl1" => 0.0,
                "taxblAmtIpl2" => 0.0,
                "taxblAmtTl" => 0.0,
                "taxblAmtEcm" => 0,
                "taxblAmtExeeg" => 0.0,
                "taxblAmtTot" => 0.0,
                "taxRtC1" => 0,
                "taxRtC2" => 0,
                "taxRtC3" => 0,
                "taxRtD" => 0,
                "tlAmt" => 0.0,
                "itemList" => [
                    [
                        "itemSeq" => 1,
                        "itemCd" => "20056",
                        "itemClsCd" => "50102518",
                        "itemNm" => $params['Product'],
                        "qty" => $params['Volume'],
                        "prc" => $params['Price'],
                        "splyAmt" => $params['Amount'],
                        "vatTaxblAmt" => $taxblAmt,
                        "vatAmt" => $taxAmt,
                        "totAmt" => $params['Amount'],
                        "bcd" => "",
                        "pkgUnitCd" => "BA",
                        "pkg" => 0.0,
                        "qtyUnitCd" => "BE",
                        "dcRt" => 0.0,
                        "dcAmt" => 0.0,
                        "isrccCd" => "",
                        "isrccNm" => "",
                        "isrcRt" => 0.0,
                        "isrcAmt" => 0.0,
                        "vatCatCd" => "A",
                        "exciseTxCatCd" => null,
                        "tlCatCd" => null,
                        "iplCatCd" => null,
                        "exciseTaxblAmt" => 0,
                        "tlTaxblAmt" => 0.0,
                        "iplTaxblAmt" => 0.0,
                        "iplAmt" => 0.0,
                        "tlAmt" => 0.0,
                        "exciseTxAmt" => 0
                    ]
                ]
            ];

            // Call Smart Invoice API
            // $response = Http::post("http://192.168.0.146:8080/VSDC/trnsSales/saveSales", $invoicepayload);  
            // Convert response to array
            // $responseData = $response->json();

            $responseData = ZRASmartInvoiceAPIHelper::GetSalesInvoice($invoicepayload);

            if ($responseData['resultCd'] == '000') {
                $savedata = [
                    "Sid" => $params['Site_Id']['Sid'],
                    "Site_Id" => $params['Site_Id']['Site_Id'],
                    "Transaction_Id" => $invoicepayload['cisInvcNo'],
                    "Cust_Tpin" => $params['Cusmtpin'],
                    "Invoice_no" => $invoicepayload['cisInvcNo'],
                    "Flag" => 0,
                    "Request_json" => json_encode($invoicepayload, JSON_UNESCAPED_UNICODE),
                    "Response_json" => json_encode($responseData['data'] ?? [], JSON_UNESCAPED_UNICODE),
                    "Create_By" => Auth::guard('admin')->user()->Name,
                    "Create_Date" => date('Y-m-d'),
                    "Data1" => $responseData['data']['qrCodeUrl'],
                ];
                $saveinovicedata = $this->smartinvoiceRepo->Save($savedata, $issaved, $isreturn);
            }
            // Return full response
            return response()->json([
                "resultCd" => $responseData['resultCd'],
                "resultMsg" => $responseData['resultMsg'],
                "resultDt"   => $responseData['resultDt'] ?? null,
                "data"       => $responseData['data'] ?? [],
                "saveinvoice" => $saveinovicedata ?? []
            ], 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
