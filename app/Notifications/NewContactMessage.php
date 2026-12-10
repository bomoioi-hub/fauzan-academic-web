<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessage extends Notification
{
    public function __construct(public ContactMessage $message) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pesan baru: ' . $this->message->subject)
            ->replyTo($this->message->email, $this->message->name)
            ->line('Dari: ' . $this->message->name . ' <' . $this->message->email . '>')
            ->line($this->message->message)
            ->action('Buka di Dashboard', route('admin.messages.show', $this->message));
    }
}
