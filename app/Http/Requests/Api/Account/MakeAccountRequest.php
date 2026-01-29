<?php

namespace App\Http\Requests\Api\Account;

use App\Http\Requests\Api\ApiBaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class MakeAccountRequest extends ApiBaseRequest
{

    public function rules(): array
    {
        return [
            'user_id' => 'nullable|exists:users,id',
            'account_number' => 'required|numeric|digits:16|unique:accounts,account_number',
            'balance' => 'required|numeric|min:1',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->user()->id
        ]);
    }
}
