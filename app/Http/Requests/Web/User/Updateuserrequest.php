<?php

namespace App\Http\Requests\Web\User;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Updateuserrequest extends BaseRequest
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
            'Name' => 'required',
            'Login_Id' => 'required',
            'password' => 'required|min:6',
            'Confirm_Password' => 'required|same:password|min:6',
            'Role_Id' => 'required',
            'User_Type' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'id is required',
            'Name.required' => 'Name is required',
            'Login_Id.required' => 'Login Id is required',
            'Login_Id.unique' => 'Login Id Already Taken',
            'password.required' => 'Password is required',
            'Confirm_Password.required' => 'Confirm Password is required',
            'Confirm_Password.same' => 'Password And Confirm Password Does Not Match',
            'Role_Id.required' => 'User Role is required',
            'User_Type.required' => 'User Type is required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors), 400));
    }
}
