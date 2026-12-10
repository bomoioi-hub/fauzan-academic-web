<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable)
    {
        $url = url(route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()], false));
        return (new MailMessage)
            ->subject('Reset Password — ' . setting('site_name', config('app.name')))
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun Anda.')
            ->action('Atur Ulang Password', $url)
            ->line('Tautan berlaku selama ' . config('auth.passwords.users.expire') . ' menit. Jika Anda tidak meminta reset password, abaikan email ini.')
            ->salutation('Salam, ' . setting('site_name', config('app.name')));
    }
}
