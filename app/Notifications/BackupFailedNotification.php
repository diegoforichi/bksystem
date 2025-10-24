<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BackupFailedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly string $configName,
        public readonly string $directory,
        public readonly ?string $databaseConnection,
        public readonly string $errorMessage,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Fallo de respaldo: '.$this->configName)
            ->line('Se produjo un error al generar un respaldo.')
            ->line('Perfil: '.$this->configName)
            ->line('Directorio: '.$this->directory)
            ->line('Conexión BD: '.($this->databaseConnection ?? 'no configurada'))
            ->line('Error: '.$this->errorMessage)
            ->line('Revisa el log backups.log para más detalles.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
