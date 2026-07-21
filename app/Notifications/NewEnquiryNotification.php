<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnquiryNotification extends Notification
{
    use Queueable;

    public $enquiry;

    public function __construct($enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'enquiry_id' => $this->enquiry->id,
            'title' => 'New Enquiry Received',
            'type' => 'info',
            'name' => $this->enquiry->name,
            'subject' => $this->enquiry->subject,
            'message' => 'New Enquiry Received from ' . $this->enquiry->name,
            'url' => route('enquiries.show', $this->enquiry->id),
        ];
    }
}
