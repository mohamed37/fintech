<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ApiBaseRequest extends FormRequest
{

    protected function failedValidation(Validator $validator)
    {
        parent::failedValidation($validator);
    }
}
