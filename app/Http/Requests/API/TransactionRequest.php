<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TransactionRequest extends FormRequest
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
            '*.Transaction_Id' => 'required',
            '*.Transaction_Date' => 'required',
            '*.Pump_No' => 'required|integer',
            '*.Nozzle_No' => 'required|integer',
            '*.Tank_No' => 'required|integer',
            '*.Product_Name' => 'required',
            '*.Unit_Price' => 'required|numeric',
            '*.Volume' => 'required|numeric',
            '*.Amount' => 'required|numeric',
            '*.Start_Totalizer' => 'required|numeric',
            '*.End_Totalizer' => 'required|numeric'
        ];
    }

    public function messages()
    {
        return [
            '*.Transaction_Id.required' => 'Transaction Id is Required',
            '*.Transaction_Date.required' => 'Transaction Date is Required',
            '*.Pump_No.required' => 'Pump No is Required',
            '*.Pump_No.integer' => 'Pump No should be integer',
            '*.Nozzle_No.required' => 'Nozzle No is Required',
            '*.Nozzle_No.integer' => 'Nozzle No should be integer',
            '*.Tank_No.required' => 'Tank No is Required',
            '*.Tank_No.integer' => 'Tank No should be integer',
            '*.Product_Name.required' => 'Product Name is Required',
            '*.Unit_Price.required' => 'Unit Price is Required',
            '*.Unit_Price.numeric' => 'Unit Price should be numeric',
            '*.Volume.required' => 'Volume is Required',
            '*.Volume.numeric' => 'Volume should be numeric',
            '*.Amount.required' => 'Amount is Required',
            '*.Amount.numeric' => 'Amount should be numeric',
            '*.Start_Totalizer.required' => 'Start Totalizer is Required',
            '*.Start_Totalizer.numeric' => 'Start Totalizer should be numeric',
            '*.End_Totalizer.required' => 'End Totalizer is Required',
            '*.End_Totalizer.numeric' => 'End Totalizer should be numeric'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
