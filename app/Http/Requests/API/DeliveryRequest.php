<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DeliveryRequest extends FormRequest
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
            '*.Delivery_Id' => 'required',            
            '*.Tank_No' => 'required|integer',
            '*.Product_No' => 'required|integer',
            '*.Start_Time' => 'required',
            '*.End_Time' => 'required',
            '*.Sys_Gen_Time' => 'required',
            '*.Start_Volume' => 'required|numeric',
            '*.End_Volume' => 'required|numeric',
            '*.Start_Height' => 'required|numeric',
            '*.End_Height' => 'required|numeric',
            '*.Start_Temp' => 'required|numeric',
            '*.End_Temp' => 'required|numeric',
            '*.Net_Volume' => 'required|numeric'
        ];
    }

    public function messages()
    {
        return [
            '*.Delivery_Id.required' => 'Delivery Id is Required',            
            '*.Tank_No.required' => 'Tank No is Required',
            '*.Tank_No.integer' => 'Tank No should be integer',
            '*.Product_No.required' => 'Product No is Required',
            '*.Product_No.integer' => 'Product No should be integer',
            '*.Start_Time.required' => 'Start Time is Required',
            '*.End_Time.required' => 'End Time is Required',
            '*.Sys_Gen_Time.required' => 'System Generate Time is Required',
            '*.Start_Volume.required' => 'Start Volume is Required',
            '*.Start_Volume.numeric' => 'Start Volume should be numeric',
            '*.End_Volume.required' => 'End Volume is Required',
            '*.End_Volume.numeric' => 'End Volume should be numeric',
            '*.Start_Height.required' => 'Start Height is Required',
            '*.Start_Height.numeric' => 'Start Height should be numeric',
            '*.End_Height.required' => 'End Height is Required',
            '*.End_Height.numeric' => 'End Height should be numeric',
            '*.Start_Temp.required' => 'Start Temp is Required',
            '*.Start_Temp.numeric' => 'Start Temp should be numeric',
            '*.End_Temp.required' => 'End Temp is Required',
            '*.End_Temp.numeric' => 'End Temp should be numeric',
            '*.Net_Volume.required' => 'Net Volume is Required',
            '*.Net_Volume.numeric' => 'Net Volume should be numeric'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
