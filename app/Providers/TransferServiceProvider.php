<?php

namespace App\Providers;

use App\Contracts\PositiveAmountValidator;
use App\Contracts\SameAccountValidator;
use App\Contracts\SufficientBalanceValidator;
use App\Services\MoneyTransferService;
use Illuminate\Support\ServiceProvider;

class TransferServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(MoneyTransferService::class, function () {
            return new MoneyTransferService([
                new SameAccountValidator(),
                new SufficientBalanceValidator(),
                new PositiveAmountValidator(),
            ]);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
