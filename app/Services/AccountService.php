<?php

namespace App\Services;

use App\Models\Account;

class AccountService
{
    public function index()
    {
        return Account::where('user_id', auth()->id())->get();
    }

    public function show($account)
    {
        return Account::where('user_id', auth()->id())->find($account->id);
    }

    public function addAccount($request)
    {
          return  Account::create([
                'user_id' => auth()->id(),
                'account_number' => $request['account_number'],
                'balance' => $request['balance'],
            ]);
    }

    public function updateBalance($request)
    {
        $account = Account::where('user_id', auth()->id())->find($request['id']);
        $account->update(['balance' => $request['balance']]);
        return $account->refresh();
    }
}
