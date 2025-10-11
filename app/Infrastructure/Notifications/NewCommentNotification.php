<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class NewCommentNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $postTitle,
        public string $commentBody,
        public string $postUrl = '#',
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('New comment on your post')
            ->line('Post: ' . $this->postTitle)
            ->line('Comment: ' . $this->commentBody)
            ->action('View Post', $this->postUrl);
    }
}
