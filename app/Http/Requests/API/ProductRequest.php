<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use App\Tools\OtherTrait;

class ProductRequest extends FormRequest
{
    use OtherTrait;
    /**
     * Determine if the user is authorized to make this request.
     *
     * 
     */
    // public function authorize()
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            '*.Product_No' => 'required|integer',
            '*.Product_Name' => 'required',
            '*.Product_SAP_Code' => 'required',
            '*.Product_Type' => 'required',
            '*.Product_Unit' => 'required',
            '*.Reorder_Level' => 'required|numeric',
            '*.Product_Color' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Product_No.required' => 'Product No is Required',
            '*.Product_No.integer' => 'Product No should be integer',
            '*.Product_Name.required' => 'Product Name is Required',
            '*.Product_SAP_Code.required' => 'Product SAP Code is Required',
            '*.Product_Type.required' => 'Product Type is Required',
            '*.Product_Unit.required' => 'Product Unit is Required',
            '*.Reorder_Level.required' => 'Reorder Level is Required',
            '*.Reorder_Level.numeric' => 'Reorder Level value should be numeric',
            '*.Product_Color.required' => 'Product Color is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
