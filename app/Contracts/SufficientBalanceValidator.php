<?php

namespace App\Contracts;

use App\Interfaces\TransferValidatorInterface;

class SufficientBalanceValidator implements TransferValidatorInterface
{
    public function validate($sourceAccount,$destinationAccount, float $amount): void
    {
        if ($sourceAccount->balance < $amount) {

            throw new \Exception('Insufficient balance');
        }
    }
}
