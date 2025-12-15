<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DispenserRequest extends FormRequest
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
            '*.DU_No' => 'required|integer',
            '*.DU_Make' => 'required',
            '*.Module_Address' => 'required|min:16|max:16',
            'Pump.*.Pump_No' => 'required|integer',
            'Pump.*.Pump_Type' => 'required',
            'Pump.*.Phy_Add' => 'required',
            'Pump.*.Loop_Id' => 'required',
            'Pump.*.Price_Devider' => 'required',
            'Pump.*.Amount_Devider' => 'required',
            'Pump.*.Volume_Devider' => 'required',
            'Pump.*.Meter_Devider' => 'required',
            'Pump.*.Max_TrxVolume' => 'required',
            'Pump.*.Min_TrxVolume' => 'required',
            'Pump.*.Max_TrxAmount' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.DU_No.required' => 'DU No is Required',
            '*.DU_No.integer' => 'DU No should be integer',
            '*.DU_Make.required' => 'Product No is Required',
            '*.Module_Address.required' => 'Module Address is Required',
            'Pump.*.Pump_No.required' => 'Pump No is Required',
            'Pump.*.Pump_No.integer' => 'Pump No should be integer',
            'Pump.*.Pump_Type.required' => 'Pump Type is Required',
            'Pump.*.Phy_Add.required' => 'Physical Address is Required',
            'Pump.*.Loop_Id.required' => 'Loop Id is Required',
            'Pump.*.Price_Devider.required' => 'Price Devider is Required',
            'Pump.*.Amount_Devider.required' => 'Amount Devider is Required',
            'Pump.*.Volume_Devider.required' => 'Volume Devider is Required',
            'Pump.*.Meter_Devider.required' => 'Meter Devider is Required',
            'Pump.*.Max_TrxVolume.required' => 'Maximum Trx Volume is Required',
            'Pump.*.Min_TrxVolume.required' => 'Minimum Trx Volume is Required',
            'Pump.*.Max_TrxAmount.required' => 'Maximum Trx Amount is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
