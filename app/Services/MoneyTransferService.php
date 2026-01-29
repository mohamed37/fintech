<?php

namespace App\Services;

use App\Enum\TransacionStatusEnum;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MoneyTransferService
{

    public function __construct(private array $rules)
    {
    }

    public function getTransactionHistory($accountId)
    {
        return Transaction::where(function ($query) use ($accountId) {
            $query->where('source_account_id', $accountId)
                ->orWhere('destination_account_id', $accountId);
        })
            ->when(request('status'), function ($query, $status){
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function transfer($sourceAccount, $destinationAccount, $amount)
    {
        DB::beginTransaction();
        try {
            foreach ($this->rules as $rule) {
                $rule->validate($sourceAccount, $destinationAccount, $amount);
            }

            $sourceAccount->decrement('balance', $amount);
            $destinationAccount->increment('balance', $amount);

            $data = [
                'sourceAccount' => $sourceAccount->id,
                'destinationAccount' => $destinationAccount->id,
                'amount' => $amount,
                'status' => TransacionStatusEnum::SUCCESS,
                'msg' => 'transfer successfully'

            ];
            $transaction = self::makeMoneyTransfer($data);
            DB::commit();
            return $transaction;
        } catch (\Throwable $e) {
            DB::rollBack();
            $data = [
                'sourceAccount' => $sourceAccount->id,
                'destinationAccount' => $destinationAccount->id,
                'amount' => $amount,
                'status' => TransacionStatusEnum::FAILED,
                'msg' => $e->getMessage()
            ];
            Log::error('money transfer failed', [
                'message' => $e->getMessage(),
            ]);
            return self::makeMoneyTransfer($data);

        }
    }

    private static function makeMoneyTransfer(array $data)
    {
        return Transaction::create([
            'source_account_id' => $data['sourceAccount'],
            'destination_account_id' => $data['destinationAccount'],
            'amount' => $data['amount'],
            'status' => $data['status'],
            'transaction_response' => $data['msg']
        ]);
    }
}
