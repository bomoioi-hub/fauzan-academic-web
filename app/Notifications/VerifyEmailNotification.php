<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    public function toMail($notifiable)
    {
        $url = $this->verificationUrl($notifiable);
        return (new MailMessage)
            ->subject('Verifikasi Email — ' . setting('site_name', config('app.name')))
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Terima kasih telah mendaftar. Klik tombol di bawah untuk memverifikasi alamat email Anda dan mulai membaca koleksi e-book.')
            ->action('Verifikasi Email', $url)
            ->line('Tautan ini berlaku selama 60 menit. Abaikan email ini jika Anda tidak merasa mendaftar.')
            ->salutation('Salam, ' . setting('site_name', config('app.name')));
    }
}
