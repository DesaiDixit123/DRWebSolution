<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public $payment;

    public function __construct($payment)
    {
        $this->payment = $payment;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'project_id' => $this->payment->project_id,
            'title' => 'Payment Received',
            'type' => 'success',
            'message' => 'Payment of ' . number_format($this->payment->amount) . ' received.',
            'url' => route('projects.show', $this->payment->project_id),
        ];
    }
}
