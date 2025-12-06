<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Verified;
use App\Events\InvestmentCreated;
use App\Listeners\HandleUserVerified;
use App\Listeners\SendInvestmentConfirmationEmail;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Verified::class => [
            HandleUserVerified::class,
        ],
        InvestmentCreated::class => [
            SendInvestmentConfirmationEmail::class,
        ],
    ];
}
