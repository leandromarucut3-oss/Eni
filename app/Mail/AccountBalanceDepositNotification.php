<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountBalanceDepositNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $amount;
    public $transactionId;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $amount, $transactionId = null)
    {
        $this->user = $user;
        $this->amount = $amount;
        $this->transactionId = $transactionId ?? uniqid();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '💰 Account Balance Credited - ENI Investment Platform',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.account-balance-deposit',
            with: [
                'user' => $this->user,
                'amount' => $this->amount,
                'transactionId' => $this->transactionId,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
