<?php

namespace App\Http\Requests;

use App\Tools\OtherTrait;
use Illuminate\Foundation\Http\FormRequest;

class BaseRequest extends FormRequest
{
    use OtherTrait;
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {        
        return true;
    }

    protected function CreateResponse(int $status, $figures = [], $message = '')
    {
        return $this->GenerateResponse($status, $figures, $message);
    }
}
