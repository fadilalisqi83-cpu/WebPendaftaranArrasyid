<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $menit = config('auth.passwords.users.expire');

            return (new MailMessage)
                ->subject('Atur Ulang Kata Sandi')
                ->greeting('Halo, ' . $notifiable->name . '!')
                ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun pendaftaran Anda.')
                ->action('Buat Kata Sandi Baru', $url)
                ->line("Tautan ini berlaku selama {$menit} menit.")
                ->line('Jika Anda tidak merasa meminta ini, abaikan saja email ini. Kata sandi Anda tidak akan berubah.')
                ->salutation('Salam, ' . config('sekolah.nama'));
        });
    }
}