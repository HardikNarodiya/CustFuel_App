<?php

namespace App\Jobs;

use App\Helper\CommonHelper;
use App\Helper\DateTimeHelper;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PriceScheduleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    use OtherTrait;
    private $priceChangeRepo;
    private $productListRepo;
    private $customerRepo;
    private $auditTrailsRepo;

    protected $issuccess = true;
    protected $isfound = true;
    // public function __construct()
    // {
    //     //
    // }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(
        PriceChangeInterface $priceChangeInterface,
        ProductListInterface $productListInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = true;
            $this->productListRepo = $productListInterface;
            $this->priceChangeRepo = $priceChangeInterface;
            $this->customerRepo = $customerDetailsInterface;
            $this->auditTrailsRepo = $auditTrailsInterface;


            $Date = DateTimeHelper::ZambiaDateTime();
            $ZambiaDate = date('Y-m-d H:i:00', strtotime($Date));
            // $ZambiaDate = '2025-01-06 11:38:00';

            $pricelist = $this->priceChangeRepo->GetSchedulePrice($ZambiaDate, $this->isfound);
            if (count($pricelist) > 0 && $this->isfound) {
                $pricelist = json_decode(json_encode($pricelist), true);
                foreach ($pricelist as $key => $val) {
                    //Varify Both dates
                    if ($ZambiaDate == $val['Date_Time']) {
                        $FindProduct = ['Sid' => $val['Sid'], 'Product_No' => $val['Product_No']];
                        $SiteProduct = $this->productListRepo->FindFirstByArgument($FindProduct, $isfound);
                        if ($SiteProduct != null) {
                            $id = $SiteProduct['id'];
                            //This Helper is used to get Ro is in manual mode or not
                            $RoIsManual = CommonHelper::RoIsManual($SiteProduct['Sid']);
                            if ($RoIsManual === 0) {
                                //if Ro is in Auto mode then we not allow to update Pump price 
                                $updatelist = ['Erp_Price' => $val['Erp_Price']];
                            } else {
                                //if Ro is in Manual mode then we are allow to update Pump price with ERP Price if Exist... 
                                $updatelist = ['Price' => $val['New_Price'], 'Erp_Price' => $val['Erp_Price']];
                            }
                            // $updatelist = ['Price' => $val['New_Price'], 'Erp_Price' => $val['Erp_Price']];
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
                                                    $params = [
                                                        'Discount_Jsonb_All' => $updatedDiscountJsonb,
                                                        'Modified_By' => 'PriceSchedule',
                                                        'Modified_Date' => date('Y-m-d')
                                                    ];
                                                    $updcustomer = $this->customerRepo->Update($customer['id'], $params, $issaved, $isreturn = false);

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

                            // update in pricechange table && audittrails
                            if ($SiteProduct != null && $issaved) {
                                $RowId = $val['id'];
                                $params = [
                                    'Sid' => $val['Sid'],
                                    'Status' => 1, // For Applied price
                                    'Modified_By' =>  'PriceSchedule',
                                ];
                                $Approvepricelist = $this->priceChangeRepo->Update($RowId, $params, $issaved);
                                if (!$issaved) {
                                    throw new Exception("Model Exception : " . __METHOD__ . " exception for Update Status Price data : ");
                                }

                                $auditarray = [
                                    'Sid' =>  $val['Sid'],
                                    'Site_Id' => $val['Site_Id'],
                                    'Module' =>  'Price Schedule',
                                    'Operation' => 'Update',
                                    'Created_By' => 'PriceScheduleCron',
                                    'Created_Date' => date('Y-m-d H:i:s'),
				    'Old_Value' => $SiteProduct['Product_Name'] . ' Old_Price ' . $val['Old_Price'],
                                    'New_Value' => 'New_Price ' . $val['New_Price']
                                ];
                                $isreturn = true;
                                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                if (count($auditrails) == 0 && !$issaved) {
                                    return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
                                }
                                echo $Date . "Price Schedule Updated..";
                            }
                        }
                    } else {
                        echo $Date . " No Schedule Price Date Match..";
                        // Log::alert($pricelist);
                    }
                }
            } else {
                echo $ZambiaDate . " No Schedule Price Found";
                // Log::alert($pricelist);
            }

            //Find Match Date records from DB(PriceChange)
            // Log::alert($pricelist);
        } catch (Exception $ex) {
            Log::alert($ex);
            $ex->getMessage();
        }
    }
}
