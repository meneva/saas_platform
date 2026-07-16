<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TenantResetPasswordNotification extends Notification
{
    public function __construct(public readonly string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Built manually (rather than relying on the default ResetPassword
     * notification) because the reset link must point at THIS tenant's own
     * domain, not whatever the app's central APP_URL happens to be.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('tenant.password.reset', ['token' => $this->token]) . '?email=' . urlencode($notifiable->getEmailForPasswordReset());

        return (new MailMessage)
            ->subject('Reset your password')
            ->line('You requested a password reset.')
            ->action('Reset password', $url)
            ->line('This link expires in 60 minutes.')
            ->line("If you didn't request this, you can ignore this email.");
    }
}
