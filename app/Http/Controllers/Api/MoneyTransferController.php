<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MoneyTransfer\MoneyTransferRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Account;
use App\Services\MoneyTransferService;
use Illuminate\Http\Request;

class MoneyTransferController extends Controller
{
    public $service;

    public function __construct(MoneyTransferService $service)
    {
        $this->service = $service;
    }

    public function history(int $accountId, Request $request)
    {
        $data = $this->service->getTransactionHistory($accountId);
        return response()->json([
            'key' => 'success',
            'msg' => 'fetched successfully',
            'data' => TransactionResource::collection($data),
        ]);
    }

    public function transfer(MoneyTransferRequest $request)
    {
        $sourceAccount = Account::find($request->form_account_id);
        $destinationAccount = Account::find($request->to_account_id);
        $transaction = $this->service->transfer($sourceAccount, $destinationAccount, $request->amount);

        return response()->json([
            'key' => $transaction['status'],
            'msg' => $transaction['transaction_response'],
            'data' => TransactionResource::make($transaction)
        ]);
    }
}
