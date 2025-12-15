<?php

namespace App\Http\Requests\Web\Site;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class Update extends BaseRequest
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
            'Site_Name' => 'required',
            'Dealer_Name' => 'required',
            'Mobile_No' => 'required|min:10|max:12',
            'Address1' => 'required',
            'City' => 'required',
            'Pincode' => 'required',
            'Contact' => 'required',
            'Email' => 'required|email',
            'Sales_Area' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'Something went wrong. Try again',
            'Site_Id.required' => 'Site Id is Required',
            'Site_Name.required' => 'Site Name is Required',
            'Depo_No.required' => 'Depot No is Required',
            'Dealer_Name.required' => 'Dealer Name is Required',
            'Mobile_No.required' => 'Dealer Mobile No is Required',
            'Address1.required' => 'Address1 is Required',
            'City.required' => 'City is Required',
            'Pincode.required' => 'Pincode is Required',
            'Contact.required' => 'Contact No is Required',
            'Email.required' => 'Email is Required',
            'Sales_Area.required' => 'Sales Area is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors), 400));
    }
}
