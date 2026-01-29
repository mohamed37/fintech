<?php

namespace App\Http\Requests\Api\Account;

use App\Http\Requests\Api\ApiBaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBalanceRequest extends ApiBaseRequest
{

    public function rules(): array
    {
        return [
            'id' => 'nullable|exists:accounts,id',
            'balance' => 'required|numeric|min:1',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }
}
