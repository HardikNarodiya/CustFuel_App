<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\ProductRequest;
use App\ORM_Model\ProductDetail\Methods\ProductDetailInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use PDO;

class ProductConfigController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $productListRepo;
    private $siteListRepo;
    private $productDetailRepo;
    public function __construct(
        ProductListInterface $productListInterface,
        SiteListInterface $siteListInterface,
        ProductDetailInterface $productDetailInterface
    ) {
        $this->productListRepo = $productListInterface;
        $this->siteListRepo = $siteListInterface;
        $this->productDetailRepo = $productDetailInterface;
    }
    /**
     * Store Product Detail
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-product/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeROProduct", 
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
     *                      title="Product",
     *                      type="object",
     *                      @OA\Property(property="Product_No", type="integer", example=1),
     *                      @OA\Property(property="Product_Name", type="string", example="HSD"),
     *                      @OA\Property(property="Product_SAP_Code", type="string", example="1683000"),
     *                      @OA\Property(property="Product_Type", type="string", example="Fuel"),
     *                      @OA\Property(property="Product_Unit", type="string", example="Ltr"),
     *                      @OA\Property(property="Price", type="integer", example="12.00"),
     *                      @OA\Property(property="Reorder_Level", type="integer", example=100),
     *                      @OA\Property(property="Product_Color", type="string", example="#FF0000"),
     *                  ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="success",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Success")
     *          )
     *      ),
     *      @OA\Response(
     *          response=400,
     *          description="invalid",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Fail"),
     *          )
     *      )
     * )
     */

    function storeproduct(ProductRequest $request, $rocode)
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
                    $finddata = [
                        'Sid' => $site['id'],
                        'Product_No' => $data['Product_No']
                    ];
                    $product = $this->productListRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Product No ' . $data['Product_No'] . ' find failed';
                        break;
                    } elseif (count($product) > 0 && $isfound) {
                        // update product
                        $update = $this->productListRepo->Update($product['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for product id : " . $product['id'] . " Product update failed";
                            break;
                        }
                        $message = "Product Updated Successfully";
                    } else {
                        //save product
                        $save = $this->productListRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception  saving product";
                            break;
                        }
                        $message = "Product Saved Successfully";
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
     * Get Product Detail
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-product/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "getROProduct",
     *     @OA\Parameter(
     *         in="path",
     *         name="rocode",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         in="query",
     *         name="productno",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),	
     *     @OA\Response(
     *         response=200,
     *         description="success",
     *         @OA\JsonContent(
     *               type="array",
     *                  @OA\Items(
     *                  title="Product",
     *                  type="object",
     *                  @OA\Property(property="Product_No", type="integer", example=1),
     *                  @OA\Property(property="Product_Name", type="string", example="HSD"),
     *                  @OA\Property(property="Product_SAP_Code", type="string", example="1683000"),
     *                  @OA\Property(property="Product_Type", type="string", example="Fuel"),
     *                  @OA\Property(property="Product_Unit", type="string", example="Ltr"),
     *                  @OA\Property(property="Price", type="integer", example="70.00"),
     *                  @OA\Property(property="Reorder_Level", type="integer", example=100),
     *                  @OA\Property(property="Product_Color", type="string", example="#FF0000")	 
     *              ),
     *         )
     *     )
     * )
     */

    function getproduct($rocode, Request $request)
    {
        try {
            $isfound = true;
            // $rocode = $request->input('rocode');
            $productno = $request->input('productno');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } else {
                $data['Sid'] = $site['id'];
                if ($productno) {
                    $data['Product_No'] = $productno;
                    $product = $this->productListRepo->FindByArgument($data, $isfound);
                    if (count($product) == 0 && !$isfound) {
                        return response($this->GenerateResponse(442, [], 'Invalid Product No or Product not found'), 442);
                    }
                } else {
                    $product = $this->productListRepo->FindByArgument($data, $isfound);
                    if (count($product) == 0 && !$isfound) {
                        return response($this->GenerateResponse(442, [], 'Invalid Product No or Product not found'), 442);
                    }
                }
                // $product = json_encode($product, JSON_NUMERIC_CHECK);
                return response($this->GenerateResponse(200, $product, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
