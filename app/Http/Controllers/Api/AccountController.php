<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Account\MakeAccountRequest;
use App\Http\Requests\Api\Account\UpdateBalanceRequest;
use App\Http\Resources\AccountResource;
use App\Models\Account;
use App\Services\AccountService;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public $service;

    public function __construct(AccountService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $data = $this->service->index();
        return response()->json([
            'key' => 'success',
            'msg' => 'get Data successfully',
            'data' => AccountResource::collection($data),
        ]);
    }

    public function show(Account $account)
    {
        $data = $this->service->show($account);
        return response()->json([
            'key' => 'success',
            'msg' => 'get Data successfully',
            'data' => AccountResource::make($data),
        ]);
    }

    public function store(MakeAccountRequest $request)
    {
        $data = $this->service->addAccount($request->validated());
        return response()->json([
            'key' => 'success',
            'msg' => 'add data successfully',
            'data' => AccountResource::make($data),
        ]);
    }

    public function updateBalance(UpdateBalanceRequest $request)
    {
        $data = $this->service->updateBalance($request->validated());
        return response()->json([
            'key' => 'success',
            'msg' => 'update balance successfully',
            'data' => AccountResource::make($data),
        ]);
    }

}
