<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;

// Correo con el enlace para poner una contraseña nueva. En español y con la vigencia dicha.
class EnlaceContrasena extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    public function via(object $notificable): array
    {
        return ['mail'];
    }

    public function toMail(object $notificable): MailMessage
    {
        $minutos = Config::get('auth.passwords.'.Config::get('auth.defaults.passwords').'.expire');

        $enlace = route('password.reset', [
            'token' => $this->token,
            'email' => $notificable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage())
            ->subject('Restablecer tu contraseña')
            ->greeting('Hola')
            ->line('Pediste cambiar la contraseña de tu cuenta en '.config('app.name').'.')
            ->action('Poner una contraseña nueva', $enlace)
            ->line("El enlace sirve una sola vez y vence en {$minutos} minutos.")
            ->line('Si no lo pediste, no tienes que hacer nada: tu contraseña sigue igual.')
            ->salutation('Inversiones Zambrano #1');
    }
}
