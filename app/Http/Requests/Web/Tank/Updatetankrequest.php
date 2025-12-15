<?php

namespace App\Http\Requests\Web\Tank;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Updatetankrequest extends BaseRequest
{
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
            'id' => 'required',
            'Site_Id' => 'required',
            'Tank_No' => 'required|integer',
            'Product_No' => 'required|integer',
            'Tank_Dia' => 'required|numeric',
            'Capacity' => 'required|numeric',
            'Delivery_Delay' => 'required|numeric',
            'Probe_Type' => 'required|numeric',
            'Probe_Address' => 'required',
            'Probe_Offset' => 'required|numeric',
            'Water_Offset' => 'required|numeric',
            'Overflow_Capacity' => 'required|numeric',
            'High_Water' => 'required|numeric'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors), 400));
    }
}
