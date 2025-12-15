<?php

namespace App\Http\Requests\Web\Customer;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ChangepasswordRequest extends BaseRequest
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

            'Login_Id' => 'required',
            'old_password' => 'required',
            'password' => 'required|min:6',
            'Confirm_Password' => 'required|same:password|min:6',
        ];
    }

    public function messages()
    {
        return [

            'Login_Id.required' => 'Login Id is required',
            'password.required' => 'Password is required',
            'old_password.required' => 'Old Password is required',
            'Confirm_Password.required' => 'Confirm Password is required',
            'Confirm_Password.same' => 'New Password And Confirm Password Does Not Match',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors), 400));
    }
}
