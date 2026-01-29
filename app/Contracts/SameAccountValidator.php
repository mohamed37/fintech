<?php

namespace App\Contracts;

use App\Interfaces\TransferValidatorInterface;

class SameAccountValidator implements TransferValidatorInterface
{
    public function validate($sourceAccount,$destinationAccount, float $amount): void
    {
        if ($sourceAccount->id === $destinationAccount->id) {
            throw new \Exception('Source and destination accounts are the same');

        }
    }
}
