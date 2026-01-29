<?php

namespace App\Http\Requests\Api\MoneyTransfer;

use App\Http\Requests\Api\ApiBaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class MoneyTransferRequest extends ApiBaseRequest
{
    public function rules(): array
    {
        return [
            'form_account_id' => 'required|exists:accounts,id',
            'to_account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1',
        ];
    }
}
