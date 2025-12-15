<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TankRequest extends FormRequest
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
            '*.Tank_No' => 'required|integer',
            '*.Product_No' => 'required|integer',
            '*.Tank_Dia' => 'required',
            '*.Capacity' => 'required',
            '*.Delivery_Delay' => 'required',
            '*.Probe_Type' => 'required',
            '*.Probe_Address' => 'required',
            '*.Probe_Offset' => 'required',
            '*.Water_Offset' => 'required',
            '*.Overflow_Capacity' => 'required',
            '*.High_Water' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Tank_No.required' => 'Tank No is Required',
            '*.Tank_No.integer' => 'Tank No should be integer',
            '*.Product_No.required' => 'Product No is Required',
            '*.Product_No.integer' => 'Product No should be integer',
            '*.Tank_Dia.required' => 'Tank Diameter is Required',
            '*.Capacity.required' => 'Tank Capacity No is Required',
            '*.Delivery_Delay.required' => 'Delivery Delay is Required',
            '*.Probe_Type.required' => 'Probe Type is Required',
            '*.Probe_Address.required' => 'Probe Address is Required',
            '*.Probe_Offset.required' => 'Probe Offset is Required',
            '*.Water_Offset.required' => 'Water Offset is Required',
            '*.Overflow_Capacity.required' => 'Overflow Capacity is Required',
            '*.High_Water.required' => 'High Water is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
