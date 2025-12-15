<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AuditTrailRequest extends FormRequest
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
            '*.Audit_Id' => 'required',
            '*.Module' => 'required',
            '*.Operation' => 'required',
            '*.Date_Time' => 'required',
            '*.Created_By' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Audit_Id.required' => 'Audit Id is Required',
            '*.Module.required' => 'Module is Required',
            '*.Operation.required' => 'Operation is Required',
            '*.Date_Time.required' => 'Date Time is Required',
            '*.Created_By.required' => 'Created By is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
