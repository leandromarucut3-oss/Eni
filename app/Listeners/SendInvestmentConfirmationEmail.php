<?php

namespace App\Listeners;

use App\Events\InvestmentCreated;
use App\Mail\InvestmentConfirmation;
use Illuminate\Support\Facades\Mail;

class SendInvestmentConfirmationEmail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(InvestmentCreated $event): void
    {
        try {
            Mail::to($event->investment->user->email)->send(
                new InvestmentConfirmation($event->investment)
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send investment confirmation email', [
                'investment_id' => $event->investment->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
