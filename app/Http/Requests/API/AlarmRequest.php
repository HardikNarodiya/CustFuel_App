<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AlarmRequest extends FormRequest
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
            '*.Alarm_Id' => 'required',
            '*.Date' => 'required',
            '*.Discription' => 'required',
            '*.Priority' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Alarm_Id.required' => 'Alarm Id is Required',
            '*.Date.required' => 'Date is Required',
            '*.Discription.required' => 'Discription is Required',
            '*.Priority.required' => 'Priority is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
