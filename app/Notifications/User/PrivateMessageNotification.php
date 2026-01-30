<?php

declare(strict_types=1);

namespace App\Notifications\User;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Core\Helpers\Firebase\SendFirebaseNotification;

final class PrivateMessageNotification extends Notification
{
    public function __construct(public string $title, public string $description) {}

    public function via($notifiable): array
    {
        return ['database', 'firebase'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => $this->title(),
            'description' => $this->description(),
        ];
    }

    public function toFirebase($notifiable): void
    {
        SendFirebaseNotification::sendNotificationToDeviceToken(
            title: $this->title()[$notifiable->default_lang ?? 'ar'],
            body: $this->description()[$notifiable->default_lang ?? 'ar'],
            device_token: $notifiable->device_token,
        );
    }

    public function title(): array
    {
        return [
            'ar' => $this->title,
            'en' => $this->title,
        ];
    }

    public function description(): array
    {
        return [
            'ar' => $this->description,
            'en' => $this->description,
        ];
    }
}
