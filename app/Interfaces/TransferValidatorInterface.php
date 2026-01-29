<?php

namespace App\Interfaces;

use App\Models\Account;

interface TransferValidatorInterface
{
    //Validate transfer operation
    public function validate(Account $sourceAccount, Account $destinationAccount, float $amount): void;

}
