<?php

namespace App\Contracts;

use App\Interfaces\TransferValidatorInterface;

class PositiveAmountValidator implements TransferValidatorInterface
{
    public function validate($sourceAccount,$destinationAccount, float $amount): void
    {
        if ($amount <= 0) {
            throw new \Exception('the amount must be greater than 0');

        }
    }
}
