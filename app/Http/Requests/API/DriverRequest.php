<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DriverRequest extends FormRequest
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
            '*.Driver_Id' => 'required',
            '*.Name' => 'required',
            '*.DepoNo' => 'required',
            '*.MobileNo' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Driver_Id.required' => 'Driver Id is Required',
            '*.Name.required' => 'Name is Required',
            '*.DepoNo.required' => 'Depot No is Required',
            '*.MobileNo.required' => 'Mobile No is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
