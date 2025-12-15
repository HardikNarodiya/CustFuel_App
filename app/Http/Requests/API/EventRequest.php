<?php

namespace App\Http\Requests\API;

use App\Tools\OtherTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class EventRequest extends FormRequest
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
            '*.Event_Id' => 'required',
            '*.Date' => 'required',
            '*.Event_Type' => 'required',
            '*.Device_Id' => 'required',
            '*.Device_Type' => 'required',
            '*.Discription' => 'required'
        ];
    }

    public function messages()
    {
        return [
            '*.Event_Id.required' => 'Event Id is Required',
            '*.Date.required' => 'Date is Required',
            '*.Event_Type.required' => 'Event Type is Required',
            '*.Device_Id.required' => 'Device Id is Required',
            '*.Device_Type.required' => 'Device Type is Required',
            '*.Discription.required' => 'Discription is Required'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();
        throw new HttpResponseException(response()->json($this->GenerateResponse(400, [], $errors),400));
    }
}
