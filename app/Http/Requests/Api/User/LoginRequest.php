<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\ApiBaseRequest;

class LoginRequest extends ApiBaseRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc,dns' , 'max:191'],
            'password' => ['required', 'min:8'],
        ];
    }
}
