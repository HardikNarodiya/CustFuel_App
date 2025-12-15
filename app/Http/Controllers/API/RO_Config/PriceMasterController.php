<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\PriceRequest;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\ProductDetail\Methods\ProductDetailInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class PriceMasterController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $priceChangeRepo;
    private $productDetailRepo;
    private $auditTrailsRepo;
    private $customerRepo;
    private $productListRepo;
    public function __construct(
        PriceChangeInterface $priceChangeInterface,
        SiteListInterface $siteListInterface,
        ProductDetailInterface $productDetailInterface,
        AuditTrailsInterface $auditTrailsInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        ProductListInterface $productListInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->priceChangeRepo = $priceChangeInterface;
        $this->productDetailRepo = $productDetailInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->productListRepo = $productListInterface;
    }

    /**
     * Store Price Master Detail
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-price/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeROPrice",
     *     @OA\Parameter(
     *         in="path",
     *         name="rocode",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                type="array",
     *                  @OA\Items(
     *                      title="Price",
     *                      type="object",
     *                      @OA\Property(property="Date_Time", type="string", example="2022-02-22 12:27:20"),
     *                      @OA\Property(property="Product_No", type="number", example="1"),
     *                      @OA\Property(property="Product_SAP_Code", type="string", example="1683000"),
     *                      @OA\Property(property="New_Price", type="number", example="96.03"),
     *                      @OA\Property(property="Old_Price", type="number", example="94.52"),
     *                      @OA\Property(property="Status", type="string", example="Applied"),
     *                      @OA\Property(property="Create_By", type="string", example="Admin"),
     *                      @OA\Property(property="Create_Date", type="string", example="2022-02-22 12:27:20")
     *                  ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="200"),
     *              @OA\Property(property="message", type="string", example="Success")
     *          )
     *      ),
     *      @OA\Response(
     *          response=400,
     *          description="Invalid Request",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="400"),
     *              @OA\Property(property="message", type="string", example="Fail")
     *          )
     *      )
     * )
     */

    function storeprice(PriceRequest $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                for ($i = 0; $i < count($params); $i++) {
                    $code = 200;
                    $data = $params[$i];
                    $data['Sid'] = $site['id'];
                    $data['Site_Id'] = $rocode;
                    $finddata = ['Product_SAP_Code' => $data['Product_SAP_Code']];
                    $productDetail = $this->productDetailRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'storeprice: Product_SAP_Code ' . $data['Product_SAP_Code'] . ' find failed';
                        break;
                    } elseif (count($productDetail) == 0 && $isfound) {
                        $code = 400;
                        $message = 'storeprice: Product SAP Code ' . $data['Product_SAP_Code'] . ' Product SAP Code Missing';
                        break;
                    }
                    $data['Global_Id'] = $productDetail['id'];
                    $finddata = [
                        'Sid' => $site['id'],
                        'Product_No' => $data['Product_No'],
                        'Global_Id' => $data['Global_Id']
                    ];
                    $result = $this->priceChangeRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Product No ' . $data['Product_No'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Price
                        $update = $this->priceChangeRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Product No : " .  $data['Product_No'] . " Product update failed";
                            break;
                        }
                        $message = "Price Updated Successfully";
                    } else {
                        //save Price
                        $save = $this->priceChangeRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Price";
                            break;
                        }
                        $message = "Price Saved Successfully";
                    }
                }
                if ($code == 200) {
                    return response($this->GenerateResponse(200, [], $message), 200);
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    /**
     * Get Price Master
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-price-detail/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "getROPrice",
     *     @OA\Parameter(
     *         in="path",
     *         name="rocode",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *               type="array",
     *                  @OA\Items(
     *                      title="Price",
     *                      type="object",
     *                      @OA\Property(property="Date_Time", type="string", example="2022-02-22 12:27:20"),
     *                      @OA\Property(property="Product_No", type="number", example="1"),
     *                      @OA\Property(property="Product_SAP_Code", type="string", example="1683000"),
     *                      @OA\Property(property="New_Price", type="number", example="96.03"),
     *                      @OA\Property(property="Old_Price", type="number", example="94.52"),
     *                      @OA\Property(property="Status", type="string", example="Applied"),
     *                      @OA\Property(property="Create_By", type="string", example="Admin"),
     *                      @OA\Property(property="Create_Date", type="string", example="2022-02-22 12:27:20")
     *                  ),
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Not found",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="404"),
     *              @OA\Property(property="message", type="string", example="Not found")
     *          )
     *      )
     * )
     */

    function getprice($rocode)
    {
        try {
            // // Redis example -
            // $visits = Redis::incr('visits');
            // return $visits;

            $isfound = true;
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $data['Sid'] = $site['id'];
                $result = $this->priceChangeRepo->FindByArgument($data, $isfound);
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, [], 'Invalid Price or Price not found'), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //  Price Update....... (Working)(TESTED)(04022025)(Gaurav)
    function fetchprice($rocode)
    {
        try {
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            if (!$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } elseif (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } else {
                $code = 200;
                $datetime = date('Y-m-d H:i:s', strtotime('-2 days'));
                $price = $this->priceChangeRepo->FetchPriceForRO($site['id'], $datetime, $this->issuccess);
                if (!$this->issuccess) {
                    $code = 500;
                    $message = 'Unable To Fetch Price';
                } else {
                    if (count($price) == 0) {
                        $code = 400;
                        $message = 'No New Price Available';
                    } else {
                        $response = [];
                        for ($i = 0; $i < count($price); $i++) {
                            $price = json_decode(json_encode($price), true);
                            $temparray = [
                                'id' => $price[$i]['id'],
                                'Product_No' => $price[$i]['Product_No'],
                                'New_Price' => floatval($price[$i]['New_Price']),
                                'Status' => 0, //set default 0 status to send FCC (because we don't konw Fcc side 3 status is set for what)(04022025)
                                'Date_Time' => $price[$i]['Date_Time'],
                                'Create_Date' => $price[$i]['Create_Date'],
                            ];
                            //This is for Only KP16 Site Because (Fcc side Product 1 = Prtrol & Product 2 = Diesel) so, We alter product no and send(Gaurav(05052025))
                            if ($site['Site_Id'] == 'KP16') {
                                $temparray['Product_No'] = ($price[$i]['Product_No'] == 1) ? 2 : 1;
                            }
                            $response[] = $temparray;
                        }
                    }
                }
                if ($code == 200) {
                    return response($this->GenerateResponse(200, $response, '', true), 200);
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $ex) {
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // //Update Price (Working)(TESTED)(04022025)(Gaurav) (Old Working & Tested)
    // public function updateprice(Request $request, $rocode)
    // {
    //     try {
    //         $isfound = true;
    //         $isreturn = true;
    //         $issaved = true;
    //         $params = $request->except('_method', '_token');
    //         $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
    //         $message = '';
    //         if (count($site) == 0 && $this->issuccess) {
    //             return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
    //         } elseif (count($site) == 0 && !$this->issuccess) {
    //             return response($this->GenerateResponse(500), 500);
    //         } else {
    //             //status 0 = pending, 1 applied, 2 uploaded(Fcc received)
    //             for ($i = 0; $i < count($params); $i++) {
    //                 $code = 200;
    //                 $price = $params[$i];
    //                 $getprice = $this->priceChangeRepo->Search($price['id'], $isfound);
    //                 if (!$isfound) {
    //                     $code = 442;
    //                     $message = "Model Exception : order get/fetch price exception";
    //                 }
    //                 $id = $getprice['id'];
    //                 if ($price['Status'] == 2) {  //Update Ack price
    //                     $data = [
    //                         'Sid' => $getprice['Sid'],
    //                         'Status' => 2                 //status 0 = pending, 1 applied, 2 uploaded(Fcc received)
    //                     ];
    //                     $updsync = $this->priceChangeRepo->Update($id, $data, $issaved, $isreturn);
    //                     if (!$issaved) {
    //                         $code = 442;
    //                         $message = "Model Exception :  price(ack) update exception";
    //                     }
    //                     //add in audit trails table
    //                     $auditarray = [
    //                         'Sid' =>  $getprice['Sid'],
    //                         'Site_Id' => $getprice['Site_Id'],
    //                         'Module' =>  'Price ACK',
    //                         'Operation' => 'Save',
    //                         'Created_By' => 'Relcon_API',
    //                         'Created_Date' => date('Y-m-d H:i:s'),
    //                         'Old_Value' => 'RowId_' . $id,
    //                         'New_Value' => "ProductNo " . $getprice['Product_No'] . ' ' . 'New_Price ' . $getprice['New_Price']
    //                     ];
    //                     $isreturn = true;
    //                     $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
    //                     if (count($auditrails) == 0 && !$issaved) {
    //                         return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
    //                     }
    //                 } elseif ($price['Status'] == 1) {    //Applied price
    //                     $data['Sid'] = $site['id'];
    //                     $data['Site_Id'] = $rocode;
    //                     $data['Status'] = 1;      //status 0 = pending, 1 applied, 2 uploaded(Fcc received)
    //                     $d['Sid'] = $site['id'];
    //                     $d['Product_No'] = $getprice['Product_No'];


    //                     if (array_key_exists('Date_Time', $getprice)) {
    //                         $getprice['Date_Time'] = date('Y-m-d H:i:s', strtotime($getprice['Date_Time']));
    //                     }
    //                     $price = $this->priceChangeRepo->FindPriceChangeById($data['Sid'],  $getprice['Product_No'], $getprice['Date_Time'], $this->issuccess);
    //                     if (!$this->issuccess) {
    //                         $code = 500;
    //                         $message = 'Product No ' . $data['Product_Id'] . 'Product Find Failed';
    //                         break;
    //                     } else {
    //                         //update price details
    //                         if (count($price) == 0) {

    //                             //logic to apply price from ro
    //                             $savePrice = $this->priceChangeRepo->Save($data, $issaved);

    //                             if (!$savePrice) {
    //                                 $code = 501;
    //                                 $message = 'Product No ' . $data['Product_Id'] . ' Product Save Failed';
    //                                 break;
    //                             }
    //                         } else {
    //                             //status 0 pending, 1 applied, 2 uploaded(Fcc received)
    //                             // Note:- ERP Price Of Zambia country will be update on approve button event
    //                             $oldprice['Price'] = $price['New_Price'];
    //                             $id = $price['id'];
    //                             $updatePrice = $this->priceChangeRepo->Update($id, $data, $issaved);
    //                             $product = $this->productListRepo->FindByArgument($d, $isfound);
    //                             $pid = $product[0]['id'];
    //                             $prolistupdate = $this->productListRepo->Update($pid, $oldprice, $issaved);

    //                             if (!$updatePrice || !$prolistupdate) {
    //                                 $code = 501;
    //                                 $message = 'Product No ' . $data['Product_Id'] . ' Product Update Failed';
    //                                 break;
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //             if ($code == 200) {
    //                 $message = "Price Ack Updated Successfully";
    //                 return response($this->GenerateResponse(200, [], $message), 200);
    //             } else {
    //                 return response($this->GenerateResponse($code, [], $message), $code);
    //             }
    //         }
    //     } catch (Exception $e) {
    //         $this->WriteGeneralException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    //Update Price (New Modification)(22052025)(Gaurav) (New Modification)
    public function updateprice(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //status 0 = pending, 1 applied, 2 uploaded(Fcc received)
                for ($i = 0; $i < count($params); $i++) {
                    $code = 200;
                    $price = $params[$i];
                    $getprice = $this->priceChangeRepo->Search($price['id'], $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = "Model Exception : order get/fetch price exception";
                    }
                    $id = $getprice['id'];
                    if ($price['Status'] == 2) {  //Update Ack price
                        $data = [
                            'Sid' => $getprice['Sid'],
                            'Status' => 2                 //status 0 = pending, 1 applied, 2 uploaded(Fcc received)
                        ];
                        $updsync = $this->priceChangeRepo->Update($id, $data, $issaved, $isreturn);
                        if (!$issaved) {
                            $code = 442;
                            $message = "Model Exception :  price(ack) update exception";
                        }
                        //add in audit trails table
                        $auditarray = [
                            'Sid' =>  $getprice['Sid'],
                            'Site_Id' => $getprice['Site_Id'],
                            'Module' =>  'Price ACK',
                            'Operation' => 'Save',
                            'Created_By' => 'Relcon_API',
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'RowId_' . $id,
                            'New_Value' => "ProductNo " . $getprice['Product_No'] . ' ' . 'New_Price ' . $getprice['New_Price']
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        if (count($auditrails) == 0 && !$issaved) {
                            return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
                        }
                    } elseif ($price['Status'] == 1) {    //Applied price
                        $data['Sid'] = $site['id'];
                        $data['Site_Id'] = $rocode;
                        $data['Status'] = 1;      //status 0 = pending, 1 applied, 2 uploaded(Fcc received)
                        $d['Sid'] = $site['id'];
                        $d['Product_No'] = $getprice['Product_No'];


                        if (array_key_exists('Date_Time', $getprice)) {
                            $getprice['Date_Time'] = date('Y-m-d H:i:s', strtotime($getprice['Date_Time']));
                        }
                        $pricerow = $this->priceChangeRepo->FindPriceChangeById($data['Sid'],  $getprice['Product_No'], $getprice['Date_Time'], $this->issuccess);
                        if (!$this->issuccess) {
                            $code = 500;
                            $message = 'Product No ' . $data['Product_Id'] . 'Product Find Failed';
                            break;
                        } else {
                            //update price details
                            if (count($pricerow) == 0) {

                                //logic to apply price from ro
                                $savePrice = $this->priceChangeRepo->Save($data, $issaved);

                                if (!$savePrice) {
                                    $code = 501;
                                    $message = 'Product No ' . $data['Product_Id'] . ' Product Save Failed';
                                    break;
                                }
                            } else {
                                //status 0 pending, 1 applied, 2 uploaded(Fcc received)
                                // Note:- ERP Price Of Zambia country will be update on approve button event
                                $oldprice['Price'] = $pricerow['New_Price'];
                                $id = $pricerow['id'];
                                $updatePrice = $this->priceChangeRepo->Update($id, $data, $issaved);
                                $product = $this->productListRepo->FindByArgument($d, $isfound);
                                $pid = $product[0]['id'];
                                $prolistupdate = $this->productListRepo->Update($pid, $oldprice, $issaved);

                                if (!$updatePrice || !$prolistupdate) {
                                    $code = 501;
                                    $message = 'Product No ' . $data['Product_Id'] . ' Product Update Failed';
                                    break;
                                }

                                // ***********************************************************************************************************************
                                //this function will be work if PriceType == 1 (Schedule) (22052025) (Because price will be update from price schedule For Connected sites)
                                // ============================================================================================================================
                                // condition work if user change price in Schedule mode
                                if ($pricerow['PriceType'] == 1) {
                                    //This Helper is used to get Ro is in manual mode or not
                                    $RoIsManual = CommonHelper::RoIsManual($pricerow['Sid']);
                                    if ($RoIsManual === 0) { //(22052025)(Gaurav) (Only For Connected Sites)
                                        //if Ro is in Auto Mode and it has ERP Price then update only "ERP Price" apply at Applied Price When Mode is Schedule
                                        $FindProduct = ['Sid' => $pricerow['Sid'], 'Product_No' => $pricerow['Product_No']];
                                        $SiteProduct = $this->productListRepo->FindFirstByArgument($FindProduct, $isfound);
                                        if ($SiteProduct != null) {
                                            $wantreturn  = true;
                                            $id = $SiteProduct['id'];
                                            $updatelist = ['Erp_Price' => $pricerow['Erp_Price']]; //only update ERP Price At Applied Price When Mode is Schedule
                                            $SiteProduct = $this->productListRepo->Update($id, $updatelist, $issaved, $wantreturn);

                                            if ($SiteProduct != null) {
                                                $finddata  = $SiteProduct['Sid'];
                                                //Price Approve get selected site all customer
                                                $CustomerData = $this->customerRepo->FindAllSite($finddata, $isfound);
                                                if (!empty($CustomerData)) {
                                                    foreach ($CustomerData as $customer) {
                                                        if (!empty($customer['Discount_Jsonb'])) {
                                                            // Decode the Discount_Jsonb field
                                                            $discountJsonb = json_decode($customer['Discount_Jsonb'], true);

                                                            if (is_array($discountJsonb)) {
                                                                // Update the Cust_Price in the Discount_Jsonb field based on the Country
                                                                foreach ($discountJsonb as &$discount) {
                                                                    if ($discount['Product'] === $SiteProduct['Product_Name'] && $discount['Site_Id'] === $SiteProduct['Site_Id']) {
                                                                        $erpPrice = $SiteProduct['Erp_Price'];
                                                                        $price = $SiteProduct['Price'];
                                                                        $discountValue = $discount['Discount'];

                                                                        if ($customer['Country'] == 5) {
                                                                            $discount['Cust_Price'] = $erpPrice - $discountValue;
                                                                            if ($discount['Cust_Price'] < 0) {
                                                                                $discount['Cust_Price'] = $erpPrice;
                                                                            }
                                                                        } else {
                                                                            $discount['Cust_Price'] = $price - $discountValue;
                                                                            if ($discount['Cust_Price'] < 0) {
                                                                                $discount['Cust_Price'] = $price;
                                                                            }
                                                                        }
                                                                    }
                                                                }

                                                                // Encode the updated Discount_Jsonb field
                                                                $updatedDiscountJsonb = json_encode($discountJsonb);

                                                                if (is_string($updatedDiscountJsonb)) {
                                                                    // Update the Customer record with the new Discount_Jsonb
                                                                    $updatecustprice = [
                                                                        'Discount_Jsonb_All' => $updatedDiscountJsonb,
                                                                        'Modified_By' => 'Relcon_API',
                                                                        'Modified_Date' => date('Y-m-d')
                                                                    ];
                                                                    $updcustomer = $this->customerRepo->Update($customer['id'], $updatecustprice, $issaved, $isreturn = false);

                                                                    if (!$issaved) {
                                                                        throw new Exception("Failed to update Discount_Jsonb for Customer ID: {$customer['id']}");
                                                                    }
                                                                } else {
                                                                    throw new Exception("Failed to encode updated Discount_Jsonb field for Customer ID: {$customer['id']}");
                                                                }
                                                            } else {
                                                                throw new Exception("Failed to decode Discount_Jsonb field or invalid structure for Customer ID: {$customer['id']}");
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                                // ============================================================================================================================
                                //add in audit trails table
                                $auditarray = [
                                    'Sid' =>  $pricerow['Sid'],
                                    'Site_Id' => $pricerow['Site_Id'],
                                    'Module' =>  'Price Applied',
                                    'Operation' => 'Updated',
                                    'Created_By' => 'Relcon_API',
                                    'Created_Date' => date('Y-m-d H:i:s'),
                                    'Old_Value' => $pricerow['Product_No'] . '_' . 'Old_Price ' . $pricerow['Old_Price'],
                                    'New_Value' => $pricerow['Product_No'] . '_' . 'New_Price ' . $pricerow['New_Price']
                                ];
                                $isreturn = true;
                                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                if (count($auditrails) == 0 && !$issaved) {
                                    return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
                                }
                            }
                        }
                    }
                }
                if ($code == 200) {
                    $message = "Price Ack Updated Successfully";
                    return response($this->GenerateResponse(200, [], $message), 200);
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
