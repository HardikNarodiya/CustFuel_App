<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RouteRequest extends FormRequest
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
            '*.Route_Id' => 'required',
            '*.Route_Km' => 'required',
            '*.Route_Name' => 'required',
            '*.Depo_No' => 'required',
        ];
    }

    public function messages()
    {
        return [
            '*.Route_Id.required' => 'Route Id is Required',
            '*.Route_Km.required' => 'Route Km is Required',
            '*.Route_Name.required' => 'Route Name is Required',
            '*.Depo_No.required' => 'Depo No is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors), 400));
    }
}
