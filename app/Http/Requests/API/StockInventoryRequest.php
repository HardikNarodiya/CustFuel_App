<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StockInventoryRequest extends FormRequest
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
            '*.Inventory_Id' => 'required',
            '*.Inventory_Date' => 'required',
            '*.Tank_No' => 'required|integer',
            '*.Volume' => 'required|numeric',
            '*.Height' => 'required|numeric',
            '*.Temperature' => 'required|numeric',
            '*.Water' => 'required|numeric',
            '*.Water_Height' => 'required|numeric'
        ];
    }

    public function messages()
    {
        return [
            '*.Inventory_Id.required' => 'Inventory Id is Required',
            '*.Inventory_Date.required' => 'Inventory Date is Required',
            '*.Tank_No.required' => 'Tank No is Required',
            '*.Tank_No.integer' => 'Tank No should be integer',
            '*.Volume.required' => 'Volume is Required',
            '*.Volume.numeric' => 'Volume should be numeric',
            '*.Height.required' => 'Height is Required',
            '*.Height.numeric' => 'Height should be numeric',
            '*.Temperature.required' => 'Temperature is Required',
            '*.Temperature.numeric' => 'Temperature should be numeric',
            '*.Water.required' => 'Water is Required',
            '*.Water.numeric' => 'Water should be numeric',
            '*.Water_Height.required' => 'Water_Height is Required',
            '*.Water_Height.numeric' => 'Water_Height should be numeric'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
