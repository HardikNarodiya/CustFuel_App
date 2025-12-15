<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PriceRequest extends FormRequest
{
    use OtherTrait;
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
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
            '*.Date_Time' => 'required',
            '*.Product_No' => 'required|integer',
            '*.Product_SAP_Code' => 'required',
            '*.New_Price' => 'required|numeric',
            '*.Old_Price' => 'required|numeric',
            '*.Status' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Date_Time.required' => 'Date Time is Required',
            '*.Product_No.required' => 'Product_No is Required',
            '*.Product_No.integer' => 'Product No should be integer',
            '*.Product_SAP_Code.required' => 'Product SAP Code is Required',
            '*.New_Price.required' => 'New Price is Required',
            '*.New_Price.numeric' => 'New Price should be numeric',
            '*.Old_Price.required' => 'Old Price is Required',
            '*.Old_Price.numeric' => 'Old Price should be numeric',
            '*.Status.required' => 'Status is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
