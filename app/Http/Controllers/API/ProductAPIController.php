<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\ORM_Model\CountryList\Country_List;
use App\ORM_Model\Fld_Product\ProductInterface;
use App\ORM_Model\ZoneList\Zone_List;
use Exception;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Redis;

class ProductAPIController extends Controller
{

    private $productRepository;
    public function __construct(
        ProductInterface $productInterface
    ) {
        $this->productRepository = $productInterface;
    }

    public function get()
    {
        $isfound = true;
        try {

            // // hasMany relation example get query with where condition
            // $co = Country_List::where('Country_Code', 'IND')->with(['zones' => function ($query) {
            //     $query->where('Zone_Code', 'like', '%West%');
            // }])->get()->toArray();

            // // belongsTo relation example get query with where condition
            // $zo = Zone_List::with(['country' => function ($query) {
            //     $query->where('Country_Name', 'INDIA');
            // }])->get()->toArray();

            $product = $this->productRepository->Select($isfound);
            if ($product === null && !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($product, 200);
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response()->json('Server Error : Try again later.', 500);
            }
        }
    }


    public function getprimary($id)
    {
        $isfound = true;
        try {
            // $user = Redis::get('user:profile:' . $id);
            $product = $this->productRepository->SearchOrFail($id, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response()->json($product, 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response()->json('Server Error : Try again later.', 500);
            }
        }
    }


    public function createproduct(Request $request)
    {
        $issaved = true;
        $wantreturn = false;
        try {
            $params = $request->except('_method', 'id');
            $params['json_str'] = json_encode($params['json_str']);
            $save = $this->productRepository->Save($params, $issaved, $wantreturn);
            if ($save === null && !$issaved || !$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception  saving product");
            } else {
                return response()->json("Product saved successfully", 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response()->json('Server Error : Try again later.', 500);
            }
        }
    }



    public function update(Request $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id');
            $update = $this->productRepository->Update($id, $params, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " product update failed");
            } else {
                return response()->json("Product updated successfully", 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response()->json('Server Error : Try again later.', 500);
            }
        }
    }


    public function delete($id)
    {
        $isfound = true;
        try {
            $removecount = 0;
            $delete = $this->productRepository->Remove($id, $isfound, $removecount);
            if (!$delete && !$isfound && $removecount === 0) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } elseif ($removecount == 0) {
                throw new Exception("General Exception : " . __METHOD__ . " exception for id : " . $id);
            }
            return response()->json("Product deleted successfully.", 200);
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response()->json('Server Error : Try again later.', 500);
            }
        }
    }
}
