<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AttendantRequest extends FormRequest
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
            '*.First_Name' => 'required',
            '*.Last_Name' => 'required',
            // '*.Login_Id' => 'required',
            // '*.Password' => 'required',
            // '*.Role_Id' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.First_Name.required' => 'First Name is Required',
            '*.Last_Name.required' => 'Last Name is Required',
            // '*.Login_Id.required' => 'Login Id is Required',
            // '*.Password.required' => 'Password is Required',
            // '*.Role_Id.required' => 'Role Id is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors), 400));
    }
}
